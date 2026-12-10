<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\RentalPackageSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UiSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $kasir;
    protected User $pelanggan;
    protected Unit $unit;
    protected RentalPackage $package;
    protected Customer $customer;
    protected Rental $rental;
    protected Rental $customerRental;
    protected Role $role;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            UnitSeeder::class,
            RentalPackageSeeder::class,
            CustomerSeeder::class,
            RentalSeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->kasir = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
        $this->unit = Unit::firstOrFail();
        $this->package = RentalPackage::firstOrFail();
        $this->customer = Customer::where('user_id', $this->pelanggan->id)->firstOrFail();
        $this->rental = Rental::firstOrFail();
        $this->customerRental = Rental::where('customer_id', $this->customer->id)->first()
            ?? Rental::create([
                'rental_code' => 'TRX-SMOKE-001',
                'customer_id' => $this->customer->id,
                'unit_id' => $this->unit->id,
                'rental_package_id' => $this->package->id,
                'rental_type' => 'booking',
                'status' => 'booked',
                'start_time' => now()->addHour(),
                'planned_end_time' => now()->addHours(2),
                'package_price' => $this->package->price,
                'total_amount' => $this->package->price,
                'payment_status' => 'unpaid',
            ]);
        $this->role = Role::where('name', 'kasir')->firstOrFail();
    }

    public function test_public_and_guest_auth_routes_render_dark_theme_without_errors(): void
    {
        $publicUrls = [
            '/',
            '/katalog/unit',
            '/katalog/paket',
            '/login',
            '/register',
            '/forgot-password',
        ];

        foreach ($publicUrls as $url) {
            $res = $this->get($url);
            $res->assertStatus(200);
            $res->assertSee('theme-dark', false);
        }
    }

    public function test_customer_routes_render_dark_theme_and_customer_layout(): void
    {
        $allowedUrls = [
            '/dashboard',
            '/profile',
            '/katalog/unit',
            '/katalog/paket',
            '/pelanggan/booking/baru',
            '/pelanggan/riwayat-sewa',
            '/pelanggan/riwayat-sewa/' . $this->customerRental->id,
        ];

        foreach ($allowedUrls as $url) {
            $res = $this->actingAs($this->pelanggan)->get($url);
            $res->assertStatus(200);
            $res->assertSee('theme-dark', false);
            $res->assertDontSee('Staff Console', false);
        }

        // Staff-only routes must be forbidden for pelanggan
        foreach (['/units', '/rentals', '/admin/users', '/admin/reports'] as $forbiddenUrl) {
            $this->actingAs($this->pelanggan)->get($forbiddenUrl)->assertStatus(403);
        }
    }

    public function test_cashier_routes_render_light_staff_theme_and_sidebar(): void
    {
        $allowedUrls = [
            '/dashboard',
            '/profile',
            '/units',
            '/units/' . $this->unit->id,
            '/packages',
            '/packages/' . $this->package->id,
            '/customers',
            '/customers/create',
            '/customers/' . $this->customer->id,
            '/customers/' . $this->customer->id . '/edit',
            '/rentals',
            '/rentals/create',
            '/rentals/' . $this->rental->id,
        ];

        foreach ($allowedUrls as $url) {
            $res = $this->actingAs($this->kasir)->get($url);
            $res->assertStatus(200);
            $res->assertSee('Staff Console', false);
            $res->assertDontSee('class="theme-dark"', false);
        }

        // Admin-only routes must be forbidden for kasir
        foreach (['/admin/users', '/admin/roles', '/admin/reports'] as $forbiddenUrl) {
            $this->actingAs($this->kasir)->get($forbiddenUrl)->assertStatus(403);
        }
    }

    public function test_admin_routes_render_light_staff_theme_and_sidebar(): void
    {
        $allowedUrls = [
            '/dashboard',
            '/profile',
            '/units',
            '/units/create',
            '/units/' . $this->unit->id,
            '/units/' . $this->unit->id . '/edit',
            '/packages',
            '/packages/create',
            '/packages/' . $this->package->id,
            '/packages/' . $this->package->id . '/edit',
            '/customers',
            '/customers/create',
            '/customers/' . $this->customer->id,
            '/customers/' . $this->customer->id . '/edit',
            '/rentals',
            '/rentals/create',
            '/rentals/' . $this->rental->id,
            '/admin/users',
            '/admin/users/create',
            '/admin/users/' . $this->kasir->id,
            '/admin/users/' . $this->kasir->id . '/edit',
            '/admin/roles',
            '/admin/roles/create',
            '/admin/roles/' . $this->role->id,
            '/admin/roles/' . $this->role->id . '/edit',
            '/admin/reports',
        ];

        foreach ($allowedUrls as $url) {
            $res = $this->actingAs($this->admin)->get($url);
            $res->assertStatus(200);
            $res->assertSee('Staff Console', false);
            $res->assertDontSee('class="theme-dark"', false);
        }
    }
}
