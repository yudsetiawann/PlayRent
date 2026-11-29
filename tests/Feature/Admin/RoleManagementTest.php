<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::where('email', 'admin@playrent.test')->first();
        $this->kasir = User::where('email', 'kasir@playrent.test')->first();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->first();
    }

    public function test_cashier_is_blocked_from_role_management(): void
    {
        $response = $this->actingAs($this->kasir)->get('/admin/roles');
        $response->assertStatus(403);
    }

    public function test_customer_is_blocked_from_role_management(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/admin/roles');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_roles_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/roles');

        $response->assertStatus(200);
        $response->assertSee('admin');
        $response->assertSee('kasir');
        $response->assertSee('pelanggan');
    }

    public function test_admin_can_create_custom_role_with_permissions(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'teknisi',
            'permissions' => ['units.view', 'units.status.update'],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('success');

        $role = Role::findByName('teknisi');
        $this->assertNotNull($role);
        $this->assertTrue($role->hasPermissionTo('units.view'));
        $this->assertTrue($role->hasPermissionTo('units.status.update'));
        $this->assertFalse($role->hasPermissionTo('users.view'));
    }

    public function test_admin_can_view_role_detail(): void
    {
        $kasirRole = Role::findByName('kasir');

        $response = $this->actingAs($this->admin)->get(route('admin.roles.show', $kasirRole));

        $response->assertStatus(200);
        $response->assertSee('kasir');
        $response->assertSee('rentals.create');
    }

    public function test_admin_can_update_role_permissions(): void
    {
        $role = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);
        $role->syncPermissions(['units.view']);

        $response = $this->actingAs($this->admin)->put(route('admin.roles.update', $role), [
            'name' => 'supervisor',
            'permissions' => ['units.view', 'reports.view', 'reports.export'],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('success');

        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('reports.view'));
        $this->assertTrue($role->hasPermissionTo('reports.export'));
    }

    public function test_admin_cannot_delete_system_default_role(): void
    {
        $adminRole = Role::findByName('admin');

        $response = $this->actingAs($this->admin)->delete(route('admin.roles.destroy', $adminRole));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
    }

    public function test_admin_can_delete_unused_custom_role(): void
    {
        $customRole = Role::create(['name' => 'magang', 'guard_name' => 'web']);

        $response = $this->actingAs($this->admin)->delete(route('admin.roles.destroy', $customRole));

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('roles', ['name' => 'magang']);
    }
}
