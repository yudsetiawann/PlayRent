<?php

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Artisan;

Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

$outDir = __DIR__.'/receipts';
if (! is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
$customer = Customer::firstOrFail();
$unit = Unit::firstOrFail();
$pkg = RentalPackage::where('console_type', $unit->type)->firstOrFail();

$makePdf = function (string $filename, array $rentalAttrs, array $paymentAttrs) use ($outDir, $customer, $unit, $pkg, $kasir) {
    $rental = Rental::create(array_merge([
        'rental_code' => Rental::generateCode(),
        'customer_id' => $customer->id,
        'unit_id' => $unit->id,
        'package_id' => $pkg->id,
        'cashier_id' => $kasir->id,
        'rental_type' => Rental::TYPE_WALK_IN,
        'start_time' => now(),
        'planned_end_time' => now()->addHours($pkg->duration_hours),
        'package_price' => $pkg->price,
        'total_amount' => $pkg->price,
        'status' => Rental::STATUS_COMPLETED,
        'payment_status' => Rental::PAYMENT_PAID,
    ], $rentalAttrs));

    $payment = Payment::create(array_merge([
        'payment_code' => Payment::generateCode(),
        'type' => Payment::TYPE_PAYMENT,
        'rental_id' => $rental->id,
        'cashier_id' => $kasir->id,
        'amount' => $rental->total_amount,
        'payment_method' => Payment::METHOD_CASH,
        'payment_date' => now(),
    ], $paymentAttrs));

    $payment->load(['rental.customer', 'rental.unit', 'rental.package', 'cashier']);
    $pdf = Pdf::loadView('receipts.pdf_receipt', compact('payment'))
        ->setPaper([0, 0, 226.77, 560], 'portrait');

    file_put_contents("{$outDir}/{$filename}.pdf", $pdf->output());
    echo "Generated {$filename}.pdf\n";
};

// 1. Biasa
$makePdf('01-biasa', [], ['cash_tendered' => $pkg->price, 'cash_change' => 0]);

// 2. Dengan denda
$makePdf('02-denda', [
    'overdue_minutes' => 25,
    'penalty_fee' => 20000,
    'total_amount' => (float) $pkg->price + 20000,
], ['amount' => (float) $pkg->price + 20000, 'cash_tendered' => (float) $pkg->price + 20000, 'cash_change' => 0]);

// 3. Dengan diskon
$makePdf('03-diskon', [
    'discount' => 5000,
    'total_amount' => max(0, (float) $pkg->price - 5000),
], ['amount' => max(0, (float) $pkg->price - 5000), 'payment_method' => Payment::METHOD_QRIS, 'reference_number' => 'QRIS-RCP-003']);

// 4. Tunai dengan kembalian
$makePdf('04-kembalian', [], ['cash_tendered' => 100000, 'cash_change' => 100000 - (float) $pkg->price]);

// 5. Belum lunas (sebagian)
$makePdf('05-belum-lunas', [
    'payment_status' => Rental::PAYMENT_PARTIALLY_PAID,
], ['amount' => 10000, 'cash_tendered' => 10000, 'cash_change' => 0]);

// 6. Refund
$makePdf('06-refund', [
    'status' => Rental::STATUS_CANCELLED,
    'payment_status' => Rental::PAYMENT_REFUNDED,
    'cancellation_reason' => 'Pelanggan batal sebelum bermain karena keperluan mendadak.',
], [
    'type' => Payment::TYPE_REFUND,
    'amount' => (float) $pkg->price,
    'refund_reason' => 'Pengembalian penuh karena pembatalan resmi sebelum sesi dimulai.',
]);
