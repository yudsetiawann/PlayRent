<?php

namespace Tests\Feature\Master;

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, CustomerSeeder::class]);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/customers');
        $response->assertRedirect('/login');
    }

    public function test_customer_role_is_blocked_from_internal_customer_management(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/customers');
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->get('/customers/create');
        $response->assertStatus(403);

        $customer = Customer::first();
        $response = $this->actingAs($this->pelanggan)->get(route('customers.show', $customer));
        $response->assertStatus(403);

        $response = $this->actingAs($this->pelanggan)->post('/customers', [
            'name' => 'Pelanggan Baru',
            'phone' => '089988776655',
            'identity_type' => 'ktp',
        ]);
        $response->assertStatus(403);
    }

    public function test_cashier_and_admin_can_view_customers_list_and_details(): void
    {
        // Kasir
        $response = $this->actingAs($this->kasir)->get('/customers');
        $response->assertStatus(200);
        $response->assertSee('Dimas Anggara');
        $response->assertSee('Total Pelanggan Terdaftar');

        $customer = Customer::where('name', 'Dimas Anggara')->first();
        $detailResponse = $this->actingAs($this->kasir)->get(route('customers.show', $customer));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($customer->name);
        $detailResponse->assertSee($customer->code);

        // Admin
        $responseAdmin = $this->actingAs($this->admin)->get('/customers');
        $responseAdmin->assertStatus(200);
    }

    public function test_cashier_can_create_walkin_customer(): void
    {
        $response = $this->actingAs($this->kasir)->get('/customers/create');
        $response->assertStatus(200);

        $response = $this->actingAs($this->kasir)->post('/customers', [
            'name' => 'Budi Santoso',
            'phone' => '081299887766',
            'identity_type' => 'ktp',
            'identity_number' => '3201123456780001',
            'address' => 'Jl. Merdeka No. 10, Bogor',
            'notes' => 'Langganan sewa harian',
        ]);

        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'name' => 'Budi Santoso',
            'phone' => '081299887766',
            'identity_type' => 'ktp',
        ]);

        $newCustomer = Customer::where('phone', '081299887766')->first();
        $this->assertNotNull($newCustomer);
        $this->assertStringStartsWith('CUST-', $newCustomer->code);
    }

    public function test_cashier_can_update_customer(): void
    {
        $customer = Customer::where('name', 'Dimas Anggara')->first();

        $response = $this->actingAs($this->kasir)->get(route('customers.edit', $customer));
        $response->assertStatus(200);

        $response = $this->actingAs($this->kasir)->put(route('customers.update', $customer), [
            'name' => 'Dimas Anggara Putra',
            'phone' => $customer->phone,
            'identity_type' => 'sim',
            'identity_number' => 'SIM-987654321',
            'address' => 'Jl. Kemang Raya No. 4, Jakarta Selatan',
            'notes' => 'Catatan diperbarui',
        ]);

        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Dimas Anggara Putra',
            'identity_type' => 'sim',
        ]);
    }

    public function test_updating_linked_customer_syncs_user_profile(): void
    {
        $linkedCustomer = Customer::whereNotNull('user_id')->first();
        $user = $linkedCustomer->user;

        $response = $this->actingAs($this->admin)->put(route('customers.update', $linkedCustomer), [
            'name' => 'Nama Baru Pelanggan Web',
            'phone' => '089911223344',
            'identity_type' => 'ktp',
            'identity_number' => '3171000000000001',
            'address' => 'Jl. Sinkronisasi No. 1',
            'notes' => 'Akun web tersinkronisasi',
        ]);

        $response->assertRedirect(route('customers.index'));

        // Cek data di tabel customers
        $this->assertDatabaseHas('customers', [
            'id' => $linkedCustomer->id,
            'name' => 'Nama Baru Pelanggan Web',
            'phone' => '089911223344',
        ]);

        // Cek data di tabel users tersinkron
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru Pelanggan Web',
            'phone' => '089911223344',
        ]);
    }

    public function test_cashier_is_blocked_from_deleting_customer(): void
    {
        $customer = Customer::where('name', 'Dimas Anggara')->first();

        $response = $this->actingAs($this->kasir)->delete(route('customers.destroy', $customer));
        $response->assertStatus(403);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
        ]);
    }

    public function test_admin_can_delete_customer(): void
    {
        $customer = Customer::where('name', 'Putra Wijaya')->first();

        $response = $this->actingAs($this->admin)->delete(route('customers.destroy', $customer));
        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('customers', [
            'id' => $customer->id,
        ]);
    }

    public function test_customer_validation_fails_on_empty_name_or_duplicate_phone(): void
    {
        $existing = Customer::first();

        $response = $this->actingAs($this->kasir)->post('/customers', [
            'name' => '',
            'phone' => $existing->phone,
            'identity_type' => 'ktp',
        ]);

        $response->assertSessionHasErrors(['name', 'phone']);
    }

    public function test_customer_search_and_filter_works(): void
    {
        // Cari berdasarkan nama
        $response = $this->actingAs($this->kasir)->get('/customers?search=Dimas');
        $response->assertStatus(200);
        $response->assertSee('Dimas Anggara');
        $response->assertDontSee('Kevin Sanjaya');

        // Cari kata kunci tidak ditemukan
        $emptyResponse = $this->actingAs($this->kasir)->get('/customers?search=PelangganGhaib999');
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Tidak ada data pelanggan ditemukan');

        // Filter tipe identitas SIM
        $simResponse = $this->actingAs($this->kasir)->get('/customers?identity_type=sim');
        $simResponse->assertStatus(200);
        $simResponse->assertSee('Rizky Ramadhan');

        // Filter akun walk_in
        $walkInResponse = $this->actingAs($this->kasir)->get('/customers?account_type=walk_in');
        $walkInResponse->assertStatus(200);
        $walkInResponse->assertSee('Dimas Anggara');
    }
}
