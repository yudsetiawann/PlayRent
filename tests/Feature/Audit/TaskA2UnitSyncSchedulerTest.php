<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskA2UnitSyncSchedulerTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected Unit $maintUnit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-A2', 'name' => 'PS5 A2', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->maintUnit = Unit::create(['code' => 'PS5-A2-MNT', 'name' => 'PS5 A2 Mnt', 'type' => 'PS5', 'status' => Unit::STATUS_MAINTENANCE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 2 Jam', 'console_type' => 'PS5', 'duration_hours' => 2,
            'price' => 30000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_units_sync_status_command_transitions_booked_at_30_minutes_and_preserves_maintenance(): void
    {
        // Booking 20:00 dibuat pukul 14:00 -> unit available
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_time' => '2026-12-10 20:00:00',
        ])->assertRedirect();

        $booking = Rental::latest('id')->firstOrFail();
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);

        // Majukan waktu ke 19:29 (31 menit sebelum mulai) -> masih available
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 19, 29, 0, 'Asia/Jakarta'));
        $this->artisan('units:sync-status')->assertExitCode(0);
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);

        // Majukan waktu ke 19:30 (tepat 30 menit sebelum mulai) -> menjadi booked
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 19, 30, 0, 'Asia/Jakarta'));
        $this->artisan('units:sync-status')->assertExitCode(0);
        $this->assertEquals(Unit::STATUS_BOOKED, $this->unit->fresh()->status);
        $this->assertEquals(Unit::STATUS_MAINTENANCE, $this->maintUnit->fresh()->status);

        // Mulai lalu selesaikan sesi -> kembali available
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 20, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$booking->id}/start")->assertSessionHas('success');
        $this->assertEquals(Unit::STATUS_IN_USE, $this->unit->fresh()->status);

        Carbon::setTestNow(Carbon::create(2026, 12, 10, 22, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$booking->id}/finish")->assertSessionHas('success');
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);
    }
}
