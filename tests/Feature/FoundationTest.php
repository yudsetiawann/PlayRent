<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_application_timezone_and_locale_are_correctly_configured(): void
    {
        $this->assertEquals('Asia/Jakarta', config('app.timezone'));
        $this->assertEquals('id', config('app.locale'));
    }

    public function test_roles_and_permissions_are_seeded(): void
    {
        $this->assertDatabaseHas('roles', ['name' => 'admin', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'kasir', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'pelanggan', 'guard_name' => 'web']);

        $adminRole = Role::findByName('admin');
        $this->assertTrue($adminRole->hasPermissionTo('users.view'));
        $this->assertTrue($adminRole->hasPermissionTo('rentals.create'));

        $kasirRole = Role::findByName('kasir');
        $this->assertTrue($kasirRole->hasPermissionTo('rentals.create'));
        $this->assertFalse($kasirRole->hasPermissionTo('users.view'));

        $pelangganRole = Role::findByName('pelanggan');
        $this->assertTrue($pelangganRole->hasPermissionTo('rentals.create'));
        $this->assertFalse($pelangganRole->hasPermissionTo('users.view'));
    }

    public function test_demo_users_exist_with_assigned_roles(): void
    {
        $admin = User::where('email', 'admin@playrent.test')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->hasRole('admin'));

        $kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->assertNotNull($kasir);
        $this->assertTrue($kasir->hasRole('kasir'));

        $pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
        $this->assertNotNull($pelanggan);
        $this->assertTrue($pelanggan->hasRole('pelanggan'));
    }

    public function test_role_middleware_blocks_unauthorized_user_with_403(): void
    {
        Route::get('/test-admin-only', function () {
            return 'halaman admin';
        })->middleware(['web', 'auth', 'role:admin']);

        $pelanggan = User::where('email', 'pelanggan@playrent.test')->first();

        $response = $this->actingAs($pelanggan)->get('/test-admin-only');

        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@playrent.test')->first();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('PlayRent');
        $response->assertSee('Asia/Jakarta');
    }
}
