<?php

namespace Tests\Feature\Audit;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskA3ValidationAndCodeGenTest extends TestCase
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
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-A3', 'name' => 'PS5 A3', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_schedule_collision_returns_validation_error_not_500(): void
    {
        Rental::create([
            'rental_code' => 'TRX-A3-EXIST',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-10 16:00:00',
            'planned_end_time' => '2026-12-10 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Walk-in bentrok -> redirect dengan errors (bukan 500)
        $resWalkIn = $this->actingAs($this->kasir)->post('/rentals', [
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_immediately' => '0',
            'start_time' => '2026-12-10 16:30:00',
        ]);
        $this->assertNotEquals(500, $resWalkIn->getStatusCode());
        $resWalkIn->assertSessionHasErrors('unit_id');

        // Customer booking bentrok -> redirect dengan errors (bukan 500)
        $resCust = $this->actingAs($this->pelanggan)->post('/pelanggan/booking', [
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'start_time' => '2026-12-10 16:30:00',
        ]);
        $this->assertNotEquals(500, $resCust->getStatusCode());
        $resCust->assertSessionHasErrors('start_time');
    }

    public function test_generate_code_produces_200_unique_codes_sequentially(): void
    {
        $rentalCodes = [];
        $paymentCodes = [];
        $customerCodes = [];

        $baseRental = Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
        $rentalCodes[] = $baseRental->rental_code;

        for ($i = 1; $i < 200; $i++) {
            $rCode = Rental::generateCode();
            $this->assertNotContains($rCode, $rentalCodes);
            $rentalCodes[] = $rCode;
            Rental::create([
                'rental_code' => $rCode,
                'customer_id' => $this->customer->id,
                'unit_id' => $this->unit->id,
                'package_id' => $this->pkg->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => now()->addDays($i),
                'planned_end_time' => now()->addDays($i)->addHours(2),
                'package_price' => 30000,
                'total_amount' => 30000,
                'status' => Rental::STATUS_COMPLETED,
                'payment_status' => Rental::PAYMENT_PAID,
            ]);

            $pCode = Payment::generateCode();
            $this->assertNotContains($pCode, $paymentCodes);
            $paymentCodes[] = $pCode;
            Payment::create([
                'payment_code' => $pCode,
                'rental_id' => $baseRental->id,
                'cashier_id' => $this->kasir->id,
                'amount' => 100,
                'payment_method' => Payment::METHOD_CASH,
                'payment_date' => now(),
            ]);

            $cCode = Customer::generateCode();
            $this->assertNotContains($cCode, $customerCodes);
            $customerCodes[] = $cCode;
            Customer::create([
                'code' => $cCode,
                'name' => "Cust {$i}",
                'phone' => '0812000'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'identity_type' => 'ktp',
            ]);
        }

        $this->assertCount(200, array_unique($rentalCodes));
        $this->assertCount(199, array_unique($paymentCodes));
        $this->assertCount(199, array_unique($customerCodes));
    }
}
