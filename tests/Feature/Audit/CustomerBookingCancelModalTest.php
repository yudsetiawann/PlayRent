<?php

namespace Tests\Feature\Audit;

use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerBookingCancelModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_booking_show_page_has_working_cancel_modal_markup_and_alpine_binding(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 10, 0, 0, 'Asia/Jakarta'));
        $this->seed(RoleSeeder::class);

        $pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $unit = Unit::create(['code' => 'PS5-MOD', 'name' => 'PS5 Modal', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
        $pkg = RentalPackage::create([
            'name' => 'PS5 1 Jam', 'console_type' => 'PS5', 'duration_hours' => 1,
            'price' => 15000, 'hourly_overdue_penalty' => 20000, 'is_active' => true,
        ]);

        $rental = Rental::create([
            'rental_code' => 'TRX-MOD-01',
            'customer_id' => $pelanggan->customer->id,
            'unit_id' => $unit->id,
            'package_id' => $pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 14:00:00',
            'planned_end_time' => '2026-12-10 15:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($pelanggan)->get(route('customer.bookings.show', $rental));

        $response->assertStatus(200);
        $response->assertSee(route('customer.bookings.cancel', $rental), false);
        $response->assertSee('name="cancellation_reason"', false);
        $response->assertSee("x-data=\"\" x-on:click.prevent=\"\$dispatch('open-modal', 'modal-cancel-booking')\"", false);
        $response->assertSee("x-on:open-modal.window=\"\$event.detail == 'modal-cancel-booking' ? show = true : null\"", false);

        Carbon::setTestNow();
    }
}
