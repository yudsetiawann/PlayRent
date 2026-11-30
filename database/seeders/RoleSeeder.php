<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Daftar seluruh permission berdasarkan matriks RBAC
        $permissions = [
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Role & Permission Management (RBAC)
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'permissions.manage',

            // Master Unit Konsol
            'units.view',
            'units.create',
            'units.edit',
            'units.delete',
            'units.status.update',

            // Master Paket & Tarif
            'packages.view',
            'packages.create',
            'packages.edit',
            'packages.delete',

            // Master Game (Opsional)
            'games.view',
            'games.manage',

            // Data Pelanggan
            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',

            // Transaksi Rental & Operasional
            'rentals.view',
            'rentals.create',
            'rentals.start',
            'rentals.finish',
            'rentals.extend',
            'rentals.cancel',
            'rentals.delete',

            // Pembayaran & Struk
            'payments.view',
            'payments.create',
            'payments.receipt',

            // Dashboard
            'dashboard.admin',
            'dashboard.cashier',
            'dashboard.customer',

            // Laporan & Ekspor
            'reports.view',
            'reports.export',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        // 2. Buat Role
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        $pelangganRole = Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

        // 3. Assign Permissions ke masing-masing Role
        // Admin: Semua permissions
        $adminRole->syncPermissions(Permission::all());

        // Kasir: Operasional harian, transaksi, bayar, pelanggan, unit status
        $kasirRole->syncPermissions([
            'units.view',
            'units.status.update',
            'packages.view',
            'games.view',
            'customers.view',
            'customers.create',
            'customers.edit',
            'rentals.view',
            'rentals.create',
            'rentals.start',
            'rentals.finish',
            'rentals.extend',
            'rentals.cancel',
            'payments.view',
            'payments.create',
            'payments.receipt',
            'dashboard.cashier',
        ]);

        // Pelanggan: Booking mandiri, riwayat sewa sendiri, cetak struk sendiri
        $pelangganRole->syncPermissions([
            'rentals.view',
            'rentals.create',
            'rentals.cancel',
            'payments.receipt',
            'dashboard.customer',
        ]);

        // 4. Buat Akun Demo untuk 3 Role
        $demoPassword = env('DEMO_USER_PASSWORD', 'password');
        if (app()->environment('production') && $demoPassword === 'password') {
            $this->command?->warn('PERINGATAN KEAMANAN: Password demo menggunakan nilai standar "password". Disarankan mengatur DEMO_USER_PASSWORD di .env hosting produksi.');
        }

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@playrent.test'],
            [
                'name' => 'Administrator PlayRent',
                'phone' => '081234567890',
                'password' => Hash::make($demoPassword),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles([$adminRole]);

        $kasirUser = User::firstOrCreate(
            ['email' => 'kasir@playrent.test'],
            [
                'name' => 'Kasir PlayRent',
                'phone' => '081234567891',
                'password' => Hash::make($demoPassword),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $kasirUser->syncRoles([$kasirRole]);

        $pelangganUser = User::firstOrCreate(
            ['email' => 'pelanggan@playrent.test'],
            [
                'name' => 'Pelanggan PlayRent',
                'phone' => '081234567892',
                'password' => Hash::make($demoPassword),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $pelangganUser->syncRoles([$pelangganRole]);

        Customer::firstOrCreate(
            ['user_id' => $pelangganUser->id],
            [
                'code' => Customer::generateCode(),
                'name' => $pelangganUser->name,
                'phone' => $pelangganUser->phone,
                'identity_number' => '3201010101010001',
                'identity_type' => 'ktp',
                'address' => 'Jl. Pelanggan Setia No. 10, Jakarta Selatan',
            ]
        );
    }
}
