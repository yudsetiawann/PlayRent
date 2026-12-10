<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rental\CancelRentalRequest;
use App\Http\Requests\Rental\ExtendRentalRequest;
use App\Models\Rental;
use App\Models\Unit;
use App\Services\RentalScheduleService;
use App\Services\UnitStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalOperationController extends Controller
{
    /**
     * Memulai sesi sewa konsol PlayStation (Status: booked -> in_progress).
     */
    public function start(Rental $rental, RentalScheduleService $scheduleService): RedirectResponse
    {
        abort_unless(Auth::user()->can('rentals.start'), 403, 'Anda tidak memiliki hak akses untuk memulai sesi rental.');

        $errorMessage = DB::transaction(function () use ($rental, $scheduleService) {
            // Urutan lock konsisten: Unit dulu, lalu Rental
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($rental->status !== Rental::STATUS_BOOKED) {
                return 'Hanya transaksi berstatus Dipesan (Booking) yang dapat dimulai sesi bermainnya.';
            }

            if ($unit->status === Unit::STATUS_MAINTENANCE) {
                return "Unit konsol '{$unit->name}' sedang dalam masa perawatan (maintenance) dan tidak dapat digunakan.";
            }

            // H3: Tolak jika unit masih memiliki sesi lain yang sedang in_progress
            $hasRunningSession = Rental::where('unit_id', $unit->id)
                ->where('status', Rental::STATUS_IN_PROGRESS)
                ->where('id', '!=', $rental->id)
                ->exists();

            if ($hasRunningSession) {
                return "Unit konsol '{$unit->name}' masih digunakan oleh sesi lain yang sedang berjalan.";
            }

            // Cek bentrok rentang [min(now(), start_time), planned_end_time] agar mulai lebih awal maupun tepat waktu tidak menabrak
            $now = now();
            $effectiveStart = $now->lt($rental->start_time) ? $now : $rental->start_time;
            $conflict = $scheduleService->findConflictingRental($unit->id, $effectiveStart, $rental->planned_end_time, $rental->id);

            if ($conflict) {
                $conflictStart = $conflict->start_time->translatedFormat('H:i');
                $conflictEnd = $conflict->planned_end_time->translatedFormat('H:i');

                return "Tidak dapat memulai sesi karena bentrok dengan jadwal {$conflict->rental_code} ({$conflictStart} - {$conflictEnd} WIB).";
            }

            // K1: Pertahankan start_time & planned_end_time jadwal; catat waktu mulai aktual di started_at
            $rental->update([
                'status' => Rental::STATUS_IN_PROGRESS,
                'started_at' => $now,
            ]);

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange(Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS, Auth::id(), 'Sesi dimulai oleh kasir/admin');

            return null;
        });

        if ($errorMessage !== null) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', $errorMessage);
        }

        $rental->refresh();

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Sesi bermain untuk transaksi '{$rental->rental_code}' berhasil dimulai! Unit konsol '{$rental->unit->name}' sekarang berstatus Sedang Digunakan.");
    }

    /**
     * Menyelesaikan sesi sewa konsol dan mengkalkulasi denda keterlambatan jika ada.
     * Status: in_progress -> completed.
     *
     * LOGIKA KALKULASI DENDA KETERLAMBATAN (OVERDUE PENALTY):
     * 1. Toleransi bebas denda: 10 menit pertama setelah planned_end_time.
     * 2. Bila actual_end_time > planned_end_time + 10 menit:
     *    - Menit Telat = selisih menit aktual dengan waktu rencana selesai.
     *    - Jam Denda = ceil(Menit Telat / 60) (pembulatan ke atas per jam).
     *    - Total Denda = Jam Denda * tarif denda per jam paket.
     */
    public function finish(Request $request, Rental $rental): RedirectResponse
    {
        abort_unless(Auth::user()->can('rentals.finish'), 403, 'Anda tidak memiliki hak akses untuk menyelesaikan sesi rental.');

        $penaltySummary = DB::transaction(function () use ($rental) {
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($rental->status !== Rental::STATUS_IN_PROGRESS) {
                return null;
            }

            $actualEndTime = now();
            $plannedEndTime = $rental->planned_end_time;

            $overdueMinutes = 0;
            $penaltyFee = 0.00;

            // Cek apakah waktu selesai aktual melebihi waktu rencana ditambah 10 menit toleransi
            if ($actualEndTime->gt($plannedEndTime->copy()->addMinutes(10))) {
                $overdueSeconds = (int) $plannedEndTime->diffInSeconds($actualEndTime);
                $overdueMinutes = (int) ceil($overdueSeconds / 60);
                $overdueHours = (int) ceil($overdueMinutes / 60);
                $penaltyRate = (float) ($rental->hourly_overdue_penalty ?? $rental->package->hourly_overdue_penalty);
                $penaltyFee = $overdueHours * $penaltyRate;
            }

            // Hitung ulang total akhir: harga paket + jam tambahan + denda - diskon
            $totalAmount = max(0, $rental->package_price + $rental->additional_fee + $penaltyFee - $rental->discount);

            $rental->update([
                'status' => Rental::STATUS_COMPLETED,
                'actual_end_time' => $actualEndTime,
                'overdue_minutes' => $overdueMinutes,
                'penalty_fee' => $penaltyFee,
                'total_amount' => $totalAmount,
            ]);
            $rental->syncPaymentStatus();

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange(Rental::STATUS_IN_PROGRESS, Rental::STATUS_COMPLETED, Auth::id(), $overdueMinutes > 0 ? "Selesai telat {$overdueMinutes} menit" : 'Selesai tepat waktu');

            return [
                'overdueMinutes' => $overdueMinutes,
                'penaltyFee' => $penaltyFee,
            ];
        });

        if ($penaltySummary === null) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi yang sedang berjalan (Sedang Bermain) yang dapat diselesaikan.');
        }

        if ($penaltySummary['penaltyFee'] > 0) {
            $formattedPenalty = 'Rp '.number_format($penaltySummary['penaltyFee'], 0, ',', '.');

            return redirect()->route('rentals.show', $rental)
                ->with('warning', "Sesi sewa '{$rental->rental_code}' selesai. Pelanggan terlambat {$penaltySummary['overdueMinutes']} menit dan dikenakan denda keterlambatan sebesar {$formattedPenalty}.");
        }

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Sesi sewa '{$rental->rental_code}' berhasil diselesaikan tepat waktu. Unit '{$rental->unit->name}' kini kembali tersedia.");
    }

    /**
     * Memperpanjang waktu sewa yang sedang berjalan dengan validasi pencegahan bentrok jadwal.
     */
    public function extend(ExtendRentalRequest $request, Rental $rental, RentalScheduleService $scheduleService): RedirectResponse
    {
        $additionalHours = (int) $request->additional_hours;

        $result = DB::transaction(function () use ($rental, $additionalHours, $scheduleService) {
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($rental->status !== Rental::STATUS_IN_PROGRESS) {
                return ['error' => 'Hanya sesi bermain yang sedang berjalan yang dapat diperpanjang durasinya.'];
            }

            $currentPlannedEnd = $rental->planned_end_time;
            $newPlannedEnd = (clone $currentPlannedEnd)->addHours($additionalHours);

            $conflict = $scheduleService->findConflictingRental($unit->id, $currentPlannedEnd, $newPlannedEnd, $rental->id);

            if ($conflict) {
                $conflictStart = $conflict->start_time->translatedFormat('H:i');
                $conflictCustomer = $conflict->customer->name ?? 'Pelanggan lain';

                return ['error' => "Perpanjangan ditolak! Unit '{$unit->name}' sudah memiliki jadwal sewa berikutnya oleh {$conflictCustomer} pada pukul {$conflictStart} WIB."];
            }

            $durationHours = (int) ($rental->package_duration_hours ?? $rental->package->duration_hours ?? 1);
            $hourlyRate = $durationHours > 0 ? ((float) $rental->package_price / $durationHours) : (float) $rental->package_price;
            $addedFee = $additionalHours * $hourlyRate;

            $newAdditionalHours = $rental->additional_hours + $additionalHours;
            $newAdditionalFee = (float) $rental->additional_fee + $addedFee;
            $newTotalAmount = max(0, $rental->package_price + $newAdditionalFee + $rental->penalty_fee - $rental->discount);

            $rental->update([
                'additional_hours' => $newAdditionalHours,
                'additional_fee' => $newAdditionalFee,
                'planned_end_time' => $newPlannedEnd,
                'total_amount' => $newTotalAmount,
            ]);
            $rental->syncPaymentStatus();
            $rental->logStatusChange(Rental::STATUS_IN_PROGRESS, Rental::STATUS_IN_PROGRESS, Auth::id(), "Perpanjang +{$additionalHours} jam");

            return ['error' => null, 'newPlannedEnd' => $newPlannedEnd];
        });

        if ($result['error'] !== null) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', $result['error']);
        }

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Waktu bermain berhasil diperpanjang {$additionalHours} jam! Rencana selesai kini pukul {$result['newPlannedEnd']->translatedFormat('H:i')} WIB.");
    }

    /**
     * Membatalkan transaksi sewa (Status: booked/in_progress -> cancelled).
     */
    public function cancel(CancelRentalRequest $request, Rental $rental): RedirectResponse
    {
        $user = Auth::user();
        $result = DB::transaction(function () use ($request, $rental, $user) {
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            if (in_array($rental->status, [Rental::STATUS_COMPLETED, Rental::STATUS_CANCELLED])) {
                return 'invalid_status';
            }

            // K5: Kasir hanya boleh membatalkan status booked; sesi in_progress hanya Admin
            if ($rental->status === Rental::STATUS_IN_PROGRESS && ! $user->hasRole('admin')) {
                return 'forbidden_kasir';
            }

            $previousStatus = $rental->status;
            $rental->update([
                'status' => Rental::STATUS_CANCELLED,
                'cancellation_reason' => $request->cancellation_reason,
                'actual_end_time' => now(),
            ]);

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange($previousStatus, Rental::STATUS_CANCELLED, $user->id, $request->cancellation_reason);

            return 'ok';
        });

        if ($result === 'forbidden_kasir') {
            abort(403, 'Kasir tidak diizinkan membatalkan sesi yang sedang berjalan. Silakan gunakan aksi Selesai (Finish).');
        }

        if ($result === 'invalid_status') {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi berstatus Dipesan atau Sedang Berjalan yang dapat dibatalkan.');
        }

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi sewa '{$rental->rental_code}' berhasil dibatalkan.");
    }
}
