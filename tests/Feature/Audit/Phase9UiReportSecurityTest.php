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

class Phase9UiReportSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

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
        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->customer = $this->pelanggan->customer;

        $this->unit = Unit::create(['code' => 'PS5-F9', 'name' => 'PS5 F9', 'type' => 'PS5', 'status' => Unit::STATUS_AVAILABLE]);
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

    public function test_dashboard_and_report_numbers_match_database_queries(): void
    {
        $r1 = Rental::create([
            'rental_code' => 'TRX-RPT-01',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'cashier_id' => $this->kasir->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 10:00:00',
            'planned_end_time' => '2026-12-09 12:00:00',
            'actual_end_time' => '2026-12-09 12:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        Payment::create([
            'payment_code' => 'PAY-RPT-01',
            'rental_id' => $r1->id,
            'cashier_id' => $this->kasir->id,
            'amount' => 30000,
            'payment_method' => Payment::METHOD_CASH,
            'payment_date' => '2026-12-09 12:00:00',
        ]);

        // Admin dashboard
        $this->actingAs($this->admin)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('30.000');

        // Cashier dashboard
        $this->actingAs($this->kasir)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('30.000');

        // Reports index, PDF, Excel
        $this->actingAs($this->admin)->get('/admin/reports?start_date=2026-12-01&end_date=2026-12-31')
            ->assertStatus(200)
            ->assertSee('TRX-RPT-01')
            ->assertSee('30.000');

        $pdfRes = $this->actingAs($this->admin)->get('/admin/reports/pdf?start_date=2026-12-01&end_date=2026-12-31');
        $pdfRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        $csvRes = $this->actingAs($this->admin)->get('/admin/reports/excel?start_date=2026-12-01&end_date=2026-12-31');
        $csvRes->assertStatus(200);
        $this->assertStringContainsString('TRX-RPT-01', $csvRes->streamedContent());
    }

    public function test_sql_injection_on_search_and_xss_escaping(): void
    {
        $sqli = "' OR '1'='1' -- ";
        foreach (['/units', '/packages', '/customers', '/rentals', '/admin/users', '/admin/roles'] as $endpoint) {
            $this->actingAs($this->admin)->get($endpoint.'?search='.urlencode($sqli))
                ->assertStatus(200);
        }

        // XSS payload in customer name & cancellation_reason
        $xss = '<script>alert("XSS")</script>';
        $this->actingAs($this->kasir)->post('/customers', [
            'name' => $xss,
            'phone' => '081200009999',
            'identity_type' => 'ktp',
        ])->assertRedirect('/customers');

        $cust = Customer::where('phone', '081200009999')->firstOrFail();

        $res = $this->actingAs($this->kasir)->get("/customers/{$cust->id}");
        $res->assertStatus(200);
        $res->assertDontSee($xss, false); // raw unescaped script tag must NOT appear
        $res->assertSee('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', false);

        $rental = Rental::create([
            'rental_code' => 'TRX-XSS-01',
            'customer_id' => $cust->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => '2026-12-09 16:00:00',
            'planned_end_time' => '2026-12-09 18:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/cancel", [
            'cancellation_reason' => $xss,
        ])->assertRedirect();

        $showRes = $this->actingAs($this->kasir)->get("/rentals/{$rental->id}");
        $showRes->assertStatus(200);
        $showRes->assertDontSee($xss, false);
    }

    public function test_penalty_rate_is_not_snapshotted_on_rental_finding(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-SNAP-PEN',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->unit->id,
            'package_id' => $this->pkg->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => '2026-12-09 14:00:00',
            'planned_end_time' => '2026-12-09 16:00:00',
            'package_price' => 30000,
            'total_amount' => 30000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Admin ubah tarif denda paket dari 20000 -> 50000 saat sesi berjalan
        $this->pkg->update(['hourly_overdue_penalty' => 50000]);

        Carbon::setTestNow(Carbon::create(2026, 12, 9, 16, 30, 0, 'Asia/Jakarta'));
        $this->actingAs($this->kasir)->post("/rentals/{$rental->id}/finish");

        // F9-01 DIPERBAIKI: denda tetap memakai tarif snapshot saat transaksi dibuat (20000), bukan 50000
        $this->assertEquals(20000.0, (float) $rental->fresh()->penalty_fee);
    }
}
