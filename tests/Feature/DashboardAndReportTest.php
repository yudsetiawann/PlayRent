<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    private User $cashierUser;

    private User $customerUser;

    private Customer $customer;

    private Unit $ps5Unit;

    private RentalPackage $packagePs5;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        // 1. Setup Admin
        $this->adminUser = User::where('email', 'admin@playrent.test')->first();
        if (! $this->adminUser) {
            $this->adminUser = User::factory()->create([
                'name' => 'Super Administrator',
                'email' => 'admin_test@playrent.test',
            ]);
            $this->adminUser->assignRole('admin');
        }

        // 2. Setup Kasir
        $this->cashierUser = User::where('email', 'kasir@playrent.test')->first();
        if (! $this->cashierUser) {
            $this->cashierUser = User::factory()->create([
                'name' => 'Kasir Outlet 1',
                'email' => 'kasir_test@playrent.test',
            ]);
            $this->cashierUser->assignRole('kasir');
        }

        // 3. Setup Pelanggan
        $this->customerUser = User::factory()->create([
            'name' => 'Dimas Anggara',
            'email' => 'dimas_report@example.test',
            'phone' => '081234567888',
        ]);
        $this->customerUser->assignRole('pelanggan');

        $this->customer = Customer::create([
            'user_id' => $this->customerUser->id,
            'code' => Customer::generateCode(),
            'name' => $this->customerUser->name,
            'phone' => $this->customerUser->phone,
            'identity_type' => 'ktp',
        ]);

        // 4. Setup Master Unit & Paket
        $this->ps5Unit = Unit::create([
            'code' => 'PS5-TEST',
            'name' => 'PS5 VIP 01',
            'type' => Unit::TYPE_PS5,
            'status' => Unit::STATUS_AVAILABLE,
            'hourly_rate' => 20000,
        ]);

        $this->packagePs5 = RentalPackage::create([
            'name' => 'Paket PS5 2 Jam',
            'console_type' => RentalPackage::CONSOLE_PS5,
            'duration_hours' => 2,
            'price' => 38000,
            'overdue_penalty_per_hour' => 25000,
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_sees_executive_managerial_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Ringkasan Eksekutif');
        $response->assertSee('Analitik Bisnis');
        $response->assertSee('Omzet Hari Ini');
        $response->assertSee('Tren Pendapatan Harian');
        $response->assertSee('Utilisasi Unit Konsol');
        $response->assertSee('5 Konsol Terpopuler');
    }

    public function test_cashier_sees_operational_cashier_dashboard(): void
    {
        $response = $this->actingAs($this->cashierUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pusat Kendali Operasional Rental');
        $response->assertSee('Sedang Bermain');
        $response->assertSee('Antrean Booking Hari Ini');
        $response->assertSee('Konsol Siap Pakai');
        $response->assertSee('+ Walk-in Sewa Baru');
    }

    public function test_customer_sees_personal_rental_dashboard(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Halo, Dimas Anggara!');
        $response->assertSee('Total Pesanan');
        $response->assertSee('Estimasi Waktu Main');
        $response->assertSee('Rekomendasi Paket Hemat');
        $response->assertSee('Booking Rental Baru');
    }

    public function test_admin_can_access_report_index_and_see_summary_kpi(): void
    {
        // Buat data rental dan payment
        $rental = Rental::create([
            'rental_code' => 'TRX-REPORT-001',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now()->startOfDay()->addHours(10),
            'planned_end_time' => now()->startOfDay()->addHours(12),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        Payment::create([
            'payment_code' => 'PAY-REPORT-001',
            'rental_id' => $rental->id,
            'cashier_id' => $this->cashierUser->id,
            'amount' => 38000,
            'payment_method' => Payment::METHOD_CASH,
            'payment_date' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.reports.index', [
            'start_date' => now()->startOfMonth()->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $response->assertSee('Laporan Transaksi');
        $response->assertSee('Pendapatan');
        $response->assertSee('Total Omzet Lunas');
        $response->assertSee('TRX-REPORT-001');
        $response->assertSee('Rp 38.000');
    }

    public function test_admin_can_export_report_to_pdf(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-PDF-001',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.reports.pdf', [
            'start_date' => now()->startOfMonth()->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_admin_can_export_report_to_excel_csv(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-CSV-001',
            'customer_id' => $this->customer->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHours(2),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.reports.excel', [
            'start_date' => now()->startOfMonth()->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition'));
    }

    public function test_cashier_is_forbidden_from_viewing_admin_reports(): void
    {
        $response = $this->actingAs($this->cashierUser)->get(route('admin.reports.index'));

        $response->assertStatus(403);
    }

    public function test_customer_is_forbidden_from_viewing_admin_reports(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('admin.reports.index'));

        $response->assertStatus(403);
    }

    public function test_customer_is_forbidden_from_exporting_reports_to_pdf_or_excel(): void
    {
        $responsePdf = $this->actingAs($this->customerUser)->get(route('admin.reports.pdf'));
        $responsePdf->assertStatus(403);

        $responseExcel = $this->actingAs($this->customerUser)->get(route('admin.reports.excel'));
        $responseExcel->assertStatus(403);
    }
}
