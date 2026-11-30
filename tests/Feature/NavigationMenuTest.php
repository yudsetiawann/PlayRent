<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationMenuTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $cashierUser;
    private User $customerUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->adminUser = User::where('email', 'admin@playrent.test')->firstOrFail();
        $this->cashierUser = User::where('email', 'kasir@playrent.test')->firstOrFail();
        $this->customerUser = User::where('email', 'pelanggan@playrent.test')->firstOrFail();
    }

    /**
     * Admin melihat seluruh menu terorganisir dan tidak melihat menu pelanggan.
     */
    public function test_admin_sees_correct_navigation_menus(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));

        $response->assertOk();
        // Menu tingkat atas & grup dropdown
        $response->assertSee('Dashboard');
        $response->assertSee('Transaksi Rental');
        $response->assertSee('Data Master');
        $response->assertSee('Unit Konsol');
        $response->assertSee('Paket Tarif');
        $response->assertSee('Pelanggan');
        $response->assertSee('Laporan');
        $response->assertSee('Pengaturan');
        $response->assertSee('Manajemen User');
        $response->assertSee('Role & Hak Akses');

        // Tidak boleh melihat menu portal pelanggan
        $response->assertDontSee('Booking Rental');
        $response->assertDontSee('Riwayat Sewa Saya');
    }

    /**
     * Kasir melihat menu yang sesuai hak aksesnya dan tidak melihat menu terlarang.
     */
    public function test_cashier_sees_allowed_menus_and_cannot_see_restricted_menus(): void
    {
        $response = $this->actingAs($this->cashierUser)->get(route('dashboard'));

        $response->assertOk();
        // Menu yang berhak diakses
        $response->assertSee('Dashboard');
        $response->assertSee('Transaksi Rental');
        $response->assertSee('Data Master');
        $response->assertSee('Unit Konsol');
        $response->assertSee('Paket Tarif');
        $response->assertSee('Pelanggan');

        // Menu yang TIDAK boleh diakses oleh kasir
        $response->assertDontSee('Laporan');
        $response->assertDontSee('Pengaturan');
        $response->assertDontSee('Manajemen User');
        $response->assertDontSee('Role & Hak Akses');
        $response->assertDontSee('Booking Rental');
        $response->assertDontSee('Riwayat Sewa Saya');
    }

    /**
     * Pelanggan hanya melihat menu portal pelanggan.
     */
    public function test_customer_sees_customer_portal_menus_only(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard');
        $response->assertSee('Katalog Unit & Tarif');
        $response->assertSee('Booking Rental');
        $response->assertSee('Riwayat Sewa Saya');

        // Pelanggan tidak boleh melihat menu staff
        $response->assertDontSee('Transaksi Rental');
        $response->assertDontSee('Data Master');
        $response->assertDontSee('Laporan');
        $response->assertDontSee('Pengaturan');
        $response->assertDontSee('Manajemen User');
        $response->assertDontSee('Role & Hak Akses');
    }

    /**
     * Tamu (guest) melihat menu katalog publik dan login/daftar.
     */
    public function test_guest_sees_guest_navigation(): void
    {
        $response = $this->get(route('catalog.units'));

        $response->assertOk();
        $response->assertSee('Katalog Unit');
        $response->assertSee('Katalog Paket & Tarif');
        $response->assertSee('Masuk');
        $response->assertSee('Daftar Akun');

        // Tamu tidak melihat menu autentikasi
        $response->assertDontSee('Dashboard');
        $response->assertDontSee('Data Master');
        $response->assertDontSee('Pengaturan');
    }
}
