<?php

namespace Tests\Feature\Rental;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\RentalPackageSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentAndReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleSeeder::class,
            UnitSeeder::class,
            RentalPackageSeeder::class,
            CustomerSeeder::class,
            RentalSeeder::class,
            PaymentSeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $rental = Rental::first();
        $response = $this->get(route('payments.create', $rental));
        $response->assertRedirect('/login');
    }

    public function test_customer_is_blocked_from_cashier_payment_terminal(): void
    {
        $rental = Rental::first();

        $response = $this->actingAs($this->pelanggan)->get(route('payments.create', $rental));
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post(route('payments.store', $rental), [
            'payment_method' => 'cash',
            'amount' => 10000,
        ]);
        $response->assertStatus(403);
    }

    public function test_cashier_can_view_payment_form_for_unpaid_rental(): void
    {
        $unpaidRental = Rental::where('payment_status', Rental::PAYMENT_UNPAID)->first();

        $response = $this->actingAs($this->kasir)->get(route('payments.create', $unpaidRental));
        $response->assertStatus(200);
        $response->assertSee('Penerimaan Pembayaran Kasir');
        $response->assertSee($unpaidRental->customer->name);
        $response->assertSee($unpaidRental->formatted_remaining_balance);
    }

    public function test_cashier_can_process_cash_payment_with_tendered_amount_and_change(): void
    {
        $unpaidRental = Rental::where('payment_status', Rental::PAYMENT_UNPAID)->first();
        $remaining = (float) $unpaidRental->remaining_balance;
        $tendered = $remaining + 20000;

        $response = $this->actingAs($this->kasir)->post(route('payments.store', $unpaidRental), [
            'payment_method' => 'cash',
            'amount' => $remaining,
            'cash_tendered' => $tendered,
            'notes' => 'Pembayaran tunai uang pas pecahan 50rb',
        ]);

        $payment = Payment::where('rental_id', $unpaidRental->id)->latest()->first();
        $this->assertNotNull($payment);

        $response->assertRedirect(route('payments.receipt', $payment));
        $response->assertSessionHas('success');

        $this->assertEquals($remaining, (float) $payment->amount);
        $this->assertEquals($tendered, (float) $payment->cash_tendered);
        $this->assertEquals(20000, (float) $payment->cash_change);

        // Verifikasi status pembayaran transaksi rental menjadi paid (Lunas)
        $unpaidRental->refresh();
        $this->assertEquals(Rental::PAYMENT_PAID, $unpaidRental->payment_status);
        $this->assertEquals(0, $unpaidRental->remaining_balance);
    }

    public function test_cashier_can_process_qris_or_transfer_payment(): void
    {
        // Buat sewa baru yang belum dibayar
        $customer = Customer::first();
        $unit = Unit::where('status', Unit::STATUS_AVAILABLE)->first();
        $package = RentalPackage::first();

        $rental = Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $customer->id,
            'unit_id' => $unit->id,
            'package_id' => $package->id,
            'cashier_id' => $this->kasir->id,
            'rental_type' => Rental::TYPE_WALK_IN,
            'start_time' => now(),
            'planned_end_time' => now()->addHour(),
            'package_price' => $package->price,
            'total_amount' => $package->price,
            'status' => Rental::STATUS_IN_PROGRESS,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('payments.store', $rental), [
            'payment_method' => 'qris',
            'amount' => $rental->total_amount,
            'reference_number' => 'QRIS-BCA-9876543210',
            'notes' => 'Scan QRIS Dinamis Kasir',
        ]);

        $payment = Payment::where('rental_id', $rental->id)->latest()->first();
        $this->assertNotNull($payment);

        $this->assertEquals('qris', $payment->payment_method);
        $this->assertEquals('QRIS-BCA-9876543210', $payment->reference_number);

        $rental->refresh();
        $this->assertEquals(Rental::PAYMENT_PAID, $rental->payment_status);
    }

    public function test_payment_fails_if_cash_tendered_is_less_than_amount(): void
    {
        $unpaidRental = Rental::where('payment_status', Rental::PAYMENT_UNPAID)->first();
        $amount = (float) $unpaidRental->remaining_balance;

        $response = $this->actingAs($this->kasir)->post(route('payments.store', $unpaidRental), [
            'payment_method' => 'cash',
            'amount' => $amount,
            'cash_tendered' => $amount - 5000, // Uang kurang
        ]);

        $response->assertSessionHasErrors('cash_tendered');
    }

    public function test_payment_fails_if_amount_exceeds_remaining_balance(): void
    {
        $unpaidRental = Rental::where('payment_status', Rental::PAYMENT_UNPAID)->first();
        $remaining = (float) $unpaidRental->remaining_balance;

        $response = $this->actingAs($this->kasir)->post(route('payments.store', $unpaidRental), [
            'payment_method' => 'cash',
            'amount' => $remaining + 50000, // Melebihi sisa tagihan
        ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_paying_already_paid_rental_is_redirected(): void
    {
        $paidRental = Rental::where('payment_status', Rental::PAYMENT_PAID)->first();

        $response = $this->actingAs($this->kasir)->get(route('payments.create', $paidRental));
        $response->assertRedirect();
        $response->assertSessionHas('info');
    }

    public function test_paying_cancelled_rental_is_blocked(): void
    {
        $cancelledRental = Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => Customer::first()->id,
            'unit_id' => Unit::first()->id,
            'package_id' => RentalPackage::first()->id,
            'start_time' => now(),
            'planned_end_time' => now()->addHour(),
            'package_price' => 20000,
            'total_amount' => 20000,
            'status' => Rental::STATUS_CANCELLED,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'cancellation_reason' => 'Dibatalkan pelanggan',
        ]);

        $response = $this->actingAs($this->kasir)->get(route('payments.create', $cancelledRental));
        $response->assertRedirect(route('rentals.show', $cancelledRental));
        $response->assertSessionHas('error');
    }

    public function test_cashier_and_admin_can_generate_and_stream_receipt_pdf(): void
    {
        $payment = Payment::first();

        $response = $this->actingAs($this->kasir)->get(route('payments.receipt', $payment));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');

        $responseAdmin = $this->actingAs($this->admin)->get(route('payments.receipt', $payment));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_cashier_can_download_receipt_pdf(): void
    {
        $payment = Payment::first();

        $response = $this->actingAs($this->kasir)->get(route('payments.receipt', [
            'payment' => $payment,
            'download' => '1',
        ]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString("struk-{$payment->payment_code}.pdf", $response->headers->get('Content-Disposition'));
    }

    public function test_customer_can_view_own_receipt_pdf_but_blocked_from_others(): void
    {
        // Hubungkan payment pertama ke pelanggan demo
        $customerUser = $this->pelanggan;
        $customerProfile = $customerUser->customer;

        $myRental = Rental::where('customer_id', $customerProfile->id)->first();
        if (! $myRental) {
            $myRental = Rental::create([
                'rental_code' => Rental::generateCode(),
                'customer_id' => $customerProfile->id,
                'unit_id' => Unit::first()->id,
                'package_id' => RentalPackage::first()->id,
                'start_time' => now(),
                'planned_end_time' => now()->addHour(),
                'total_amount' => 25000,
                'status' => Rental::STATUS_COMPLETED,
                'payment_status' => Rental::PAYMENT_PAID,
            ]);
        }

        $myPayment = Payment::create([
            'payment_code' => Payment::generateCode(),
            'rental_id' => $myRental->id,
            'cashier_id' => $this->kasir->id,
            'amount' => $myRental->total_amount,
            'payment_method' => 'cash',
            'payment_date' => now(),
        ]);

        // Pelanggan bisa melihat struk miliknya sendiri
        $response = $this->actingAs($customerUser)->get(route('payments.receipt', $myPayment));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');

        // Pelanggan diblokir (403) jika mencoba melihat struk milik pelanggan lain
        $otherCustomer = Customer::where('id', '!=', $customerProfile->id)->first() ?? Customer::create([
            'code' => Customer::generateCode(),
            'name' => 'Orang Lain',
            'phone' => '089999999999',
            'identity_type' => 'ktp',
        ]);
        $otherRental = Rental::create([
            'rental_code' => Rental::generateCode(),
            'customer_id' => $otherCustomer->id,
            'unit_id' => Unit::first()->id,
            'package_id' => RentalPackage::first()->id,
            'start_time' => now(),
            'planned_end_time' => now()->addHour(),
            'total_amount' => 25000,
            'status' => Rental::STATUS_COMPLETED,
            'payment_status' => Rental::PAYMENT_PAID,
        ]);
        $otherPayment = Payment::create([
            'payment_code' => Payment::generateCode(),
            'rental_id' => $otherRental->id,
            'cashier_id' => $this->kasir->id,
            'amount' => 25000,
            'payment_method' => 'cash',
            'payment_date' => now(),
        ]);

        $otherResponse = $this->actingAs($customerUser)->get(route('payments.receipt', $otherPayment));
        $otherResponse->assertStatus(403);
    }
}
