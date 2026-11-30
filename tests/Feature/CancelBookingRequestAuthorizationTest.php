<?php

namespace Tests\Feature;

use App\Http\Requests\Customer\CancelBookingRequest;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Tests\TestCase;

class CancelBookingRequestAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan Form Request CancelBookingRequest secara tegas menolak otorisasi (return false)
     * jika pengguna yang login bukan pemilik dari booking rental tersebut.
     */
    public function test_cancel_booking_request_authorize_denies_non_owner(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();

        $customer = Customer::create([
            'user_id' => $owner->id,
            'code' => 'CUST-OWNER',
            'name' => 'Owner Customer',
            'phone' => '081234567891',
        ]);

        $unit = Unit::create([
            'code' => 'PS5-TEST-AUTH',
            'name' => 'PS5 Auth Test',
            'type' => 'PS5',
            'status' => Unit::STATUS_BOOKED,
        ]);

        $package = RentalPackage::create([
            'name' => 'Paket 1 Jam',
            'unit_type' => 'PS5',
            'duration_hours' => 1,
            'price' => 15000,
        ]);

        $rental = Rental::create([
            'rental_code' => 'RNT-OWNER-01',
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHour(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $request = new CancelBookingRequest();
        $request->setUserResolver(fn () => $attacker);

        $route = new Route('POST', 'pelanggan/booking/{rental}/batal', []);
        $route->bind($request);
        $route->setParameter('rental', $rental);
        $request->setRouteResolver(fn () => $route);

        $this->assertFalse(
            $request->authorize(),
            'CancelBookingRequest::authorize() harus mengembalikan false jika pengguna bukan pemilik pesanan rental'
        );
    }
}
