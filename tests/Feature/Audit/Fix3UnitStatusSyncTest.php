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

class Fix3UnitStatusSyncTest extends TestCase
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
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-FIX3', 'name' => 'PS5 Fix3', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $this->pkg = RentalPackage::create([
            'name' => 'PS5 3 Jam', 'console_type' => 'PS5', 'duration_hours' => 3,
            'price' => 45000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_finish_with_far_future_booking_sets_unit_available_and_near_booking_sets_booked(): void
    {
        // Booking jauh di jam 20:00 (saat ini jam 14:00 -> > 30 menit ke depan)
        $farBooking = Rental::create([
            'rental_code' => 'TRX-F3-FAR',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 20:00:00',
            'planned_end_time' => '2026-12-09 23:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Walk-in 14:00-17:00
        $walkIn = Rental::create([
            'rental_code' => 'TRX-F3-WI',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'started_at' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->unit->update(['status' => Unit::STATUS_IN_USE]);

        // Selesai jam 17:00 (booking berikutnya masih 3 jam lagi di jam 20:00) -> unit HARUS available!
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 17, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$walkIn->id}/finish")->assertSessionHas('success');
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);

        // Sekarang buat booking dekat jam 17:10 (dalam 30 menit ke depan) -> unit HARUS booked!
        $farBooking->update(['status' => Rental::STATUS_CANCELLED]);
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_time' => '2026-12-09 17:10:00',
        ])->assertRedirect();

        $this->assertEquals(Unit::STATUS_BOOKED, $this->unit->fresh()->status);

        // Batalkan booking dekat tersebut -> unit kembali available!
        $nearBooking = Rental::latest('id')->firstOrFail();
        $this->actingAs($this->pelanggan)->post("/pelanggan/riwayat-sewa/{$nearBooking->id}/batal", [
            'cancellation_reason' => 'Batal main',
        ])->assertRedirect();

        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);
    }

    public function test_maintenance_status_is_never_overwritten_by_cancel_or_finish(): void
    {
        $booking = Rental::create([
            'rental_code' => 'TRX-F3-MNT',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 14:15:00',
            'planned_end_time' => '2026-12-09 17:15:00',
            'package_price' => 45000,
            'total_amount' => 45000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->unit->update(['status' => Unit::STATUS_MAINTENANCE]);

        $this->actingAs($this->kasir)->post("/rentals/{$booking->id}/cancel", [
            'cancellation_reason' => 'Unit rusak sebelum main',
        ])->assertSessionHas('success');

        $this->assertEquals(Unit::STATUS_MAINTENANCE, $this->unit->fresh()->status);
    }
}
