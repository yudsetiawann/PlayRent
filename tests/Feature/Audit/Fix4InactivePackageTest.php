<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fix4InactivePackageTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $inactivePkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-FIX4', 'name' => 'PS5 Fix4', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->inactivePkg = RentalPackage::create([
            'name' => 'PS5 Nonaktif Fix4', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => false,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_walk_in_and_customer_booking_reject_inactive_package(): void
    {
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->inactivePkg->id,
            'start_immediately' => '1',
        ])->assertSessionHasErrors('package_id');

        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->inactivePkg->id,
            'start_time' => '2026-12-09 16:00:00',
        ])->assertSessionHasErrors('package_id');
    }
}
