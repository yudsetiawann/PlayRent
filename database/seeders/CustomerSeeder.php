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
            [
                'name' => 'Ahmad Fauzi',
                'phone' => '081298761234',
                'identity_type' => 'ktp',
                'identity_number' => '3174051206970001',
                'address' => 'Jl. Salemba Tengah No. 22, Jakarta Pusat',
                'notes' => 'Member turnamen e-Football bulanan.',
            ],
            [
                'name' => 'Bayu Pratama',
                'phone' => '085691234567',
                'identity_type' => 'sim',
                'identity_number' => '960712398456',
                'address' => 'Jl. Rawamangun Muka No. 5, Jakarta Timur',
                'notes' => 'Langganan sewa malam hari di akhir pekan.',
            ],
            [
                'name' => 'Doni Kusuma',
                'phone' => '081389012345',
                'identity_type' => 'ktp',
                'identity_number' => '3276011409960003',
                'address' => 'Jl. Cinere Raya No. 10, Depok',
                'notes' => 'Sering booking konsol PS5 VIP.',
            ],
            [
                'name' => 'Eko Prasetyo',
                'phone' => '087712348901',
                'identity_type' => 'sim',
                'identity_number' => '970223412567',
                'address' => 'Jl. Kelapa Gading Boulevard No. 88, Jakarta Utara',
                'notes' => 'Penggemar game balap Gran Turismo 7.',
            ],
            [
                'name' => 'Fajar Nugraha',
                'phone' => '081809876543',
                'identity_type' => 'kartu_pelajar',
                'identity_number' => 'SMK-2026-112',
                'address' => 'Jl. Bendungan Hilir No. 14, Jakarta Pusat',
                'notes' => 'Pelajar SMK jurusan Rekayasa Perangkat Lunak.',
            ],
            [
                'name' => 'Gilang Ramadhan',
                'phone' => '082134567890',
                'identity_type' => 'ktp',
                'identity_number' => '3175021803990005',
                'address' => 'Jl. Cempaka Putih Barat No. 31, Jakarta Pusat',
                'notes' => 'Suka main game petualangan God of War.',
            ],
            [
                'name' => 'Hendra Saputra',
                'phone' => '083890123456',
                'identity_type' => 'sim',
                'identity_number' => '940819874563',
                'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
                'notes' => 'Pelanggan VIP mingguan.',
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
