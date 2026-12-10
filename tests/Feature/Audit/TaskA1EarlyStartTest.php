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

class TaskA1EarlyStartTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg2h;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;
        $this->unit = Unit::create(['code' => 'PS5-A1', 'name' => 'PS5 A1', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_early_start_is_rejected_when_overlapping_previous_unstarted_booking_and_allowed_when_clear(): void
    {
        // Booking A: 13:00 - 15:00 (booked, belum dimulai)
        $bookingA = Rental::create([
            'rental_code' => 'TRX-A1-A',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 13:00:00',
            'planned_end_time' => '2026-12-10 15:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Booking B: 15:00 - 17:00
        $bookingB = Rental::create([
            'rental_code' => 'TRX-A1-B',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 15:00:00',
            'planned_end_time' => '2026-12-10 17:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // 1. Start Booking B lebih awal pukul 14:30 -> DITOLAK karena 14:30-15:00 bertumpuk dengan Booking A
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$bookingB->id}/start")
            ->assertSessionHas('error');
        $this->assertEquals(Rental::STATUS_BOOKED, $bookingB->fresh()->status);

        // 2. Start tepat waktu pukul 15:00 (berimpit tepat dengan Booking A 13:00-15:00) -> LOLOS
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 15, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$bookingB->id}/start")
            ->assertSessionHas('success');
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $bookingB->fresh()->status);

        // 3. Start lebih awal saat unit benar-benar kosong -> LOLOS
        $unit2 = Unit::create(['code' => 'PS5-A1-2', 'name' => 'PS5 A1 2', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $bookingC = Rental::create([
            'rental_code' => 'TRX-A1-C',
            'customer_id' => $this->customer->id,
            'unit_id' => $unit2->id,
            'package_id' => $this->pkg2h->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 16:00:00',
            'planned_end_time' => '2026-12-10 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 10, 15, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$bookingC->id}/start")
            ->assertSessionHas('success');
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $bookingC->fresh()->status);
    }
}
