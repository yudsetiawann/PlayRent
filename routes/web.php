<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\CustomerBookingController;
use App\Http\Controllers\Customer\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\RentalPackageController;
use App\Http\Controllers\Master\UnitController;
use App\Http\Controllers\Master\UnitStatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Rental\PaymentController;
use App\Http\Controllers\Rental\RentalController;
use App\Http\Controllers\Rental\RentalOperationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Katalog Publik Unit Konsol & Paket Tarif Sewa (Fase 11)
Route::get('/katalog/unit', [CustomerPortalController::class, 'units'])->name('catalog.units');
Route::get('/katalog/paket', [CustomerPortalController::class, 'packages'])->name('catalog.packages');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Unit Konsol (Admin: Full CRUD, Kasir: View & Status Update)
    Route::middleware('role:admin|kasir')->group(function () {
        Route::resource('units', UnitController::class);
        Route::patch('units/{unit}/status', [UnitStatusController::class, 'update'])->name('units.status.update');

        // Master Paket & Tarif Rental (Admin: Full CRUD, Kasir: View)
        Route::resource('packages', RentalPackageController::class);

        // Data Pelanggan (Admin: Full CRUD, Kasir: View, Create, Edit)
        Route::resource('customers', CustomerController::class);

        // Transaksi Rental PlayStation (Bagian 1: Walk-in, Hitung Tarif, Bentrok Jadwal, Status Unit)
        Route::resource('rentals', RentalController::class);

        // Alur Operasional Transaksi Rental (Bagian 2: Mulai, Selesai, Perpanjang, Batal)
        Route::post('rentals/{rental}/start', [RentalOperationController::class, 'start'])->name('rentals.start');
        Route::post('rentals/{rental}/finish', [RentalOperationController::class, 'finish'])->name('rentals.finish');
        Route::post('rentals/{rental}/extend', [RentalOperationController::class, 'extend'])->name('rentals.extend');
        Route::post('rentals/{rental}/cancel', [RentalOperationController::class, 'cancel'])->name('rentals.cancel');

        // Pembayaran & Refund Kasir (Fase 10 & K7)
        Route::get('rentals/{rental}/pay', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('rentals/{rental}/pay', [PaymentController::class, 'store'])->name('payments.store');
        Route::post('rentals/{rental}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
    });

    // Cetak & Unduh Struk Pembayaran PDF (Admin, Kasir, & Pelanggan Pemilik)
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    // Portal Mandiri Pelanggan (Role: Pelanggan) (Fase 11)
    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('customer.')->group(function () {
        Route::get('booking/baru', [CustomerBookingController::class, 'create'])->name('bookings.create');
        Route::post('booking', [CustomerBookingController::class, 'store'])->name('bookings.store');
        Route::get('riwayat-sewa', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::get('riwayat-sewa/{rental}', [CustomerBookingController::class, 'show'])->name('bookings.show');
        Route::post('riwayat-sewa/{rental}/batal', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
    });
});

// Rute Khusus Administrator (RBAC & Manajemen Pengguna & Laporan)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);

    // Laporan Keuangan & Ekspor (Fase 12)
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});

require __DIR__.'/auth.php';
