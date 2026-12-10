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

class Fix1PaymentStatusSyncTest extends TestCase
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
        $this->unit = Unit::create(['code' => 'PS5-FIX1', 'name' => 'PS5 Fix1', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_paid_upfront_then_extended_becomes_partially_paid_and_remaining_can_be_paid(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-FIX1-EXT',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // 1. Bayar lunas awal 15.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 20000,
        ])->assertRedirect();

        $this->assertEquals(Rental::PAYMENT_PAID, $rental->fresh()->payment_status);

        // 2. Extend +1 jam (+15.000) -> status harus turun jadi partially_paid
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/extend", [
            'additional_hours' => 1,
        ])->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals(30000.0, (float) $rental->total_amount);
        $this->assertEquals(15000.0, $rental->remaining_balance);
        $this->assertEquals(Rental::PAYMENT_PARTIALLY_PAID, $rental->payment_status);

        // 3. Halaman bayar bisa dibuka dan sisa 15.000 bisa dibayar
        $this->actingAs($this->kasir)->get("/rentals/{$rental->id}/pay")->assertStatus(200);
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'qris',
            'amount' => 15000,
            'reference_number' => 'QRIS-EXT-001',
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->payment_status);
        $this->assertEquals(0.0, $rental->remaining_balance);
    }

    public function test_paid_upfront_then_finished_late_with_penalty_becomes_partially_paid_and_can_be_paid(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-FIX1-PEN',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Bayar lunas awal 15.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 15000,
        ])->assertRedirect();

        // Finish telat 20 menit -> denda 20.000 -> total 35.000
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 15, 20, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish")->assertSessionHas('warning');

        $rental->refresh();
        $this->assertEquals(35000.0, (float) $rental->total_amount);
        $this->assertEquals(20000.0, $rental->remaining_balance);
        $this->assertEquals(Rental::PAYMENT_PARTIALLY_PAID, $rental->payment_status);

        // Bayar denda 20.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 20000,
            'cash_tendered' => 50000,
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->payment_status);
        $this->assertEquals(0.0, $rental->remaining_balance);

        $latestPayment = $rental->payments()->latest('id')->firstOrFail();
        $this->assertEquals(30000.0, (float) $latestPayment->cash_change);

        // Struk PDF berhasil digenerate
        $pdfRes = $this->actingAs($this->kasir)->get("/payments/{$latestPayment->id}/receipt");
        $pdfRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());
    }
}
