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

class Phase5ScheduleCollisionTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unitA;

    protected Unit $unitB;

    protected RentalPackage $pkg2h;

    protected RentalScheduleService $schedule;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;
        $this->schedule = app(RentalScheduleService::class);

        $this->unitA = Unit::create(['code' => 'PS5-S1', 'name' => 'PS5 S1', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->unitB = Unit::create(['code' => 'PS5-S2', 'name' => 'PS5 S2', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);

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

    public function test_schedule_collision_boundary_matrix(): void
    {
        // Existing rental: 10:00 - 12:00 on unitA
        $existing = Rental::create([
            'rental_code' => 'TRX-COL-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 10:00:00',
            'planned_end_time' => '2026-12-09 12:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // 1. Berimpit tepat di akhir (12:00 - 14:00) -> BOLEH (false)
        $this->assertFalse($this->schedule->hasCollision($this->unitA->id, '2026-12-09 12:00:00', '2026-12-09 14:00:00'));

        // 2. Berimpit tepat di awal (08:00 - 10:00) -> BOLEH (false)
        $this->assertFalse($this->schedule->hasCollision($this->unitA->id, '2026-12-09 08:00:00', '2026-12-09 10:00:00'));

        // 3. Beririsan 1 menit di awal (09:00 - 10:01) -> DITOLAK (true)
        $this->assertTrue($this->schedule->hasCollision($this->unitA->id, '2026-12-09 09:00:00', '2026-12-09 10:01:00'));

        // 4. Beririsan 1 menit di akhir (11:59 - 13:00) -> DITOLAK (true)
        $this->assertTrue($this->schedule->hasCollision($this->unitA->id, '2026-12-09 11:59:00', '2026-12-09 13:00:00'));

        // 5. Mengurung (09:00 - 13:00) -> DITOLAK (true)
        $this->assertTrue($this->schedule->hasCollision($this->unitA->id, '2026-12-09 09:00:00', '2026-12-09 13:00:00'));

        // 6. Dikurung (10:30 - 11:30) -> DITOLAK (true)
        $this->assertTrue($this->schedule->hasCollision($this->unitA->id, '2026-12-09 10:30:00', '2026-12-09 11:30:00'));

        // 7. Unit berbeda (unitB, 10:00 - 12:00) -> BOLEH (false)
        $this->assertFalse($this->schedule->hasCollision($this->unitB->id, '2026-12-09 10:00:00', '2026-12-09 12:00:00'));

        // 8. Exclude rental sendiri -> BOLEH (false)
        $this->assertFalse($this->schedule->hasCollision($this->unitA->id, '2026-12-09 10:00:00', '2026-12-09 12:00:00', $existing->id));

        // 9. Completed dan Cancelled tidak memblokir
        $existing->update(['status' => Rental::STATUS_COMPLETED]);
        $this->assertFalse($this->schedule->hasCollision($this->unitA->id, '2026-12-09 10:00:00', '2026-12-09 12:00:00'));

        $existing->update(['status' => Rental::STATUS_CANCELLED]);
        $this->assertFalse($this->schedule->hasCollision($this->unitA->id, '2026-12-09 10:00:00', '2026-12-09 12:00:00'));
    }

    public function test_extend_uses_exclude_id_and_rejects_conflict_with_next_booking(): void
    {
        $active = Rental::create([
            'rental_code' => 'TRX-EXT-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 10:00:00',
            'planned_end_time' => '2026-12-09 12:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Next booking at 13:00 - 15:00 (1 hour gap)
        Rental::create([
            'rental_code' => 'TRX-EXT-02',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 13:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Extend 1 hour (12:00 -> 13:00) -> ALLOWED
        $this->actingAs($this->kasir)->post("/rentals/{$active->id}/extend", ['additional_hours' => 1])
            ->assertSessionHas('success');
        $this->assertEquals('2026-12-09 13:00:00', $active->fresh()->planned_end_time->format('Y-m-d H:i:s'));

        // Extend 1 more hour (13:00 -> 14:00, collides with 13:00-15:00) -> REJECTED
        $this->actingAs($this->kasir)->post("/rentals/{$active->id}/extend", ['additional_hours' => 1])
            ->assertSessionHas('error');
        $this->assertEquals('2026-12-09 13:00:00', $active->fresh()->planned_end_time->format('Y-m-d H:i:s'));
    }

    public function test_hypothesis_h1_start_overwrites_time_without_rechecking_collision(): void
    {
        // Booking 1: 14:00 - 16:00
        $booking1 = Rental::create([
            'rental_code' => 'TRX-H1-A',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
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
        $booking2 = Rental::create([
            'rental_code' => 'TRX-H1-B',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 16:00:00',
            'planned_end_time' => '2026-12-09 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Kasir starts booking1 late at 14:40 -> K1: start_time & planned_end_time tetap (14:00-16:00), started_at = 14:40
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 40, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$booking1->id}/start")
            ->assertSessionHas('success');

        $booking1->refresh();
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $booking1->status);
        $this->assertEquals('2026-12-09 16:00:00', $booking1->planned_end_time->format('Y-m-d H:i:s'));
        $this->assertFalse(
            $this->schedule->hasCollision($this->unitA->id, $booking2->start_time, $booking2->planned_end_time, $booking2->id),
            'H1 DIPERBAIKI: planned_end_time tetap 16:00 sehingga tidak menabrak booking2'
        );
    }

    public function test_hypothesis_h2_overdue_in_progress_session_allows_new_booking_on_same_unit(): void
    {
        // Session in_progress 14:00 - 16:00
        Rental::create([
            'rental_code' => 'TRX-H2-A',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unitA->update(['status' => Unit::STATUS_IN_USE]);

        // Now is 16:30 (session is overdue & still in_progress, unit is still in_use!)
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 16, 30, 0, 'Asia/Jakarta'));

        $res = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'start_immediately' => '1',
        ]);

        // H2 DIPERBAIKI: walk-in baru ditolak selama sesi overdue masih in_progress
        $res->assertSessionHasErrors('unit_id');
        $this->assertEquals(1, Rental::where('unit_id', $this->unitA->id)->where('status', Rental::STATUS_IN_PROGRESS)->count());
    }

    public function test_hypothesis_h3_early_start_while_previous_session_still_in_progress(): void
    {
        // Session A: in_progress 13:00 - 15:00
        Rental::create([
            'rental_code' => 'TRX-H3-A',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 13:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unitA->update(['status' => Unit::STATUS_IN_USE]);

        // Booking B: booked 15:00 - 17:00
        $bookingB = Rental::create([
            'rental_code' => 'TRX-H3-B',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unitA->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 15:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Kasir clicks start on bookingB at 14:30 while Session A is STILL in_progress -> H3 DIPERBAIKI: ditolak
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$bookingB->id}/start")
            ->assertSessionHas('error');

        $this->assertEquals(1, Rental::where('unit_id', $this->unitA->id)->where('status', Rental::STATUS_IN_PROGRESS)->count());
    }
}
