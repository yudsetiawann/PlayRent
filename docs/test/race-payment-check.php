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
use Illuminate\Support\Facades\Artisan;

Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

$kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
$unit = Unit::where('status', Unit::STATUS_AVAILABLE)->firstOrFail();
$pkg = RentalPackage::where('console_type', $unit->type)->firstOrFail();
$customer = Customer::firstOrFail();

$rental = Rental::create([
    'rental_code' => 'TRX-RACE-PAY',
    'customer_id' => $customer->id,
    'unit_id' => $unit->id,
    'package_id' => $pkg->id,
    'rental_type' => Rental::TYPE_WALK_IN,
    'start_time' => now(),
    'planned_end_time' => now()->addHour(),
    'package_price' => 15000,
    'total_amount' => 15000,
    'status' => Rental::STATUS_IN_PROGRESS,
    'payment_status' => Rental::PAYMENT_UNPAID,
]);

$workerCode = <<<'PHP'
<?php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$kasir = App\Models\User::find($argv[1]);
\Illuminate\Support\Facades\Auth::login($kasir);

$request = Illuminate\Http\Request::create("/rentals/{$argv[2]}/pay", 'POST', [
    'payment_method' => 'cash',
    'amount' => 15000,
    'cash_tendered' => 15000,
]);
$session = $app['session']->driver();
$session->start();
$request->setLaravelSession($session);
$request->headers->set('X-CSRF-TOKEN', $session->token());
$request->request->set('_token', $session->token());

$response = $kernel->handle($request);
echo "PID=" . getmypid() . " HTTP=" . $response->getStatusCode() . "\n";
PHP;

$workerPath = __DIR__.'/race_pay_worker.php';
file_put_contents($workerPath, $workerCode);

$cmd = sprintf('php "%s" %d %d', $workerPath, $kasir->id, $rental->id);
$pipes1 = [];
$pipes2 = [];
$p1 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes1, dirname(__DIR__, 2));
$p2 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes2, dirname(__DIR__, 2));

$out1 = stream_get_contents($pipes1[1]).stream_get_contents($pipes1[2]);
$out2 = stream_get_contents($pipes2[1]).stream_get_contents($pipes2[2]);
proc_close($p1);
proc_close($p2);

@unlink($workerPath);

$count = Payment::where('rental_id', $rental->id)->count();
$totalPaid = Payment::where('rental_id', $rental->id)->sum('amount');

echo "Worker 1: " . trim($out1) . "\n";
echo "Worker 2: " . trim($out2) . "\n";
echo "Payments recorded: {$count}, Total paid: {$totalPaid}\n";
