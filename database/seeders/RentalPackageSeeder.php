<?php

namespace Database\Seeders;

use App\Models\RentalPackage;
use Illuminate\Database\Seeder;

class RentalPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket Reguler 1 Jam PS5',
                'console_type' => RentalPackage::CONSOLE_PS5,
                'duration_hours' => 1,
                'price' => 15000.00,
                'hourly_overdue_penalty' => 20000.00,
                'description' => 'Sewa santai konsol PS5 per 1 jam. Gratis 2 controller DualSense.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Mabar 3 Jam PS5',
                'console_type' => RentalPackage::CONSOLE_PS5,
                'duration_hours' => 3,
                'price' => 40000.00,
                'hourly_overdue_penalty' => 20000.00,
                'description' => 'Paket hemat main bersama 3 jam non-stop konsol PlayStation 5.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Reguler 1 Jam PS4',
                'console_type' => RentalPackage::CONSOLE_PS4,
                'duration_hours' => 1,
                'price' => 10000.00,
                'hourly_overdue_penalty' => 15000.00,
                'description' => 'Sewa standar konsol PlayStation 4 per jam dengan layar TV 43 inch.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Begadang 5 Jam PS4',
                'console_type' => RentalPackage::CONSOLE_PS4,
                'duration_hours' => 5,
                'price' => 45000.00,
                'hourly_overdue_penalty' => 15000.00,
                'description' => 'Paket panjang 5 jam untuk petualangan game cerita atau turnamen kecil.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Reguler 1 Jam PS3',
                'console_type' => RentalPackage::CONSOLE_PS3,
                'duration_hours' => 1,
                'price' => 7000.00,
                'hourly_overdue_penalty' => 10000.00,
                'description' => 'Sewa murah bernostalgia dengan game-game klasik PS3 terpopuler.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Nostalgia 4 Jam PS3',
                'console_type' => RentalPackage::CONSOLE_PS3,
                'duration_hours' => 4,
                'price' => 25000.00,
                'hourly_overdue_penalty' => 10000.00,
                'description' => 'Puas bernostalgia 4 jam main game PS3 hemat dan seru.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Turnamen 6 Jam (Semua Konsol)',
                'console_type' => RentalPackage::CONSOLE_ALL,
                'duration_hours' => 6,
                'price' => 80000.00,
                'hourly_overdue_penalty' => 25000.00,
                'description' => 'Paket maraton 6 jam dapat digunakan untuk stasiun konsol mana pun.',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            RentalPackage::firstOrCreate(['name' => $pkg['name']], $pkg);
        }
    }
}
