<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('PERINGATAN: DatabaseSeeder sedang dijalankan di lingkungan produksi.');
            $this->command?->warn('Pastikan data transaksi dan akun demo telah disesuaikan demi keamanan operasional.');
        }

        $this->call([
            RoleSeeder::class,
            UnitSeeder::class,
            RentalPackageSeeder::class,
            CustomerSeeder::class,
            RentalSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
