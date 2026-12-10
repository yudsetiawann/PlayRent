<?php

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

// Ensure playrent_test is fresh & seeded
Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

$unit = Unit::where('status', Unit::STATUS_AVAILABLE)->firstOrFail();
$pkg = RentalPackage::where('console_type', $unit->type)->firstOrFail();
$kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
$customer = Customer::firstOrFail();

$workerCode = <<<'PHP'
<?php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kasir = App\Models\User::find($argv[1]);
\Illuminate\Support\Facades\Auth::login($kasir);

$request = Illuminate\Http\Request::create('/rentals', 'POST', [
    'customer_id' => $argv[2],
    'unit_id' => $argv[3],
    'package_id' => $argv[4],
    'start_immediately' => '0',
    'start_time' => '2026-12-10 15:00:00',
    'discount' => 0,
]);
// Bypass CSRF for direct controller/middleware simulation by setting session token
$session = $app['session']->driver();
$session->start();
$request->setLaravelSession($session);
$request->headers->set('X-CSRF-TOKEN', $session->token());
$request->request->set('_token', $session->token());

$response = $kernel->handle($request);
echo "PID=" . getmypid() . " HTTP=" . $response->getStatusCode() . " LOC=" . ($response->headers->get('Location') ?? '-') . "\n";
PHP;

$workerPath = __DIR__.'/race_worker.php';
file_put_contents($workerPath, $workerCode);

$cmd = sprintf('php "%s" %d %d %d %d', $workerPath, $kasir->id, $customer->id, $unit->id, $pkg->id);
$pipes1 = [];
$pipes2 = [];
$p1 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes1, dirname(__DIR__, 2));
$p2 = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes2, dirname(__DIR__, 2));

$out1 = stream_get_contents($pipes1[1]).stream_get_contents($pipes1[2]);
$out2 = stream_get_contents($pipes2[1]).stream_get_contents($pipes2[2]);
proc_close($p1);
proc_close($p2);

@unlink($workerPath);

$count = Rental::where('unit_id', $unit->id)
    ->where('start_time', '2026-12-10 15:00:00')
    ->count();

echo "Worker 1: " . trim($out1) . "\n";
echo "Worker 2: " . trim($out2) . "\n";
echo "Created rentals for same unit & time: {$count}\n";
