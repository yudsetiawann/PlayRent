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

class Fix2ScheduleCollisionTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg2h;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;
        $this->unit = Unit::create(['code' => 'PS5-FIX2', 'name' => 'PS5 Fix2', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_k1_late_start_preserves_planned_end_time_and_does_not_collide_with_next_booking(): void
    {
        // Booking 1: 14:00 - 16:00
        $b1 = Rental::create([
            'rental_code' => 'TRX-F2-B1',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Booking 2: 16:00 - 18:00
        Rental::create([
            'rental_code' => 'TRX-F2-B2',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 16:00:00',
            'planned_end_time' => '2026-12-09 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Mulai telat pukul 14:40 -> K1: planned_end_time TETAP 16:00, started_at = 14:40
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 40, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$b1->id}/start")->assertSessionHas('success');

        $b1->refresh();
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $b1->status);
        $this->assertEquals('2026-12-09 14:00:00', $b1->start_time->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-12-09 16:00:00', $b1->planned_end_time->format('Y-m-d H:i:s'));
        $this->assertNotNull($b1->started_at);
        $this->assertEquals('2026-12-09 14:40:00', $b1->started_at->format('Y-m-d H:i:s'));
    }

    public function test_k2_overdue_in_progress_session_blocks_new_walk_in_at_16_30(): void
    {
        Rental::create([
            'rental_code' => 'TRX-F2-OVD',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unit->update(['status' => Unit::STATUS_IN_USE]);

        Carbon::setTestNow(Carbon::create(2026, 12, 9, 16, 30, 0, 'Asia/Jakarta'));

        // Walk-in baru pukul 16:30 HARUS ditolak karena sesi 14:00-16:00 masih in_progress
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'start_immediately' => '1',
        ])->assertSessionHasErrors('unit_id');

        $this->assertEquals(1, Rental::where('unit_id', $this->unit->id)->where('status', Rental::STATUS_IN_PROGRESS)->count());
    }

    public function test_h3_early_start_rejected_when_previous_session_still_in_progress(): void
    {
        Rental::create([
            'rental_code' => 'TRX-F2-PREV',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 13:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unit->update(['status' => Unit::STATUS_IN_USE]);

        $bookingB = Rental::create([
            'rental_code' => 'TRX-F2-NEXT',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 15:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$bookingB->id}/start")
            ->assertSessionHas('error');

        $this->assertEquals(Rental::STATUS_BOOKED, $bookingB->fresh()->status);
    }

    public function test_boundary_touching_and_extend_collision_still_work(): void
    {
        $schedule = app(RentalScheduleService::class);
        $s1 = Rental::create([
            'rental_code' => 'TRX-F2-BND',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Berimpit tepat 16:00-18:00 tetap boleh
        $this->assertFalse($schedule->hasCollision($this->unit->id, '2026-12-09 16:00:00', '2026-12-09 18:00:00'));

        // Booking 16:00-18:00 lalu extend s1 -> ditolak
        Rental::create([
            'rental_code' => 'TRX-F2-BND2',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 16:00:00',
            'planned_end_time' => '2026-12-09 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$s1->id}/extend", ['additional_hours' => 1])
            ->assertSessionHas('error');
    }
}
