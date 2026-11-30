<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan RoleSeeder menghormati environment variable DEMO_USER_PASSWORD
     * sehingga password akun demo dapat dikustomisasi di server produksi.
     */
    public function test_role_seeder_respects_custom_demo_password_env(): void
    {
        putenv('DEMO_USER_PASSWORD=S4feP@ssw0rdPlayRent2026!');

        $seeder = new RoleSeeder();
        $seeder->run();

        $admin = User::where('email', 'admin@playrent.test')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(
            Hash::check('S4feP@ssw0rdPlayRent2026!', $admin->password),
            'Password akun demo harus menghormati DEMO_USER_PASSWORD bila disetel di lingkungan produksi'
        );

        putenv('DEMO_USER_PASSWORD'); // Reset env
    }
}
