<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/users');
        $response->assertRedirect('/login');
    }

    public function test_cashier_is_blocked_with_403_from_user_management(): void
    {
        $response = $this->actingAs($this->kasir)->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_customer_is_blocked_with_403_from_user_management(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_user_list_and_search(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users?search=Kasir');

        $response->assertStatus(200);
        $response->assertSee('Kasir PlayRent');
        $response->assertDontSee('Pelanggan PlayRent');
    }

    public function test_admin_can_create_new_user_with_role(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'Staf Baru',
            'email' => 'staf@playrent.test',
            'phone' => '081234567899',
            'role' => 'kasir',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $newUser = User::where('email', 'staf@playrent.test')->first();
        $this->assertNotNull($newUser);
        $this->assertTrue($newUser->hasRole('kasir'));
        $this->assertTrue($newUser->is_active);
    }

    public function test_admin_can_view_user_detail(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.show', $this->kasir));

        $response->assertStatus(200);
        $response->assertSee($this->kasir->name);
        $response->assertSee($this->kasir->email);
        $response->assertSee('Kasir');
    }

    public function test_admin_can_update_user(): void
    {
        $user = User::factory()->create(['name' => 'Nama Lama']);
        $user->assignRole('pelanggan');

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => 'Nama Diperbarui',
            'email' => $user->email,
            'phone' => '089912345678',
            'role' => 'kasir',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals('Nama Diperbarui', $user->name);
        $this->assertTrue($user->hasRole('kasir'));
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'admin',
            'is_active' => '0',
        ]);

        $response->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $user = User::factory()->create();
        $user->assignRole('pelanggan');

        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
