<?php

namespace Tests\Feature\Master;

use App\Models\RentalPackage;
use App\Models\User;
use Database\Seeders\RentalPackageSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalPackageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, RentalPackageSeeder::class]);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/packages');
        $response->assertRedirect('/login');
    }

    public function test_customer_is_blocked_from_internal_package_management(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/packages');
        $response->assertStatus(403);
    }

    public function test_cashier_can_view_packages_and_details(): void
    {
        $response = $this->actingAs($this->kasir)->get('/packages');
        $response->assertStatus(200);
        $response->assertSee('Paket Reguler 1 Jam PS5');

        $pkg = RentalPackage::where('name', 'Paket Reguler 1 Jam PS5')->first();
        $detailResponse = $this->actingAs($this->kasir)->get(route('packages.show', $pkg));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($pkg->name);
    }

    public function test_cashier_is_blocked_from_creating_package(): void
    {
        $response = $this->actingAs($this->kasir)->get('/packages/create');
        $response->assertStatus(403);

        $response = $this->actingAs($this->kasir)->post('/packages', [
            'name' => 'Paket Ilegal',
            'console_type' => 'PS5',
            'duration_hours' => 1,
            'price' => 10000,
            'hourly_overdue_penalty' => 10000,
            'is_active' => '1',
        ]);
        $response->assertStatus(403);
    }

    public function test_cashier_is_blocked_from_editing_and_deleting_package(): void
    {
        $pkg = RentalPackage::first();

        $response = $this->actingAs($this->kasir)->get(route('packages.edit', $pkg));
        $response->assertStatus(403);

        $response = $this->actingAs($this->kasir)->delete(route('packages.destroy', $pkg));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_packages_with_search_and_filters(): void
    {
        $response = $this->actingAs($this->admin)->get('/packages?search=Turnamen');
        $response->assertStatus(200);
        $response->assertSee('Paket Turnamen 6 Jam (Semua Konsol)');
        $response->assertDontSee('Paket Reguler 1 Jam PS5');

        $filterResponse = $this->actingAs($this->admin)->get('/packages?console_type=PS3');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Paket Reguler 1 Jam PS3');
        $filterResponse->assertDontSee('Paket Reguler 1 Jam PS5');
    }

    public function test_admin_can_create_new_package(): void
    {
        $response = $this->actingAs($this->admin)->post('/packages', [
            'name' => 'Paket Weekend Special PS5',
            'console_type' => 'PS5',
            'duration_hours' => 4,
            'price' => 50000,
            'hourly_overdue_penalty' => 20000,
            'description' => 'Paket akhir pekan promo.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('packages.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rental_packages', [
            'name' => 'Paket Weekend Special PS5',
            'price' => 50000.00,
            'duration_hours' => 4,
        ]);
    }

    public function test_admin_can_update_package(): void
    {
        $pkg = RentalPackage::where('name', 'Paket Reguler 1 Jam PS5')->first();

        $response = $this->actingAs($this->admin)->put(route('packages.update', $pkg), [
            'name' => 'Paket Reguler 1 Jam PS5 Updated',
            'console_type' => 'PS5',
            'duration_hours' => 1,
            'price' => 18000,
            'hourly_overdue_penalty' => 25000,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('packages.index'));
        $response->assertSessionHas('success');

        $pkg->refresh();
        $this->assertEquals('Paket Reguler 1 Jam PS5 Updated', $pkg->name);
        $this->assertEquals(18000.00, $pkg->price);
    }

    public function test_admin_can_delete_package(): void
    {
        $pkg = RentalPackage::create([
            'name' => 'Paket Hapus',
            'console_type' => 'all',
            'duration_hours' => 1,
            'price' => 5000,
            'hourly_overdue_penalty' => 5000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('packages.destroy', $pkg));

        $response->assertRedirect(route('packages.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('rental_packages', ['id' => $pkg->id]);
    }

    public function test_package_validation_fails_on_invalid_data(): void
    {
        $response = $this->actingAs($this->admin)->post('/packages', [
            'name' => '',
            'duration_hours' => 0,
            'price' => -1000,
            'hourly_overdue_penalty' => -500,
        ]);

        $response->assertSessionHasErrors(['name', 'duration_hours', 'price', 'hourly_overdue_penalty', 'console_type', 'is_active']);
    }
}
