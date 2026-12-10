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

class Fix7PenaltyPrecisionAndUiTest extends TestCase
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

        $this->unit = Unit::create(['code' => 'PS5-FIX7', 'name' => 'PS5 Fix7', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_penalty_minutes_are_never_truncated_at_10m01s_and_boundaries_match(): void
    {
        $cases = [
            [9, 59, 0, 0.0],
            [10, 0, 0, 0.0],
            [10, 1, 11, 20000.0],
            [11, 0, 11, 20000.0],
            [59, 0, 59, 20000.0],
            [60, 0, 60, 20000.0],
            [61, 0, 61, 40000.0],
            [120, 0, 120, 40000.0],
        ];

        foreach ($cases as $idx => [$min, $sec, $expMin, $expPenalty]) {
            Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 0, 'Asia/Jakarta'));
            $rental = Rental::create([
                'rental_code' => "TRX-F7-{$idx}",
                'customer_id' => $this->customer->id,
                'unit_id' => $this->unit->id,
                'package_id' => $this->pkg->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => '2026-12-09 14:00:00',
                'started_at' => '2026-12-09 14:00:00',
                'planned_end_time' => '2026-12-09 15:00:00',
                'package_price' => 15000,
                'total_amount' => 15000,
                'status' => Rental::STATUS_IN_PROGRESS,
                'payment_status' => Rental::PAYMENT_UNPAID,
            ]);

            Carbon::setTestNow(Carbon::create(2026, 12, 9, 15, 0, 0, 'Asia/Jakarta')->addMinutes($min)->addSeconds($sec));
            $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish");

            $rental->refresh();
            $this->assertEquals($expMin, $rental->overdue_minutes, "Case {$min}m{$sec}s overdue_minutes");
            $this->assertEquals($expPenalty, (float) $rental->penalty_fee, "Case {$min}m{$sec}s penalty_fee");
        }
    }

    public function test_penalty_rule_info_is_displayed_on_booking_form_cashier_dashboard_and_receipt(): void
    {
        // 1. Booking form
        $this->actingAs($this->pelanggan)->get('/pelanggan/booking/baru')
            ->assertStatus(200)
            ->assertSee('toleransi 10 menit', false);

        // 2. Cashier dashboard when overdue
        $rental = Rental::create([
            'rental_code' => 'TRX-F7-UI',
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
            ->assertSee('Melewati Waktu!')
            ->assertSee('Toleransi 10 mnt');

        // 3. Receipt view HTML check
        $rental->update(['overdue_minutes' => 25, 'penalty_fee' => 20000, 'total_amount' => 35000]);
        $payment = Payment::create([
            'payment_code' => 'PAY-F7-UI',
            'rental_id' => $rental->id,
            'cashier_id' => $this->kasir->id,
            'amount' => 35000,
            'payment_method' => Payment::METHOD_CASH,
            'payment_date' => now(),
        ]);

        $html = view('receipts.pdf_receipt', compact('payment'))->render();
        $this->assertStringContainsString('toleransi 10 mnt', strtolower($html));
    }
}
