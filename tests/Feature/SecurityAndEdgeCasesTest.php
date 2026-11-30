<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use App\Services\RentalScheduleService;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $cashier;

    private User $customerUserA;

    private Customer $customerA;

    private User $customerUserB;

    private Customer $customerB;

    private Unit $unitPs5;

    private RentalPackage $packagePs5;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::where('email', 'admin@playrent.test')->first() ?? User::factory()->create();
        $this->cashier = User::where('email', 'kasir@playrent.test')->first() ?? User::factory()->create();

        $this->customerUserA = User::factory()->create([
            'name' => 'Pelanggan Alpha',
            'email' => 'alpha@example.test',
            'phone' => '081234500001',
        ]);
        $this->customerUserA->assignRole('pelanggan');
        $this->customerA = Customer::create([
            'user_id' => $this->customerUserA->id,
            'code' => Customer::generateCode(),
            'name' => $this->customerUserA->name,
            'phone' => $this->customerUserA->phone,
            'identity_type' => 'ktp',
        ]);

        $this->customerUserB = User::factory()->create([
            'name' => 'Pelanggan Beta',
            'email' => 'beta@example.test',
            'phone' => '081234500002',
        ]);
        $this->customerUserB->assignRole('pelanggan');
        $this->customerB = Customer::create([
            'user_id' => $this->customerUserB->id,
            'code' => Customer::generateCode(),
            'name' => $this->customerUserB->name,
            'phone' => $this->customerUserB->phone,
            'identity_type' => 'ktp',
        ]);

        $this->unitPs5 = Unit::create([
            'code' => 'PS5-EDGE-01',
            'name' => 'PS5 Edge Room 1',
            'type' => Unit::TYPE_PS5,
            'status' => Unit::STATUS_AVAILABLE,
            'hourly_rate' => 20000,
        ]);

        $this->packagePs5 = RentalPackage::create([
            'name' => 'Paket PS5 2 Jam',
            'console_type' => RentalPackage::CONSOLE_PS5,
            'duration_hours' => 2,
            'price' => 40000,
            'hourly_overdue_penalty' => 25000,
            'overdue_penalty_per_hour' => 25000,
            'is_active' => true,
        ]);
    }

    public function test_grace_period_late_within_10_minutes_incurs_zero_penalty(): void
    {
        $startTime = now()->subHours(2)->subMinutes(8); // Lewat 8 menit (masih dalam toleransi 10 menit)
        $plannedEnd = (clone $startTime)->addHours(2);

        $rental = Rental::create([
            'rental_code' => 'TRX-GRACE-01',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $startTime,
            'planned_end_time' => $plannedEnd,
            'package_price' => 40000,
            'total_amount' => 40000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->cashier)->post(route('rentals.finish', $rental));

        $response->assertRedirect(route('rentals.show', $rental));
        $rental->refresh();

        $this->assertEquals(Rental::STATUS_COMPLETED, $rental->status);
        $this->assertEquals(0, (float) $rental->penalty_fee);
        $this->assertEquals(40000, (float) $rental->total_amount);
    }

    public function test_grace_period_late_15_minutes_incurs_one_hour_penalty(): void
    {
        $startTime = now()->subHours(2)->subMinutes(15); // Lewat 15 menit (melebihi toleransi 10 menit)
        $plannedEnd = (clone $startTime)->addHours(2);

        $rental = Rental::create([
            'rental_code' => 'TRX-GRACE-02',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $startTime,
            'planned_end_time' => $plannedEnd,
            'package_price' => 40000,
            'total_amount' => 40000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->cashier)->post(route('rentals.finish', $rental));

        $response->assertRedirect(route('rentals.show', $rental));
        $rental->refresh();

        $this->assertEquals(Rental::STATUS_COMPLETED, $rental->status);
        $this->assertEquals(25000, (float) $rental->penalty_fee);
        $this->assertEquals(65000, (float) $rental->total_amount); // 40000 + 25000
    }

    public function test_grace_period_late_75_minutes_incurs_two_hours_penalty(): void
    {
        $startTime = now()->subHours(2)->subMinutes(75); // Lewat 75 menit (1 jam 15 menit -> pembulatan ke atas 2 jam denda)
        $plannedEnd = (clone $startTime)->addHours(2);

        $rental = Rental::create([
            'rental_code' => 'TRX-GRACE-03',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => $startTime,
            'planned_end_time' => $plannedEnd,
            'package_price' => 40000,
            'total_amount' => 40000,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->cashier)->post(route('rentals.finish', $rental));

        $response->assertRedirect(route('rentals.show', $rental));
        $rental->refresh();

        $this->assertEquals(Rental::STATUS_COMPLETED, $rental->status);
        $this->assertEquals(50000, (float) $rental->penalty_fee); // 25000 * 2
        $this->assertEquals(90000, (float) $rental->total_amount); // 40000 + 50000
    }

    public function test_schedule_service_allows_exact_consecutive_time_boundary(): void
    {
        $service = app(RentalScheduleService::class);

        $baseStart = Carbon::tomorrow()->setTime(10, 0);
        $baseEnd = Carbon::tomorrow()->setTime(12, 0);

        Rental::create([
            'rental_code' => 'TRX-BOUND-01',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => $baseStart,
            'planned_end_time' => $baseEnd,
            'package_price' => 40000,
            'total_amount' => 40000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Sesi berikutnya mulai tepat pada jam 12:00 (batas akhir sesi sebelumnya) -> BUKAN bentrok
        $nextStart = Carbon::tomorrow()->setTime(12, 0);
        $nextEnd = Carbon::tomorrow()->setTime(14, 0);

        $this->assertFalse($service->hasCollision($this->unitPs5->id, $nextStart, $nextEnd));

        // Sesi yang tumpang tindih 1 menit (mulai jam 11:59) -> BENTROK
        $overlapStart = Carbon::tomorrow()->setTime(11, 59);
        $overlapEnd = Carbon::tomorrow()->setTime(13, 59);

        $this->assertTrue($service->hasCollision($this->unitPs5->id, $overlapStart, $overlapEnd));
    }

    public function test_customer_cannot_book_maintenance_unit(): void
    {
        $this->unitPs5->update(['status' => Unit::STATUS_MAINTENANCE]);

        $response = $this->actingAs($this->customerUserA)->post(route('customer.bookings.store'), [
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'start_time' => now()->addHours(2)->format('Y-m-d\TH:i'),
        ]);

        $response->assertSessionHasErrors(['unit_id']);
    }

    public function test_customer_cannot_book_past_time(): void
    {
        $pastTime = now()->subMinutes(15);

        $response = $this->actingAs($this->customerUserA)->post(route('customer.bookings.store'), [
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'start_time' => $pastTime->format('Y-m-d\TH:i'),
        ]);

        $response->assertSessionHasErrors(['start_time']);
    }

    public function test_data_isolation_between_customers(): void
    {
        $rentalB = Rental::create([
            'rental_code' => 'TRX-ISOLATION-B',
            'customer_id' => $this->customerB->id,
            'unit_id' => $this->unitPs5->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(3),
            'planned_end_time' => now()->addHours(5),
            'package_price' => 40000,
            'total_amount' => 40000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Customer A mencoba melihat detail rental Customer B -> 403 Forbidden
        $responseShow = $this->actingAs($this->customerUserA)->get(route('customer.bookings.show', $rentalB));
        $responseShow->assertStatus(403);
        $responseShow->assertSee('Akses Ditolak (Forbidden)');

        // Customer A mencoba membatalkan rental Customer B -> 403 Forbidden
        $responseCancel = $this->actingAs($this->customerUserA)->post(route('customer.bookings.cancel', $rentalB), [
            'cancellation_reason' => 'Mencoba batalkan sewa orang lain secara ilegal.',
        ]);
        $responseCancel->assertStatus(403);
    }

    public function test_custom_404_page_rendered_on_invalid_route(): void
    {
        $response = $this->get('/halaman-antah-berantah-yang-tidak-ada');

        $response->assertStatus(404);
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('404');
    }
}
