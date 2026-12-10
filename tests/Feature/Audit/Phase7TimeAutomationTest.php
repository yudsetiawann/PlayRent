<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use App\Services\RentalScheduleService;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase7TimeAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-F7', 'name' => 'PS5 F7', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 1 Jam', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_overdue_session_and_no_show_booking_do_not_auto_transition(): void
    {
        // 1. Sesi in_progress 10:00 - 11:00
        $inProg = Rental::create([
            'rental_code' => 'TRX-F7-OVERDUE',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 10:00:00',
            'planned_end_time' => '2026-12-09 11:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unit->update(['status' => Unit::STATUS_IN_USE]);

        // 2. Booking no-show 12:00 - 13:00
        $unit2 = Unit::create(['code' => 'PS5-F7-B', 'name' => 'PS5 F7 B', 'type' => 'PS5', 'status' => Unit::STATUS_BOOKED]);
        $noShow = Rental::create([
            'rental_code' => 'TRX-F7-NOSHOW',
            'customer_id' => $this->customer->id,
            'unit_id' => $unit2->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 12:00:00',
            'planned_end_time' => '2026-12-09 13:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Majukan waktu ke 15:00 (+4 jam melewati planned_end_time keduanya)
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 15, 0, 0, 'Asia/Jakarta'));

        // Hit endpoint dashboard & katalog
        $this->actingAs($this->kasir)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->pelanggan)->get('/pelanggan/booking/baru')->assertStatus(200);

        // Status transaksi & unit TIDAK berubah otomatis
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $inProg->fresh()->status);
        $this->assertEquals(Unit::STATUS_IN_USE, $this->unit->fresh()->status);

        // Booking no-show TIDAK pernah kedaluwarsa otomatis
        $this->assertEquals(Rental::STATUS_BOOKED, $noShow->fresh()->status);
        $this->assertEquals(Unit::STATUS_BOOKED, $unit2->fresh()->status);

        // K2 DIPERBAIKI: sesi in_progress yang overdue TETAP memblokir slot hingga selesai!
        $schedule = app(RentalScheduleService::class);
        $this->assertTrue(
            $schedule->hasCollision($this->unit->id, '2026-12-09 15:00:00', '2026-12-09 16:00:00'),
            'K2 DIPERBAIKI: sesi in_progress yang overdue tetap memblokir slot'
        );
    }
}
