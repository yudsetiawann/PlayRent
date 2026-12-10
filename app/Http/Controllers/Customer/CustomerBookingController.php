<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CancelBookingRequest;
use App\Http\Requests\Customer\StoreCustomerBookingRequest;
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

class CustomerBookingController extends Controller
{
    /**
     * Tampilkan seluruh riwayat transaksi sewa milik pelanggan yang login (Data Isolation).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        if (! $customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'code' => Customer::generateCode(),
                'name' => $user->name,
                'phone' => $user->phone ?: '081234567890',
                'identity_type' => 'ktp',
            ]);
        }

        $query = Rental::where('customer_id', $customer->id)
            ->with(['unit', 'package', 'payments'])
            ->latest();

        // Pencarian kode rental atau nama konsol
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter status sewa
        if ($status = $request->input('status')) {
            $query->filterStatus($status);
        }

        $rentals = $query->paginate(8)->withQueryString();

        $stats = [
            'total' => Rental::where('customer_id', $customer->id)->count(),
            'booked' => Rental::where('customer_id', $customer->id)->where('status', Rental::STATUS_BOOKED)->count(),
            'in_progress' => Rental::where('customer_id', $customer->id)->where('status', Rental::STATUS_IN_PROGRESS)->count(),
            'completed' => Rental::where('customer_id', $customer->id)->where('status', Rental::STATUS_COMPLETED)->count(),
        ];

        return view('customer.bookings.index', compact('rentals', 'stats'));
    }

    /**
     * Tampilkan formulir pemesanan booking rental konsol PlayStation secara mandiri.
     */
    public function create(Request $request): View
    {
        $units = Unit::where('status', '!=', Unit::STATUS_MAINTENANCE)
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $packages = RentalPackage::where('is_active', true)
            ->orderBy('console_type')
            ->orderBy('duration_hours')
            ->get();

        $selectedUnitId = $request->input('unit_id');
        $selectedPackageId = $request->input('package_id');

        return view('customer.bookings.create', compact('units', 'packages', 'selectedUnitId', 'selectedPackageId'));
    }

    /**
     * Simpan pemesanan sewa mandiri pelanggan dengan pencegahan bentrok jadwal.
     */
    public function store(StoreCustomerBookingRequest $request, RentalScheduleService $scheduleService): RedirectResponse
    {
        $rental = DB::transaction(function () use ($request, $scheduleService) {
            $user = Auth::user();

            $customer = $user->customer ?? Customer::create([
                'user_id' => $user->id,
                'code' => Customer::generateCode(),
                'name' => $user->name,
                'phone' => $user->phone ?: '081234567890',
                'identity_type' => 'ktp',
            ]);

            $package = RentalPackage::findOrFail($request->package_id);
            $unit = Unit::lockForUpdate()->findOrFail($request->unit_id);

            $startTime = Carbon::parse($request->start_time);
            $plannedEndTime = (clone $startTime)->addHours($package->duration_hours);

            // Verifikasi bentrok jadwal di dalam database transaction
            if ($scheduleService->hasCollision($unit->id, $startTime, $plannedEndTime)) {
                throw ValidationException::withMessages([
                    'start_time' => "Unit konsol '{$unit->name}' telah terisi oleh pesanan sewa lain pada jam yang dipilih.",
                ]);
            }

            $rental = Rental::create([
                'rental_code' => Rental::generateCode(),
                'customer_id' => $customer->id,
                'unit_id' => $unit->id,
                'package_id' => $package->id,
                'cashier_id' => null,
                'rental_type' => Rental::TYPE_BOOKING,
                'start_time' => $startTime,
                'planned_end_time' => $plannedEndTime,
                'package_price' => $package->price,
                'package_duration_hours' => $package->duration_hours,
                'hourly_overdue_penalty' => $package->hourly_overdue_penalty,
                'discount' => 0.00,
                'total_amount' => $package->price,
                'status' => Rental::STATUS_BOOKED,
                'payment_status' => Rental::PAYMENT_UNPAID,
                'notes' => $request->notes,
            ]);

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange(null, Rental::STATUS_BOOKED, Auth::id(), 'Booking online pelanggan');

            return $rental;
        });

        return redirect()->route('customer.bookings.show', $rental)
            ->with('success', "Booking sewa '{$rental->rental_code}' berhasil dibuat! Silakan datang tepat waktu sesuai jadwal yang Anda pilih.");
    }

    /**
     * Tampilkan detail rincian transaksi sewa pelanggan (Diproteksi Policy Isolasi Data).
     */
    public function show(Rental $rental): View
    {
        $user = Auth::user();
        $isOwner = $rental->customer && $rental->customer->user_id === $user->id;

        abort_unless($isOwner, 403, 'Anda tidak memiliki hak akses untuk melihat rincian sewa milik pelanggan lain.');

        $rental->load(['unit', 'package', 'payments']);

        return view('customer.bookings.show', compact('rental'));
    }

    /**
     * Membatalkan pesanan booking mandiri pelanggan (hanya berlaku jika status masih 'booked').
     */
    public function cancel(CancelBookingRequest $request, Rental $rental): RedirectResponse
    {
        $user = Auth::user();
        $isOwner = $rental->customer && $rental->customer->user_id === $user->id;

        abort_unless($isOwner, 403, 'Anda tidak memiliki hak akses untuk membatalkan pesanan sewa ini.');

        if ($rental->status !== Rental::STATUS_BOOKED) {
            return redirect()->route('customer.bookings.show', $rental)
                ->with('error', 'Hanya pesanan berstatus Dipesan (Booking) yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($request, $rental) {
            $unit = Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            $rental->update([
                'status' => Rental::STATUS_CANCELLED,
                'cancellation_reason' => $request->cancellation_reason,
                'actual_end_time' => now(),
            ]);

            app(UnitStatusService::class)->sync($unit);
            $rental->logStatusChange(Rental::STATUS_BOOKED, Rental::STATUS_CANCELLED, Auth::id(), $request->cancellation_reason);
        });

        return redirect()->route('customer.bookings.index')
            ->with('success', "Pesanan booking '{$rental->rental_code}' berhasil dibatalkan.");
    }
}
