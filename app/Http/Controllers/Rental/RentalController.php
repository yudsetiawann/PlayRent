<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rental\StoreWalkInRentalRequest;
use App\Http\Requests\Rental\UpdateRentalRequest;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Services\RentalScheduleService;
use App\Services\UnitStatusService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Tampilkan daftar transaksi rental PlayStation dengan filter pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->can('rentals.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data transaksi rental.');

        $query = Rental::with(['customer', 'unit', 'package', 'cashier', 'payments'])->latest();

        // Pencarian berdasarkan kode sewa, pelanggan, atau unit konsol
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter status sewa (booked, in_progress, completed, cancelled)
        if ($status = $request->input('status')) {
            $query->filterStatus($status);
        }

        // Filter status pembayaran (unpaid, partially_paid, paid)
        if ($paymentStatus = $request->input('payment_status')) {
            $query->filterPaymentStatus($paymentStatus);
        }

        // Filter tanggal sewa
        if ($date = $request->input('date')) {
            $query->filterDate($date);
        }

        $rentals = $query->paginate(10)->withQueryString();

        // Statistik operasional rental PlayStation
        $stats = [
            'today_total' => Rental::whereDate('start_time', today())->count(),
            'in_progress' => Rental::where('status', Rental::STATUS_IN_PROGRESS)->count(),
            'booked' => Rental::where('status', Rental::STATUS_BOOKED)->count(),
            'completed_today' => Rental::where('status', Rental::STATUS_COMPLETED)->whereDate('updated_at', today())->count(),
        ];

        return view('rentals.index', compact('rentals', 'stats'));
    }

    /**
     * Tampilkan formulir pembuatan sewa walk-in kasir.
     */
    public function create(Request $request): View
    {
        abort_unless(Auth::user()->can('rentals.create'), 403, 'Anda tidak memiliki hak akses untuk membuat transaksi rental.');

        $customers = Customer::orderBy('name')->get();
        $packages = RentalPackage::where('is_active', true)
            ->orderBy('console_type')
            ->orderBy('duration_hours')
            ->get();
        $units = Unit::where('status', '!=', Unit::STATUS_MAINTENANCE)
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $selectedCustomerId = $request->input('customer_id');
        $selectedUnitId = $request->input('unit_id');
        $selectedPackageId = $request->input('package_id');

        return view('rentals.create', compact('customers', 'packages', 'units', 'selectedCustomerId', 'selectedUnitId', 'selectedPackageId'));
    }

    /**
     * Simpan transaksi sewa walk-in baru.
     * Menggunakan DB::transaction untuk menjamin konsistensi pembuatan rental dan pembaruan status unit.
     */
    public function store(StoreWalkInRentalRequest $request, RentalScheduleService $scheduleService): RedirectResponse
    {
        $rental = DB::transaction(function () use ($request, $scheduleService) {
            $package = RentalPackage::findOrFail($request->package_id);
            $unit = Unit::lockForUpdate()->findOrFail($request->unit_id);
            $customer = Customer::findOrFail($request->customer_id);

            $startImmediately = $request->boolean('start_immediately');
            $startTime = $startImmediately ? now() : Carbon::parse($request->start_time);
            $plannedEndTime = (clone $startTime)->addHours($package->duration_hours);

            // Verifikasi ganda pencegahan bentrok jadwal di dalam database transaction
            if ($scheduleService->hasCollision($unit->id, $startTime, $plannedEndTime)) {
                throw ValidationException::withMessages([
                    'unit_id' => "Unit '{$unit->name}' telah terisi oleh jadwal sewa lain pada jam yang dipilih.",
                ]);
            }

            $packagePrice = $package->price;
            $discount = (float) ($request->input('discount', 0) ?? 0);
            $totalAmount = max(0, $packagePrice - $discount);

            // Tentukan status awal rental
            $initialStatus = $startImmediately ? Rental::STATUS_IN_PROGRESS : Rental::STATUS_BOOKED;

            $rental = Rental::create([
                'rental_code' => Rental::generateCode(),
                'customer_id' => $customer->id,
                'unit_id' => $unit->id,
                'package_id' => $package->id,
                'cashier_id' => Auth::id(),
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => $startTime,
                'started_at' => $startImmediately ? $startTime : null,
                'planned_end_time' => $plannedEndTime,
                'package_price' => $packagePrice,
                'package_duration_hours' => $package->duration_hours,
                'hourly_overdue_penalty' => $package->hourly_overdue_penalty,
                'additional_hours' => 0,
                'additional_fee' => 0.00,
                'overdue_minutes' => 0,
                'penalty_fee' => 0.00,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'status' => $initialStatus,
                'payment_status' => Rental::PAYMENT_UNPAID,
                'notes' => $request->notes,
            ]);

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange(null, $initialStatus, Auth::id(), $startImmediately ? 'Walk-in mulai langsung' : 'Jadwal walk-in dibuat');

            return $rental;
        });

        $openStr = (string) config('playrent.opening_time', '08:00');
        $closeStr = (string) config('playrent.closing_time', '23:00');
        $openAt = $rental->start_time->copy()->setTimeFromTimeString($openStr);
        $closeAt = $rental->start_time->copy()->setTimeFromTimeString($closeStr);
        $outsideHours = $rental->start_time->toDateString() !== $rental->planned_end_time->toDateString()
            || $rental->start_time->lt($openAt)
            || $rental->planned_end_time->gt($closeAt);

        $redirect = redirect()->route('rentals.show', $rental)
            ->with('success', "Transaksi sewa '{$rental->rental_code}' berhasil dibuat. Unit '{$rental->unit->name}' siap digunakan.");

        if ($outsideHours) {
            $redirect->with('warning', "Catatan: Transaksi ini berada di luar jam operasional standar ({$openStr} - {$closeStr} WIB).");
        }

        return $redirect;
    }

    /**
     * Tampilkan detail rincian transaksi sewa rental.
     */
    public function show(Rental $rental): View
    {
        abort_unless(Auth::user()->can('rentals.view'), 403, 'Anda tidak memiliki hak akses untuk melihat rincian transaksi sewa.');

        $rental->load(['customer', 'unit', 'package', 'cashier', 'payments', 'statusLogs.user']);

        return view('rentals.show', compact('rental'));
    }

    /**
     * Tampilkan formulir ubah catatan/jadwal transaksi sewa (sebelum sesi bermain dimulai).
     */
    public function edit(Rental $rental): View|RedirectResponse
    {
        abort_unless(Auth::user()->can('rentals.create'), 403, 'Anda tidak memiliki hak akses untuk mengedit data sewa.');

        if ($rental->status !== Rental::STATUS_BOOKED) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi berstatus Dipesan (Booking) yang dapat diubah.');
        }

        return view('rentals.edit', compact('rental'));
    }

    /**
     * Simpan pembaruan data transaksi sewa yang belum dimulai.
     */
    public function update(UpdateRentalRequest $request, Rental $rental): RedirectResponse
    {
        if ($rental->status !== Rental::STATUS_BOOKED) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Hanya transaksi berstatus Dipesan (Booking) yang dapat diubah.');
        }

        DB::transaction(function () use ($request, $rental) {
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);
            $discount = (float) ($request->input('discount', $rental->discount) ?? 0);
            $totalAmount = max(0, $rental->package_price + $rental->additional_fee + $rental->penalty_fee - $discount);

            $rental->update([
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'notes' => $request->notes,
            ]);
            $rental->syncPaymentStatus();
        });

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Data transaksi sewa '{$rental->rental_code}' berhasil diperbarui.");
    }

    /**
     * Hapus transaksi rental dari sistem (Khusus Admin dan hanya transaksi status batal / booking belum main).
     */
    public function destroy(Rental $rental): RedirectResponse
    {
        abort_unless(Auth::user()->can('rentals.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus data transaksi rental.');

        // Proteksi integritas audit: sesi yang sedang berjalan atau sudah selesai tidak boleh dihapus dari database
        if (in_array($rental->status, [Rental::STATUS_IN_PROGRESS, Rental::STATUS_COMPLETED])) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Transaksi yang sedang berjalan atau sudah selesai tidak dapat dihapus demi integritas keuangan.');
        }

        DB::transaction(function () use ($rental) {
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            $rental->delete();

            app(UnitStatusService::class)->sync($unit);
        });

        return redirect()->route('rentals.index')
            ->with('success', "Transaksi sewa '{$rental->rental_code}' berhasil dihapus dari sistem.");
    }
}
