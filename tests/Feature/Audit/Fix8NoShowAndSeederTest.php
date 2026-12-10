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

class Fix8NoShowAndSeederTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;

        $this->unit = Unit::create(['code' => 'PS5-FIX8', 'name' => 'PS5 Fix8', 'type' => 'PS5', 'status' => Unit::STATUS_BOOKED]);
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

    public function test_no_show_booking_is_cancelled_after_30_minutes_and_unit_synced(): void
    {
        $booking = Rental::create([
            'rental_code' => 'TRX-NOSHOW-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // At 14:29 -> not cancelled yet
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 29, 0, 'Asia/Jakarta'));
        $this->artisan('rentals:cancel-no-shows')->assertExitCode(0);
        $this->assertEquals(Rental::STATUS_BOOKED, $booking->fresh()->status);

        // At 14:31 -> cancelled automatically & unit becomes available
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 31, 0, 'Asia/Jakarta'));
        $this->artisan('rentals:cancel-no-shows')->assertExitCode(0);
        $booking->refresh();
        $this->assertEquals(Rental::STATUS_CANCELLED, $booking->status);
        $this->assertStringContainsString('no-show', strtolower((string) $booking->cancellation_reason));
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->unit->fresh()->status);
    }

    public function test_cashier_dashboard_shows_estimated_running_penalty_for_overdue_session(): void
    {
        Rental::create([
            'rental_code' => 'TRX-EST-PEN',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 12:00:00',
            'started_at' => '2026-12-09 12:00:00',
            'planned_end_time' => '2026-12-09 13:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 9, 13, 25, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Est. Denda: Rp 20.000');
    }
}
