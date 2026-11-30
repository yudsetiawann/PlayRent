<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rental\CancelRentalRequest;
use App\Http\Requests\Rental\ExtendRentalRequest;
use App\Models\Rental;
use App\Models\Unit;
use App\Services\RentalScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalOperationController extends Controller
{
    /**
     * Memulai sesi sewa konsol PlayStation (Status: booked -> in_progress).
     */
    public function start(Rental $rental): RedirectResponse
    {
        abort_unless(Auth::user()->can('rentals.start'), 403, 'Anda tidak memiliki hak akses untuk memulai sesi rental.');

        if ($rental->status !== Rental::STATUS_BOOKED) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi berstatus Dipesan (Booking) yang dapat dimulai sesi bermainnya.');
        }

        if ($rental->unit->status === Unit::STATUS_MAINTENANCE) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', "Unit konsol '{$rental->unit->name}' sedang dalam masa perawatan (maintenance) dan tidak dapat digunakan.");
        }

        DB::transaction(function () use ($rental) {
            $startTime = now();
            $durationHours = $rental->package->duration_hours + $rental->additional_hours;
            $plannedEndTime = (clone $startTime)->addHours($durationHours);

            $rental->update([
                'status' => Rental::STATUS_IN_PROGRESS,
                'start_time' => $startTime,
                'planned_end_time' => $plannedEndTime,
            ]);

            // Ubah status fisik unit konsol menjadi sedang digunakan (in_use)
            $rental->unit->update(['status' => Unit::STATUS_IN_USE]);
        });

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

        if ($rental->status !== Rental::STATUS_IN_PROGRESS) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi yang sedang berjalan (Sedang Bermain) yang dapat diselesaikan.');
        }

        $penaltySummary = DB::transaction(function () use ($rental) {
            $actualEndTime = now();
            $plannedEndTime = $rental->planned_end_time;

            $overdueMinutes = 0;
            $penaltyFee = 0.00;

            // Cek apakah waktu selesai aktual melebihi waktu rencana ditambah 10 menit toleransi
            if ($actualEndTime->gt($plannedEndTime->copy()->addMinutes(10))) {
                $overdueMinutes = (int) $plannedEndTime->diffInMinutes($actualEndTime);
                $overdueHours = (int) ceil($overdueMinutes / 60);
                $penaltyFee = $overdueHours * (float) $rental->package->hourly_overdue_penalty;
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

            // Kembalikan status fisik unit konsol ke tersedia (jika tidak ada sewa lain yang aktif/booked)
            $unit = $rental->unit;
            if ($unit && $unit->status !== Unit::STATUS_MAINTENANCE) {
                $hasOtherActive = Rental::where('unit_id', $unit->id)
                    ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
                    ->where('id', '!=', $rental->id)
                    ->exists();

                if (! $hasOtherActive) {
                    $unit->update(['status' => Unit::STATUS_AVAILABLE]);
                }
            }

            return [
                'overdueMinutes' => $overdueMinutes,
                'penaltyFee' => $penaltyFee,
            ];
        });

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
        if ($rental->status !== Rental::STATUS_IN_PROGRESS) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya sesi bermain yang sedang berjalan yang dapat diperpanjang durasinya.');
        }

        $additionalHours = (int) $request->additional_hours;
        $currentPlannedEnd = $rental->planned_end_time;
        $newPlannedEnd = (clone $currentPlannedEnd)->addHours($additionalHours);

        // Validasi Pencegahan Bentrok: Pastikan perpanjangan waktu tidak menabrak jadwal booking berikutnya pada unit ini
        $conflict = $scheduleService->findConflictingRental($rental->unit_id, $currentPlannedEnd, $newPlannedEnd, $rental->id);

        if ($conflict) {
            $conflictStart = $conflict->start_time->translatedFormat('H:i');
            $conflictCustomer = $conflict->customer->name ?? 'Pelanggan lain';

            return redirect()->route('rentals.show', $rental)
                ->with('error', "Perpanjangan ditolak! Unit '{$rental->unit->name}' sudah memiliki jadwal sewa berikutnya oleh {$conflictCustomer} pada pukul {$conflictStart} WIB.");
        }

        DB::transaction(function () use ($rental, $additionalHours, $newPlannedEnd) {
            // Hitung tarif tambahan per jam secara proporsional dari harga paket pokok
            $package = $rental->package;
            $hourlyRate = $package->duration_hours > 0 ? ((float) $package->price / $package->duration_hours) : (float) $package->price;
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
        });

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Waktu bermain berhasil diperpanjang {$additionalHours} jam! Rencana selesai kini pukul {$newPlannedEnd->translatedFormat('H:i')} WIB.");
    }

    /**
     * Membatalkan transaksi sewa (Status: booked/in_progress -> cancelled).
     */
    public function cancel(CancelRentalRequest $request, Rental $rental): RedirectResponse
    {
        if (in_array($rental->status, [Rental::STATUS_COMPLETED, Rental::STATUS_CANCELLED])) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi berstatus Dipesan atau Sedang Berjalan yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($request, $rental) {
            $rental->update([
                'status' => Rental::STATUS_CANCELLED,
                'cancellation_reason' => $request->cancellation_reason,
                'actual_end_time' => now(),
            ]);

            // Kembalikan status fisik unit konsol ke tersedia jika tidak ada jadwal aktif lain
            $unit = $rental->unit;
            if ($unit && $unit->status !== Unit::STATUS_MAINTENANCE) {
                $hasOtherActive = Rental::where('unit_id', $unit->id)
                    ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
                    ->where('id', '!=', $rental->id)
                    ->exists();

                if (! $hasOtherActive) {
                    $unit->update(['status' => Unit::STATUS_AVAILABLE]);
                }
            }
        });

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi sewa '{$rental->rental_code}' berhasil dibatalkan.");
    }
}
