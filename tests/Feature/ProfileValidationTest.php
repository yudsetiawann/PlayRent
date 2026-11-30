<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan pesan error validasi update profil disajikan dalam Bahasa Indonesia.
     */
    public function test_profile_update_validation_errors_are_in_indonesian(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('profile.edit'))->patch(route('profile.update'), [
            'name' => '',
            'email' => '',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'name' => 'Nama lengkap pengguna wajib diisi.',
            'email' => 'Alamat email pengguna wajib diisi.',
        ]);
    }
}
