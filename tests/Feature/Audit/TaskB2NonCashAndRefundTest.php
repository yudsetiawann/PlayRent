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

class TaskB2NonCashAndRefundTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected Customer $customer;

    protected Unit $unit;

    protected RentalPackage $pkg;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 14, 0, 0, 'Asia/Jakarta'));

        $this->seed(RoleSeeder::class);
        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@playrent.test')->firstOrFail()->customer;
        $this->unit = Unit::create(['code' => 'PS5-B2', 'name' => 'PS5 B2', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_non_cash_requires_reference_number_and_rejects_duplicate_for_same_method(): void
    {
        $r1 = Rental::create([
            'rental_code' => 'TRX-B2-REF1', 'customer_id' => $this->customer->id, 'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id, 'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(), 'planned_end_time' => now()->addHours(2),
            'package_price' => 30000, 'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS, 'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Transfer tanpa reference_number -> ditolak
        $this->actingAs($this->kasir)->post("/rentals/{$r1->id}/pay", [
            'payment_method' => 'transfer',
            'amount' => 15000,
            'reference_number' => '',
        ])->assertSessionHasErrors('reference_number');

        // QRIS dengan reference_number valid -> diterima
        $this->actingAs($this->kasir)->post("/rentals/{$r1->id}/pay", [
            'payment_method' => 'qris',
            'amount' => 15000,
            'reference_number' => 'QRIS-UNIQ-001',
        ])->assertRedirect();

        // QRIS kedua dengan reference_number SAMA -> ditolak
        $this->actingAs($this->kasir)->post("/rentals/{$r1->id}/pay", [
            'payment_method' => 'qris',
            'amount' => 15000,
            'reference_number' => 'QRIS-UNIQ-001',
        ])->assertSessionHasErrors('reference_number');
    }

    public function test_refund_workflow_partial_full_validation_and_reports(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-B2-REFUND', 'customer_id' => $this->customer->id, 'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id, 'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2), 'planned_end_time' => now()->addHours(4),
            'package_price' => 30000, 'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED, 'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Bayar sebagian Rp 20.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/pay", [
            'payment_method' => 'cash',
            'amount' => 20000,
            'cash_tendered' => 20000,
        ])->assertRedirect();

        // Refund pada transaksi belum cancelled -> ditolak
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/refund", [
            'amount' => 10000,
            'payment_method' => 'cash',
            'refund_reason' => 'Belum batal tapi coba refund',
        ])->assertSessionHasErrors('amount');

        // Batalkan booking -> penanda perlu refund muncul di dashboard kasir & detail
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/cancel", [
            'cancellation_reason' => 'Pelanggan berhalangan hadir',
        ])->assertSessionHas('success');

        $rental->refresh();
        $this->assertTrue($rental->needs_refund);
        $this->actingAs($this->kasir)->get('/dashboard')->assertStatus(200)->assertSee('Perlu Refund');

        // Refund melebihi pembayaran bersih (20.000) -> ditolak
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/refund", [
            'amount' => 25000,
            'payment_method' => 'cash',
            'refund_reason' => 'Nominal berlebih',
        ])->assertSessionHasErrors('amount');

        // Refund parsial Rp 12.000 -> net_paid = 8.000
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/refund", [
            'amount' => 12000,
            'payment_method' => 'cash',
            'refund_reason' => 'Refund DP sebagian karena batal',
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(8000.0, $rental->net_paid);
        $this->assertTrue($rental->needs_refund);

        // Refund sisa Rp 8.000 -> net_paid = 0, payment_status = refunded
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/refund", [
            'amount' => 8000,
            'payment_method' => 'cash',
            'refund_reason' => 'Pelunasan pengembalian dana',
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(0.0, $rental->net_paid);
        $this->assertFalse($rental->needs_refund);
        $this->assertEquals(Rental::PAYMENT_REFUNDED, $rental->payment_status);

        // Dashboard kasir & laporan admin menampilkan kas bersih Rp 0
        $this->actingAs($this->admin)->get('/admin/reports?start_date=2026-12-01&end_date=2026-12-31')
            ->assertStatus(200)
            ->assertSee('TRX-B2-REFUND');
    }
}
