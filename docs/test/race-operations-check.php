<?php

/**
 * Uji konkurensi paralel (2 proses terpisah bersamaan) terhadap database MySQL playrent_test.
 * Menguji: start x2, extend x2, finish x2, cancel x2, pay x2.
 * Exit code != 0 jika ada assertion yang gagal.
 */
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

if (config('database.default') !== 'mysql' || config('database.connections.mysql.database') !== 'playrent_test') {
    fwrite(STDERR, "ERROR: Skrip ini wajib dijalankan dengan DB_CONNECTION=mysql DB_DATABASE=playrent_test\n");
    exit(1);
}

Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

$kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
$unit = Unit::where('status', Unit::STATUS_AVAILABLE)->firstOrFail();
$pkg = RentalPackage::where('console_type', $unit->type)->firstOrFail();
$customer = Customer::firstOrFail();

$workerCode = <<<'PHP'
<?php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$actor = App\Models\User::find($argv[1]);
\Illuminate\Support\Facades\Auth::login($actor);

$payload = json_decode(base64_decode($argv[3]), true) ?: [];
$request = Illuminate\Http\Request::create($argv[2], 'POST', $payload);
$session = $app['session']->driver();
$session->start();
$request->setLaravelSession($session);
$request->headers->set('X-CSRF-TOKEN', $session->token());
$request->request->set('_token', $session->token());

$response = $kernel->handle($request);
echo "PID=" . getmypid() . " HTTP=" . $response->getStatusCode() . " LOC=" . ($response->headers->get('Location') ?? '-') . "\n";
PHP;

$workerPath = __DIR__.'/race_op_worker.php';
file_put_contents($workerPath, $workerCode);

$failures = [];
$assertTrue = function (bool $cond, string $msg) use (&$failures) {
    if (! $cond) {
        $failures[] = $msg;
        echo "[FAIL] {$msg}\n";
    } else {
        echo "[PASS] {$msg}\n";
    }
};

$runPair = function (int $userId, string $uri, array $payload) use ($workerPath) {
    $b64 = base64_encode(json_encode($payload));
    $cmd = sprintf('php "%s" %d "%s" %s', $workerPath, $userId, $uri, $b64);
    $p1 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes1, dirname(__DIR__, 2));
    $p2 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes2, dirname(__DIR__, 2));
    $o1 = trim(stream_get_contents($pipes1[1]).stream_get_contents($pipes1[2]));
    $o2 = trim(stream_get_contents($pipes2[1]).stream_get_contents($pipes2[2]));
    proc_close($p1);
    proc_close($p2);

    return [$o1, $o2];
};

// 1. start x2 paralel pada rental yang sama
$rStart = Rental::create([
    'rental_code' => 'TRX-PAR-START', 'customer_id' => $customer->id, 'unit_id' => $unit->id,
    'package_id' => $pkg->id, 'rental_type' => Rental::TYPE_BOOKING,
    'start_time' => now(), 'planned_end_time' => now()->addHours(2),
    'package_price' => $pkg->price, 'package_duration_hours' => $pkg->duration_hours,
    'hourly_overdue_penalty' => $pkg->hourly_overdue_penalty,
    'total_amount' => $pkg->price,
    'status' => Rental::STATUS_BOOKED, 'payment_status' => Rental::PAYMENT_UNPAID,
]);
[$s1, $s2] = $runPair($kasir->id, "/rentals/{$rStart->id}/start", []);
echo "start x2: W1=[{$s1}] | W2=[{$s2}]\n";
$rStart->refresh();
$assertTrue($rStart->status === Rental::STATUS_IN_PROGRESS && $rStart->started_at !== null, 'start x2 -> status in_progress & 1 started_at');

// 2. extend x2 paralel (+1 jam) saat booking berikutnya menyisakan tepat 1 jam ruang
Rental::create([
    'rental_code' => 'TRX-PAR-BLOCK', 'customer_id' => $customer->id, 'unit_id' => $unit->id,
    'package_id' => $pkg->id, 'rental_type' => Rental::TYPE_BOOKING,
    'start_time' => $rStart->planned_end_time->copy()->addHour(),
    'planned_end_time' => $rStart->planned_end_time->copy()->addHours(2),
    'package_price' => $pkg->price, 'total_amount' => $pkg->price,
    'status' => Rental::STATUS_BOOKED, 'payment_status' => Rental::PAYMENT_UNPAID,
]);
[$e1, $e2] = $runPair($kasir->id, "/rentals/{$rStart->id}/extend", ['additional_hours' => 1]);
echo "extend x2: W1=[{$e1}] | W2=[{$e2}]\n";
$rStart->refresh();
$expectedHourly = $pkg->duration_hours > 0 ? ((float) $pkg->price / $pkg->duration_hours) : (float) $pkg->price;
$assertTrue($rStart->additional_hours === 1 && abs((float) $rStart->additional_fee - $expectedHourly) < 0.01, 'extend x2 -> hanya 1 extend (+1 jam) berhasil');

