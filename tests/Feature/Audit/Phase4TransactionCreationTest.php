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

class Phase4TransactionCreationTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected User $pelanggan;

    protected Customer $customer;

    protected Unit $ps5;

    protected Unit $ps4;

    protected RentalPackage $pkgPs5;

    protected RentalPackage $pkgPs4;

    protected RentalPackage $pkgInactive;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->ps5 = Unit::create(['code' => 'PS5-F4', 'name' => 'PS5 F4', 'type' => Unit::TYPE_PS5, 'status' => Unit::STATUS_AVAILABLE]);
        $this->ps4 = Unit::create(['code' => 'PS4-F4', 'name' => 'PS4 F4', 'type' => Unit::TYPE_PS4, 'status' => Unit::STATUS_AVAILABLE]);

        $this->pkgPs5 = RentalPackage::create([
            'name' => 'PS5 2 Jam', 'console_type' => 'PS5', 'duration_hours' => 2,
            'price' => 30000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);
        $this->pkgPs4 = RentalPackage::create([
            'name' => 'PS4 1 Jam', 'console_type' => 'PS4', 'duration_hours' => 1,
            'price' => 10000, 'hourly_overdue_penalty' => 15000, 'is_active' => true,
        ]);
        $this->pkgInactive = RentalPackage::create([
            'name' => 'PS5 Nonaktif', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 12000, 'hourly_overdue_penalty' => 15000, 'is_active' => false,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_walk_in_start_immediately_true_sets_in_progress_and_unit_in_use(): void
    {
        $res = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_immediately' => '1',
            'discount' => 5000,
        ]);

        $res->assertRedirect();
        $rental = Rental::latest('id')->firstOrFail();
        $this->assertEquals(Rental::STATUS_IN_PROGRESS, $rental->status);
        $this->assertEquals('2026-12-09 14:00:00', $rental->start_time->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-12-09 16:00:00', $rental->planned_end_time->format('Y-m-d H:i:s'));
        $this->assertEquals(25000.0, (float) $rental->total_amount);
        $this->assertEquals(Unit::STATUS_IN_USE, $this->ps5->fresh()->status);
    }

    public function test_walk_in_start_immediately_false_sets_booked_and_unit_booked(): void
    {
        $res = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_immediately' => '0',
            'start_time' => '2026-12-09 18:00:00',
            'discount' => 0,
        ]);

        $res->assertRedirect();
        $rental = Rental::latest('id')->firstOrFail();
        $this->assertEquals(Rental::STATUS_BOOKED, $rental->status);
        $this->assertEquals('2026-12-09 18:00:00', $rental->start_time->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-12-09 20:00:00', $rental->planned_end_time->format('Y-m-d H:i:s'));
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->ps5->fresh()->status);
    }

    public function test_walk_in_rejects_incompatible_package_empty_customer_and_conflict(): void
    {
        // Incompatible package (PS4 pkg on PS5 unit)
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs4->id,
            'start_immediately' => '1',
        ])->assertSessionHasErrors('package_id');

        // Empty customer
        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => '',
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_immediately' => '1',
        ])->assertSessionHasErrors('customer_id');

        // Conflict with existing in_progress rental
        Rental::create([
            'rental_code' => 'TRX-EXIST-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $this->ps5->update(['status' => Unit::STATUS_IN_USE]);

        $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_immediately' => '1',
        ])->assertSessionHasErrors('unit_id');
    }

    public function test_walk_in_discount_exceeding_total_is_clamped_to_zero(): void
    {
        $res = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_immediately' => '1',
            'discount' => 999999,
        ]);

        // Catat apakah ditolak atau diterima dengan clamping max(0, ...)
        $rental = Rental::latest('id')->first();
        $this->assertNotNull($rental);
        $this->assertEquals(0.0, (float) $rental->total_amount, 'Total tagihan tidak boleh negatif saat diskon > harga paket');
    }

    public function test_inactive_package_can_still_be_submitted_finding(): void
    {
        $res = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgInactive->id,
            'start_immediately' => '1',
        ]);

        // F4-01 DIPERBAIKI: Paket nonaktif ditolak dengan error validasi
        $res->assertSessionHasErrors('package_id');
        $this->assertFalse(Rental::where('package_id', $this->pkgInactive->id)->exists());
    }

    public function test_customer_booking_valid_incompatible_past_and_operating_hours(): void
    {
        // 1. Valid booking
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_time' => '2026-12-09 16:00:00',
        ])->assertRedirect();

        $booking = Rental::latest('id')->firstOrFail();
        $this->assertEquals(Rental::STATUS_BOOKED, $booking->status);
        $this->assertEquals(Rental::PAYMENT_UNPAID, $booking->payment_status);
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->ps5->fresh()->status);

        // 2. Incompatible package
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs4->id,
            'start_time' => '2026-12-09 19:00:00',
        ])->assertSessionHasErrors('package_id');

        // 3. Past start_time
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->ps4->id,
            'package_id' => $this->pkgPs4->id,
            'start_time' => '2026-12-09 13:00:00',
        ])->assertSessionHasErrors('start_time');

        // 4. Booking at 03:00 AM / crossing midnight -> B3 DIPERBAIKI: ditolak jam operasional
        $resNight = $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->ps4->id,
            'package_id' => $this->pkgPs4->id,
            'start_time' => '2026-12-10 03:00:00',
        ]);
        $resNight->assertSessionHasErrors('start_time');
        $this->assertFalse(
            Rental::where('unit_id', $this->ps4->id)->where('start_time', '2026-12-10 03:00:00')->exists()
        );

        // 5. Booking unit yang sedang dipakai orang lain di jam yang sama
        $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->ps5->id,
            'package_id' => $this->pkgPs5->id,
            'start_time' => '2026-12-09 16:30:00',
        ])->assertSessionHasErrors('start_time');
    }
}
