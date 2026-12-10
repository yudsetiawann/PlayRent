<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dashboard utama yang dinamis dan terisolasi sesuai Role pengguna:
     * - Admin: Analitik manajerial, omzet hari ini & bulan ini, statistik unit, unit terlaris, grafik 7 hari.
     * - Kasir: Operasional kasir, konsol sedang aktif, jadwal booking hari ini, tagihan pending, tombol aksi.
     * - Pelanggan: Sesi aktif, riwayat sewa pribadi, total jam main, pengeluaran, rekomendasi paket.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('kasir')) {
            return $this->cashierDashboard($user);
        }

        return $this->customerDashboard($user);
    }

    /**
     * Data Dashboard Khusus Administrator.
     */
    private function adminDashboard(): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // 1. Metrik Keuangan (Pembayaran bersih = payment - refund)
        $omzetToday = (float) Payment::where('type', Payment::TYPE_PAYMENT)->whereDate('payment_date', $today)->sum('amount')
            - (float) Payment::where('type', Payment::TYPE_REFUND)->whereDate('payment_date', $today)->sum('amount');
        $omzetMonth = (float) Payment::where('type', Payment::TYPE_PAYMENT)->where('payment_date', '>=', $startOfMonth)->sum('amount')
            - (float) Payment::where('type', Payment::TYPE_REFUND)->where('payment_date', '>=', $startOfMonth)->sum('amount');
        $totalRentals = Rental::count();
        $rentalsThisMonth = Rental::where('created_at', '>=', $startOfMonth)->count();

        // 2. Statistik Unit Konsol
        $unitsCount = [
            'total' => Unit::count(),
            'available' => Unit::where('status', Unit::STATUS_AVAILABLE)->count(),
            'in_use' => Unit::where('status', Unit::STATUS_IN_USE)->count(),
            'booked' => Unit::where('status', Unit::STATUS_BOOKED)->count(),
            'maintenance' => Unit::where('status', Unit::STATUS_MAINTENANCE)->count(),
        ];

        // 3. 5 Unit Konsol Terpopuler (Paling Sering Disewa)
        $popularUnits = Unit::withCount('rentals')
            ->orderByDesc('rentals_count')
            ->take(5)
            ->get();

        // 4. 5 Transaksi Sewa Terbaru
        $recentRentals = Rental::with(['customer', 'unit', 'package'])
            ->latest()
            ->take(5)
            ->get();

        // 5. Tren Pendapatan 7 Hari Terakhir
        $dailyRevenues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = (float) Payment::whereDate('payment_date', $date)->sum('amount');
            $dailyRevenues[] = [
                'day' => $date->translatedFormat('D, d M'),
                'short_day' => $date->translatedFormat('d M'),
                'revenue' => $revenue,
                'formatted' => 'Rp '.number_format($revenue, 0, ',', '.'),
            ];
        }

        $maxRevenue = max(array_column($dailyRevenues, 'revenue')) ?: 1;

        // Metrik Pengguna & Pelanggan
        $totalCustomers = Customer::count();
        $totalStaff = User::role(['admin', 'kasir'])->count();

        return view('dashboard.admin', compact(
            'omzetToday',
            'omzetMonth',
            'totalRentals',
            'rentalsThisMonth',
            'unitsCount',
            'popularUnits',
            'recentRentals',
            'dailyRevenues',
            'maxRevenue',
            'totalCustomers',
            'totalStaff'
        ));
    }

    /**
     * Data Dashboard Khusus Kasir.
     */
    private function cashierDashboard(User $user): View
    {
        $today = Carbon::today();

        // 1. Konsol yang Sedang Aktif Digunakan (In Progress)
        $activeSessions = Rental::where('status', Rental::STATUS_IN_PROGRESS)
            ->with(['unit', 'customer', 'package'])
            ->orderBy('planned_end_time')
            ->get();

        // 2. Booking Hari Ini yang Menunggu Kedatangan Pelanggan
        $todayBookings = Rental::where('status', Rental::STATUS_BOOKED)
            ->whereDate('start_time', $today)
            ->with(['unit', 'customer', 'package'])
            ->orderBy('start_time')
            ->get();

        // 3. Ringkasan Kas Kasir Hari Ini (Bersih = payment - refund)
        $cashierTodayTotal = (float) Payment::where('type', Payment::TYPE_PAYMENT)->whereDate('payment_date', $today)->sum('amount')
            - (float) Payment::where('type', Payment::TYPE_REFUND)->whereDate('payment_date', $today)->sum('amount');
        $cashierTransactionsCount = Payment::where('type', Payment::TYPE_PAYMENT)->whereDate('payment_date', $today)->count();

        // Transaksi batal yang masih perlu refund (K7)
        $needsRefundRentals = Rental::where('status', Rental::STATUS_CANCELLED)
            ->with(['customer', 'unit', 'payments'])
            ->get()
            ->filter->needs_refund
            ->values();

        // 4. Konsol Siap Pakai (Available)
        $availableUnits = Unit::where('status', Unit::STATUS_AVAILABLE)
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        // 5. Transaksi Perlu Tindakan (Belum Lunas tapi Sesi Sedang Berjalan / Booking)
        $unpaidRentalsCount = Rental::where('payment_status', Rental::PAYMENT_UNPAID)
            ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
            ->count();

        return view('dashboard.cashier', compact(
            'activeSessions',
            'todayBookings',
            'cashierTodayTotal',
            'cashierTransactionsCount',
            'availableUnits',
            'unpaidRentalsCount',
            'needsRefundRentals'
        ));
    }

    /**
     * Data Dashboard Khusus Pelanggan.
     */
    private function customerDashboard(User $user): View
    {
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

        // 1. Sesi Aktif Saya (Sedang Berjalan atau Booking Menunggu Main)
        $myActiveRentals = Rental::where('customer_id', $customer->id)
            ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
            ->with(['unit', 'package', 'payments'])
            ->orderBy('start_time')
            ->get();

        // 2. Statistik Bermain Saya
        $totalBookings = Rental::where('customer_id', $customer->id)->count();
        $completedBookings = Rental::where('customer_id', $customer->id)
            ->where('status', Rental::STATUS_COMPLETED)
            ->count();

        $totalSpent = (float) Rental::where('customer_id', $customer->id)
            ->where('payment_status', Rental::PAYMENT_PAID)
            ->sum('total_amount');

        // Total estimasi jam bermain dari rental yang selesai
        $totalHoursPlayed = (int) Rental::where('customer_id', $customer->id)
            ->where('status', Rental::STATUS_COMPLETED)
            ->join('rental_packages', 'rentals.package_id', '=', 'rental_packages.id')
            ->sum('rental_packages.duration_hours');

        // 3. 3 Riwayat Rental Terakhir
        $recentBookings = Rental::where('customer_id', $customer->id)
            ->with(['unit', 'package'])
            ->latest()
            ->take(3)
            ->get();

        // 4. Rekomendasi Paket Hemat Terpopuler
        $recommendedPackages = RentalPackage::where('is_active', true)
            ->orderBy('price')
            ->take(3)
            ->get();

        return view('dashboard.customer', compact(
            'customer',
            'myActiveRentals',
            'totalBookings',
            'completedBookings',
            'totalSpent',
            'totalHoursPlayed',
            'recentBookings',
            'recommendedPackages'
        ));
    }
}
