<?php

namespace Tests\Feature\Customer;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $customerUserA;

    private Customer $customerA;

    private User $customerUserB;

    private Customer $customerB;

    private Unit $ps5Unit;

    private Unit $ps4Unit;

    private RentalPackage $packagePs5;

    private RentalPackage $packagePs4;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        // Setup Pelanggan A
        $this->customerUserA = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567801',
        ]);
        $this->customerUserA->assignRole('pelanggan');
        $this->customerA = Customer::create([
            'user_id' => $this->customerUserA->id,
            'code' => Customer::generateCode(),
            'name' => $this->customerUserA->name,
            'phone' => $this->customerUserA->phone,
            'identity_type' => 'ktp',
        ]);

        // Setup Pelanggan B
        $this->customerUserB = User::factory()->create([
            'name' => 'Citra Lestari',
            'email' => 'citra@example.com',
            'phone' => '081234567802',
        ]);
        $this->customerUserB->assignRole('pelanggan');
        $this->customerB = Customer::create([
            'user_id' => $this->customerUserB->id,
            'code' => Customer::generateCode(),
            'name' => $this->customerUserB->name,
            'phone' => $this->customerUserB->phone,
            'identity_type' => 'ktp',
        ]);

        // Setup Units
        $this->ps5Unit = Unit::create([
            'code' => 'PS5-01',
            'name' => 'PlayStation 5 VIP Room 1',
            'type' => Unit::TYPE_PS5,
            'status' => Unit::STATUS_AVAILABLE,
            'hourly_rate' => 20000,
            'notes' => 'Unit bersih 2 controller',
        ]);

        $this->ps4Unit = Unit::create([
            'code' => 'PS4-01',
            'name' => 'PlayStation 4 Reguler Room 1',
            'type' => Unit::TYPE_PS4,
            'status' => Unit::STATUS_AVAILABLE,
            'hourly_rate' => 10000,
            'notes' => 'Unit reguler 2 controller',
        ]);

        // Setup Packages
        $this->packagePs5 = RentalPackage::create([
            'name' => 'Paket PS5 2 Jam',
            'console_type' => RentalPackage::CONSOLE_PS5,
            'duration_hours' => 2,
            'price' => 38000,
            'overdue_penalty_per_hour' => 25000,
            'is_active' => true,
        ]);

        $this->packagePs4 = RentalPackage::create([
            'name' => 'Paket PS4 3 Jam',
            'console_type' => RentalPackage::CONSOLE_PS4,
            'duration_hours' => 3,
            'price' => 27000,
            'overdue_penalty_per_hour' => 15000,
            'is_active' => true,
        ]);
    }

    public function test_public_can_browse_unit_catalog(): void
    {
        $response = $this->get(route('catalog.units'));

        $response->assertStatus(200);
        $response->assertSee('Katalog Unit Konsol PlayStation');
        $response->assertSee('PlayStation 5 VIP Room 1');
        $response->assertSee('PlayStation 4 Reguler Room 1');
    }

    public function test_public_can_browse_package_catalog(): void
    {
        $response = $this->get(route('catalog.packages'));

        $response->assertStatus(200);
        $response->assertSee('Skema Paket');
        $response->assertSee('Tarif Rental PlayStation');
        $response->assertSee('Paket PS5 2 Jam');
        $response->assertSee('Paket PS4 3 Jam');
    }

    public function test_guest_is_redirected_to_login_when_accessing_booking_portal(): void
    {
        $response = $this->get(route('customer.bookings.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_can_view_own_booking_history_with_strict_data_isolation(): void
    {
        // Rental milik Budi (Customer A)
        $rentalA = Rental::create([
            'rental_code' => 'TRX-20261130-0001',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(4),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Rental milik Citra (Customer B)
        $rentalB = Rental::create([
            'rental_code' => 'TRX-20261130-0002',
            'customer_id' => $this->customerB->id,
            'unit_id' => $this->ps4Unit->id,
            'package_id' => $this->packagePs4->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(3),
            'planned_end_time' => now()->addHours(6),
            'package_price' => 27000,
            'total_amount' => 27000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Login sebagai Budi (Customer A)
        $response = $this->actingAs($this->customerUserA)->get(route('customer.bookings.index'));

        $response->assertStatus(200);
        $response->assertSee($rentalA->rental_code);
        $response->assertDontSee($rentalB->rental_code);
    }

    public function test_customer_can_view_booking_create_form(): void
    {
        $response = $this->actingAs($this->customerUserA)->get(route('customer.bookings.create'));

        $response->assertStatus(200);
        $response->assertSee('Booking Rental PlayStation');
        $response->assertSee($this->ps5Unit->name);
        $response->assertSee($this->packagePs5->name);
    }

    public function test_customer_can_store_self_booking_successfully(): void
    {
        $startTime = now()->addHours(3)->setMinutes(0)->setSeconds(0);

        $response = $this->actingAs($this->customerUserA)->post(route('customer.bookings.store'), [
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'start_time' => $startTime->format('Y-m-d\TH:i'),
            'notes' => 'Tolong siapkan game FIFA 24 ya bang.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('rentals', [
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'package_price' => 38000,
            'total_amount' => 38000,
            'notes' => 'Tolong siapkan game FIFA 24 ya bang.',
        ]);

        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->ps5Unit->fresh()->status);
    }

    public function test_customer_booking_is_blocked_on_schedule_collision(): void
    {
        $existingStart = now()->addHours(3)->setMinutes(0)->setSeconds(0);
        $existingEnd = (clone $existingStart)->addHours(2);

        Rental::create([
            'rental_code' => 'TRX-EXISTING-01',
            'customer_id' => $this->customerB->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => $existingStart,
            'planned_end_time' => $existingEnd,
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Customer A mencoba booking unit yang sama dengan irisan waktu yang bertabrakan
        $overlappingStart = (clone $existingStart)->addMinutes(30);

        $response = $this->actingAs($this->customerUserA)
            ->from(route('customer.bookings.create'))
            ->post(route('customer.bookings.store'), [
                'unit_id' => $this->ps5Unit->id,
                'package_id' => $this->packagePs5->id,
                'start_time' => $overlappingStart->format('Y-m-d\TH:i'),
            ]);

        $response->assertSessionHasErrors(['start_time']);
        $this->assertDatabaseMissing('rentals', [
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
        ]);
    }

    public function test_customer_booking_is_blocked_if_start_time_in_the_past(): void
    {
        $pastTime = now()->subMinutes(10);

        $response = $this->actingAs($this->customerUserA)
            ->from(route('customer.bookings.create'))
            ->post(route('customer.bookings.store'), [
                'unit_id' => $this->ps5Unit->id,
                'package_id' => $this->packagePs5->id,
                'start_time' => $pastTime->format('Y-m-d\TH:i'),
            ]);

        $response->assertSessionHasErrors(['start_time']);
    }

    public function test_customer_booking_is_blocked_if_package_console_type_mismatches_unit(): void
    {
        // Mencoba memesan paket PS5 pada unit fisik PS4
        $startTime = now()->addHours(2);

        $response = $this->actingAs($this->customerUserA)
            ->from(route('customer.bookings.create'))
            ->post(route('customer.bookings.store'), [
                'unit_id' => $this->ps4Unit->id,
                'package_id' => $this->packagePs5->id,
                'start_time' => $startTime->format('Y-m-d\TH:i'),
            ]);

        $response->assertSessionHasErrors(['package_id']);
    }

    public function test_customer_can_view_own_booking_details(): void
    {
        $rental = Rental::create([
            'rental_code' => 'TRX-20261130-7777',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(4),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'notes' => 'Catatan sewa Budi',
        ]);

        $response = $this->actingAs($this->customerUserA)->get(route('customer.bookings.show', $rental));

        $response->assertStatus(200);
        $response->assertSee($rental->rental_code);
        $response->assertSee('Catatan sewa Budi');
        $response->assertSee('Batalkan Booking');
    }

    public function test_customer_is_strictly_forbidden_from_viewing_another_customer_booking(): void
    {
        // Rental milik Budi (Customer A)
        $rentalA = Rental::create([
            'rental_code' => 'TRX-20261130-9999',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(4),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        // Citra (Customer B) mencoba mengakses detail sewa Budi
        $response = $this->actingAs($this->customerUserB)->get(route('customer.bookings.show', $rentalA));

        $response->assertStatus(403);
    }

    public function test_customer_can_cancel_own_booking_and_unit_reverts_to_available(): void
    {
        $this->ps5Unit->update(['status' => Unit::STATUS_BOOKED]);

        $rental = Rental::create([
            'rental_code' => 'TRX-20261130-4444',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(4),
            'planned_end_time' => now()->addHours(6),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->customerUserA)->post(route('customer.bookings.cancel', $rental), [
            'cancellation_reason' => 'Ada acara keluarga mendadak tidak jadi main.',
        ]);

        $response->assertRedirect(route('customer.bookings.index'));

        $rental->refresh();
        $this->assertEquals(Rental::STATUS_CANCELLED, $rental->status);
        $this->assertEquals('Ada acara keluarga mendadak tidak jadi main.', $rental->cancellation_reason);
        $this->assertNotNull($rental->actual_end_time);

        // Unit berubah kembali menjadi available karena tidak ada rental aktif lain
        $this->assertEquals(Unit::STATUS_AVAILABLE, $this->ps5Unit->fresh()->status);
    }

    public function test_customer_is_strictly_forbidden_from_cancelling_another_customer_booking(): void
    {
        $rentalA = Rental::create([
            'rental_code' => 'TRX-20261130-5555',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(4),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_BOOKED,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->customerUserB)->post(route('customer.bookings.cancel', $rentalA), [
            'cancellation_reason' => 'Mencoba batalkan punya orang lain.',
        ]);

        $response->assertStatus(403);
        $this->assertEquals(Rental::STATUS_BOOKED, $rentalA->fresh()->status);
    }

    public function test_customer_can_access_receipt_pdf_for_own_paid_rental_and_forbidden_for_others(): void
    {
        $rentalA = Rental::create([
            'rental_code' => 'TRX-20261130-RECEIPT1',
            'customer_id' => $this->customerA->id,
            'unit_id' => $this->ps5Unit->id,
            'package_id' => $this->packagePs5->id,
            'rental_type' => Rental::TYPE_BOOKING,
            'start_time' => now()->addHours(2),
            'planned_end_time' => now()->addHours(4),
            'package_price' => 38000,
            'total_amount' => 38000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);

        $payment = Payment::create([
            'payment_code' => 'PAY-20261130-0001',
            'rental_id' => $rentalA->id,
            'cashier_id' => null,
            'amount' => 38000,
            'payment_method' => Payment::METHOD_TRANSFER,
            'payment_date' => now(),
        ]);

        // Customer A can view own receipt
        $responseA = $this->actingAs($this->customerUserA)->get(route('payments.receipt', $payment));
        $responseA->assertStatus(200);

        // Customer B is strictly forbidden (403)
        $responseB = $this->actingAs($this->customerUserB)->get(route('payments.receipt', $payment));
        $responseB->assertStatus(403);
    }
}