// 3. finish x2 paralel (mundurkan planned_end_time 1 jam 30 menit agar aman di rentang denda 2 jam)
$rStart->update(['planned_end_time' => now()->subMinutes(90)]);
[$f1, $f2] = $runPair($kasir->id, "/rentals/{$rStart->id}/finish", []);
echo "finish x2: W1=[{$f1}] | W2=[{$f2}]\n";
$rStart->refresh();
$expectedPenalty = 2 * (float) $pkg->hourly_overdue_penalty;
$assertTrue($rStart->status === Rental::STATUS_COMPLETED && abs((float) $rStart->penalty_fee - $expectedPenalty) < 0.01, 'finish x2 -> completed & denda tercatat sekali');

// 4. pay x2 paralel dengan sisa tagihan hanya cukup untuk 1 pembayaran
$rPay = Rental::create([
    'rental_code' => 'TRX-PAR-PAY', 'customer_id' => $customer->id, 'unit_id' => $unit->id,
    'package_id' => $pkg->id, 'rental_type' => Rental::TYPE_WALK_IN,
    'start_time' => now()->addHours(10), 'planned_end_time' => now()->addHours(11),
    'package_price' => 15000, 'total_amount' => 15000,
    'status' => Rental::STATUS_COMPLETED, 'payment_status' => Rental::PAYMENT_UNPAID,
]);
[$p1, $p2] = $runPair($kasir->id, "/rentals/{$rPay->id}/pay", ['payment_method' => 'cash', 'amount' => 15000, 'cash_tendered' => 15000]);
echo "pay x2: W1=[{$p1}] | W2=[{$p2}]\n";
$payCount = Payment::where('rental_id', $rPay->id)->count();
$assertTrue($payCount === 1 && $rPay->fresh()->payment_status === Rental::PAYMENT_PAID, 'pay x2 -> tepat 1 pembayaran tercatat & status paid');

// 5. cancel x2 paralel pada booking yang sama
$rCancel = Rental::create([
    'rental_code' => 'TRX-PAR-CANC', 'customer_id' => $customer->id, 'unit_id' => $unit->id,
    'package_id' => $pkg->id, 'rental_type' => Rental::TYPE_BOOKING,
    'start_time' => now()->addHours(12), 'planned_end_time' => now()->addHours(13),
    'package_price' => $pkg->price, 'total_amount' => $pkg->price,
    'status' => Rental::STATUS_BOOKED, 'payment_status' => Rental::PAYMENT_UNPAID,
]);
[$c1, $c2] = $runPair($kasir->id, "/rentals/{$rCancel->id}/cancel", ['cancellation_reason' => 'Alasan paralel batal']);
echo "cancel x2: W1=[{$c1}] | W2=[{$c2}]\n";
$rCancel->refresh();
$assertTrue($rCancel->status === Rental::STATUS_CANCELLED && $rCancel->cancellation_reason === 'Alasan paralel batal', 'cancel x2 -> satu pembatalan & satu alasan');

// 6. refund x2 paralel pada transaksi cancelled dengan net_paid = 20000
$rRefund = Rental::create([
    'rental_code' => 'TRX-PAR-REF', 'customer_id' => $customer->id, 'unit_id' => $unit->id,
    'package_id' => $pkg->id, 'rental_type' => Rental::TYPE_BOOKING,
    'start_time' => now()->addHours(14), 'planned_end_time' => now()->addHours(15),
    'package_price' => 20000, 'total_amount' => 20000,
    'status' => Rental::STATUS_CANCELLED, 'payment_status' => Rental::PAYMENT_PAID,
]);
Payment::create([
    'payment_code' => 'PAY-PAR-REF-IN', 'type' => Payment::TYPE_PAYMENT,
    'rental_id' => $rRefund->id, 'cashier_id' => $kasir->id,
    'amount' => 20000, 'payment_method' => Payment::METHOD_CASH, 'payment_date' => now(),
]);
[$ref1, $ref2] = $runPair($kasir->id, "/rentals/{$rRefund->id}/refund", [
    'amount' => 20000, 'payment_method' => 'cash', 'refund_reason' => 'Refund paralel satu kali saja',
]);
echo "refund x2: W1=[{$ref1}] | W2=[{$ref2}]\n";
$refundCount = Payment::where('rental_id', $rRefund->id)->where('type', Payment::TYPE_REFUND)->count();
$rRefund->refresh();
$assertTrue($refundCount === 1 && $rRefund->net_paid === 0.0 && $rRefund->payment_status === Rental::PAYMENT_REFUNDED, 'refund x2 -> tepat 1 refund tercatat & status refunded');

@unlink($workerPath);

if (! empty($failures)) {
    exit(1);
}
echo "ALL PARALLEL CONCURRENCY CHECKS PASSED.\n";
