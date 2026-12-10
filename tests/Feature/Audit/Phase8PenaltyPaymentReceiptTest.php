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

class Phase8PenaltyPaymentReceiptTest extends TestCase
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

        $this->unit = Unit::create(['code' => 'PS5-F8', 'name' => 'PS5 F8', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_penalty_table_all_boundaries(): void
    {
        // [minutesLate, secondsLate, expectedOverdueMinutes, expectedPenalty]
        $cases = [
            [0, 0, 0, 0.0],
            [9, 59, 0, 0.0],
            [10, 0, 0, 0.0],
            [10, 1, 11, 20000.0],   // F8-02 DIPERBAIKI: 10m01s dibulatkan ke atas menjadi 11 menit, ceil(11/60) = 1 jam -> Rp 20.000
            [11, 0, 11, 20000.0],   // cliff effect: 10:00 = 0, 11:00 = 20000
            [59, 0, 59, 20000.0],
            [60, 0, 60, 20000.0],
            [61, 0, 61, 40000.0],
            [119, 0, 119, 40000.0],
            [120, 0, 120, 40000.0],
        ];

        foreach ($cases as $idx => [$min, $sec, $expMin, $expPenalty]) {
            Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));

            $rental = Rental::create([
                'rental_code' => "TRX-PEN-{$idx}",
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

            $finishAt = Carbon::create(2026, 12, 9, 15, 0, 0, 'Asia/Jakarta')->addMinutes($min)->addSeconds($sec);
            Carbon::setTestNow($finishAt);

            $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish");

            $rental->refresh();
            $this->assertEquals(
                $expMin,
                $rental->overdue_minutes,
                "Case {$min}m {$sec}s: overdue_minutes mismatch"
            );
            $this->assertEquals(
                $expPenalty,
                (float) $rental->penalty_fee,
                "Case {$min}m {$sec}s: penalty_fee mismatch"
            );
            $this->assertEquals(15000.0 + $expPenalty, (float) $rental->total_amount);
        }
    }

    public function test_penalty_after_extend_uses_new_planned_end_time(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-PEN-EXT',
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

        // Extend +1 jam -> planned_end becomes 16:00, total = 30000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/extend", ['additional_hours' => 1]);

        // Finish at 16:05 (within 10m tolerance of NEW planned_end 16:00) -> penalty 0
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 16, 5, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish");

        $rental->refresh();
        $this->assertEquals(0, $rental->overdue_minutes);
        $this->assertEquals(0.0, (float) $rental->penalty_fee);
        $this->assertEquals(30000.0, (float) $rental->total_amount);
    }

    public function test_cash_and_non_cash_payments_partial_full_and_validation(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-PAY-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Cash tendered less than amount -> rejected
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 10000,
        ])->assertSessionHasErrors('cash_tendered');

        // Cash tendered = 0 -> rejected
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 0,
        ])->assertSessionHasErrors('cash_tendered');

        // Cash tendered negative -> rejected
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => -5000,
        ])->assertSessionHasErrors('cash_tendered');

        // Partial payment 15000 with cash_tendered 20000 -> change 5000, status partially_paid
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 20000,
        ])->assertRedirect();

        $this->assertEquals(Rental::PAYMENT_PARTIALLY_PAID, $rental->fresh()->payment_status);
        $this->assertDatabaseHas('payments', [
            'rental_id' => $rental->id,
            'amount' => 15000,
            'cash_tendered' => 20000,
            'cash_change' => 5000,
        ]);

        // Overpayment (> remaining 15000) -> rejected
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 20000,
            'cash_tendered' => 20000,
        ])->assertSessionHasErrors('amount');

        // Non-cash (transfer) WITHOUT reference_number -> B2 DIPERBAIKI: ditolak; WITH reference_number -> diterima
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'transfer',
            'amount' => 15000,
            'reference_number' => '',
        ])->assertSessionHasErrors('reference_number');

        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'transfer',
            'amount' => 15000,
            'reference_number' => 'TRF-F8-001',
        ])->assertRedirect();

        $this->assertEquals(Rental::PAYMENT_PAID, $rental->fresh()->payment_status);

        // Paid rental rejects further payment
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 1000,
        ])->assertSessionHasErrors('amount');
    }

    public function test_key_scenario_paid_upfront_then_extended_or_fined_blocks_extra_payment(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-UPFRONT',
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

        // 1. Bayar lunas di awal
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 15000,
        ])->assertRedirect();
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->fresh()->payment_status);

        // 2. Perpanjang +1 jam -> total_amount naik jadi 30000, remaining_balance = 15000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/extend", ['additional_hours' => 1])
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals(30000.0, (float) $rental->total_amount);
        $this->assertEquals(15000.0, $rental->remaining_balance);

        // F8-01 DIPERBAIKI: payment_status turun menjadi 'partially_paid' dan sisa Rp 15.000 bisa dibayar
        $this->assertEquals(Rental::PAYMENT_PARTIALLY_PAID, $rental->payment_status);
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 15000,
        ])->assertRedirect();
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->fresh()->payment_status);
    }

    public function test_cancelled_rental_rejects_payment_and_paid_cancelled_has_no_refund_record(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-CANC-PAY',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 16:00:00',
            'planned_end_time' => '2026-12-09 17:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Pay first
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
            'cash_tendered' => 15000,
        ])->assertRedirect();

        // Cancel paid rental -> succeeds, payment remains 'paid' with no refund record
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/cancel", [
            'cancellation_reason' => 'Pelanggan batal mendadak',
        ])->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals(Rental::STATUS_CANCELLED, $rental->status);
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->payment_status);

        // Cancelled unpaid rental rejects new payment
        $cancelled = Rental::create([
            'rental_code' => 'TRX-CANC-UNP',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 18:00:00',
            'planned_end_time' => '2026-12-09 19:00:00',
            'package_price' => 15000,
            'total_amount' => 15000,
            'status' => Rental::STATUS_CANCELLED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$cancelled->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 15000,
        ])->assertSessionHasErrors('amount');
    }

    public function test_pdf_receipt_generation_and_content(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-PDF-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 15:00:00',
            'package_price' => 15000,
            'penalty_fee' => 20000,
            'overdue_minutes' => 15,
            'discount' => 5000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $payment = Payment::create([
            'payment_code' => 'PAY-PDF-01',
            'rental_id' => $rental->id,
            'cashier_id' => $this->kasir->id,
            'amount' => 20000, // partially paid
            'cash_tendered' => 50000,
            'cash_change' => 30000,
            'payment_method' => Payment::METHOD_CASH,
            'payment_date' => now(),
        ]);
        $rental->update(['payment_status' => Rental::PAYMENT_PARTIALLY_PAID]);

        $res = $this->actingAs($this->pelanggan)->get("/payments/{$payment->id}/receipt");
        $res->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $res->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $res->getContent());
    }
}
