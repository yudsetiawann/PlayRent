<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordToggleUiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->pelanggan = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
    }

    public function test_login_page_has_password_toggle_and_field_name(): void
    {
        $res = $this->get('/login');
        $res->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('type="password"', false);
    }

    public function test_register_page_has_password_toggles_and_field_names(): void
    {
        $res = $this->get('/register');
        $res->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_reset_password_page_has_password_toggles_and_field_names(): void
    {
        $token = Password::createToken($this->pelanggan);
        $res = $this->get('/reset-password/' . $token . '?email=' . urlencode($this->pelanggan->email));
        $res->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_confirm_password_page_has_password_toggle_and_field_name(): void
    {
        $res = $this->actingAs($this->pelanggan)->get('/confirm-password');
        $res->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false);
    }

    public function test_profile_edit_page_has_password_toggles_for_update_and_delete(): void
    {
        $res = $this->actingAs($this->pelanggan)->get('/profile');
        $res->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_admin_user_create_and_edit_pages_have_password_toggles(): void
    {
        $this->actingAs($this->admin)->get('/admin/users/create')
            ->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);

        $this->actingAs($this->admin)->get('/admin/users/' . $this->pelanggan->id . '/edit')
            ->assertStatus(200)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }
}
