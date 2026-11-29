<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Dimas Anggara',
                'phone' => '081211112222',
                'identity_type' => 'ktp',
                'identity_number' => '3171012304950002',
                'address' => 'Jl. Fatmawati No. 12, Jakarta Selatan',
                'notes' => 'Pelanggan reguler akhir pekan, suka main FIFA/FC 24.',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'phone' => '081322223333',
                'identity_type' => 'sim',
                'identity_number' => '950412345678',
                'address' => 'Jl. Margonda Raya No. 45, Depok',
                'notes' => 'Peminjam langganan PS4 Pro.',
            ],
            [
                'name' => 'Kevin Sanjaya',
                'phone' => '081933334444',
                'identity_type' => 'kartu_pelajar',
                'identity_number' => 'SMA-2026-089',
                'address' => 'Kompleks Griya Asri Blok B3, Tangerang',
                'notes' => 'Pelajar SMA, biasa datang sore hari sepulang sekolah.',
            ],
            [
                'name' => 'Farhan Alamsyah',
                'phone' => '085744445555',
                'identity_type' => 'ktp',
                'identity_number' => '3275011108980004',
                'address' => 'Jl. Ahmad Yani No. 8, Bekasi',
                'notes' => 'Penggemar game RPG dan petualangan di PS5.',
            ],
            [
                'name' => 'Putra Wijaya',
                'phone' => '087855556666',
                'identity_type' => 'sim',
                'identity_number' => '980187654321',
                'address' => 'Jl. Tebet Timur Dalam No. 19, Jakarta Selatan',
                'notes' => 'Sering datang bersama teman kantor.',
            ],
        ];

        foreach ($customers as $data) {
            $exists = Customer::where('phone', $data['phone'])->first();
            if (! $exists) {
                Customer::create(array_merge($data, [
                    'code' => Customer::generateCode(),
                ]));
            }
        }
    }
}
