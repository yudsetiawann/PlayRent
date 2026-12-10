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

class TaskB3OperatingHoursTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg1h;

    protected RentalPackage $pkg2h;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 6, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-B3', 'name' => 'PS5 B3', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg1h = RentalPackage::create([
            'name' => 'PS5 1 Jam', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
        $this->pkg2h = RentalPackage::create([
            'name' => 'PS5 2 Jam', 'console_type' => 'PS5', 'duration_hours' => 2,
            'price' => 30000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_customer_booking_operating_hours_boundaries(): void
    {
        // 07:59 -> ditolak
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg1h->id,
            'start_time' => '2026-12-10 07:59:00',
        ])->assertSessionHasErrors('start_time');

        // 08:00 tepat -> lolos
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg1h->id,
            'start_time' => '2026-12-10 08:00:00',
        ])->assertRedirect();

        // 22:00 + 2 jam (melewati 23:00 & tengah malam) -> ditolak
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'start_time' => '2026-12-10 22:00:00',
        ])->assertSessionHasErrors('start_time');

        // 21:00 + 2 jam = 23:00 tepat -> lolos
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'start_time' => '2026-12-10 21:00:00',
        ])->assertRedirect();

        // 23:00 tepat + 1 jam -> ditolak
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg1h->id,
            'start_time' => '2026-12-10 23:00:00',
        ])->assertSessionHasErrors('start_time');

        // 03:00 dini hari -> ditolak
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg1h->id,
            'start_time' => '2026-12-11 03:00:00',
        ])->assertSessionHasErrors('start_time');
    }

    public function test_walk_in_outside_operating_hours_succeeds_with_warning(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 22, 30, 0, 'Asia/Jakarta'));

        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'start_immediately' => '1',
        ])->assertRedirect()->assertSessionHas('warning');
    }
}
