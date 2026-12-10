<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->publishDefaultAssets();

        $units = [
            [
                'code' => 'PS5-01',
                'name' => 'PlayStation 5 Disc Edition #1',
                'type' => Unit::TYPE_PS5,
                'serial_number' => 'CFI-1218A-001',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps5-Disc-Edition.png',
                'description' => 'Unit konsol PS5 Disc Edition dengan TV 4K HDR 55 inch dan 2 Controller DualSense.',
            ],
            [
                'code' => 'PS5-02',
                'name' => 'PlayStation 5 Disc Edition #2',
                'type' => Unit::TYPE_PS5,
                'serial_number' => 'CFI-1218A-002',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps5-Disc-Edition.png',
                'description' => 'Unit konsol PS5 Disc Edition ruang VIP dengan sofa empuk dan 2 Controller DualSense.',
            ],
            [
                'code' => 'PS5-03',
                'name' => 'PlayStation 5 Slim Edition #3',
                'type' => Unit::TYPE_PS5,
                'serial_number' => 'CFI-2000B-003',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps5-Slim-Edition.png',
                'description' => 'Unit konsol PS5 Slim Digital dengan akun langganan PS Plus Deluxe aktif.',
            ],
            [
                'code' => 'PS5-04',
                'name' => 'PlayStation 5 Pro VIP Room #4',
                'type' => Unit::TYPE_PS5,
                'serial_number' => 'CFI-7000B-004',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps5-pro.png',
                'description' => 'Unit konsol PlayStation 5 Pro tercanggih dengan grafis ray-tracing mutakhir di ruang VIP.',
            ],
            [
                'code' => 'PS4-01',
                'name' => 'PlayStation 4 Pro 1TB #1',
                'type' => Unit::TYPE_PS4,
                'serial_number' => 'CUH-7218B-011',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps4-pro.png',
                'description' => 'PS4 Pro resolusi 4K dengan 2 controller DualShock 4 dan TV 43 inch.',
            ],
            [
                'code' => 'PS4-02',
                'name' => 'PlayStation 4 Slim 500GB #2',
                'type' => Unit::TYPE_PS4,
                'serial_number' => 'CUH-2218A-012',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps4-slim.png',
                'description' => 'PS4 Slim hemat daya, paket populer untuk main game petualangan & sepak bola.',
            ],
            [
                'code' => 'PS4-03',
                'name' => 'PlayStation 4 Slim 1TB #3',
                'type' => Unit::TYPE_PS4,
                'serial_number' => 'CUH-2218B-013',
                'status' => Unit::STATUS_MAINTENANCE,
                'photo' => 'units/ps4-slim.png',
                'description' => 'Sedang dalam pembersihan kipas pendingin dan penggantian thermal paste berkala.',
            ],
            [
                'code' => 'PS4-04',
                'name' => 'PlayStation 4 Pro 1TB #4',
                'type' => Unit::TYPE_PS4,
                'serial_number' => 'CUH-7218B-014',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps4-pro.png',
                'description' => 'PS4 Pro stasiun reguler ke-4 dengan koleksi game multiplayer lengkap.',
            ],
            [
                'code' => 'PS3-01',
                'name' => 'PlayStation 3 Super Slim #1',
                'type' => Unit::TYPE_PS3,
                'serial_number' => 'CECH-4300C-021',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps3-slim.png',
                'description' => 'PS3 Super Slim paket nostalgia game klasik PS3 lengkap dengan 2 controller.',
            ],
            [
                'code' => 'PS3-02',
                'name' => 'PlayStation 3 Super Slim #2',
                'type' => Unit::TYPE_PS3,
                'serial_number' => 'CECH-4300C-022',
                'status' => Unit::STATUS_AVAILABLE,
                'photo' => 'units/ps3-slim.png',
                'description' => 'PS3 Super Slim stasiun 2 dengan koleksi game balap dan aksi terpopuler.',
            ],
        ];

        foreach ($units as $unitData) {
            Unit::firstOrCreate(['code' => $unitData['code']], $unitData);
        }
    }

    /**
     * Salin aset foto bawaan per model ke storage/app/public/units secara otomatis.
     */
    private function publishDefaultAssets(): void
    {
        $sourceDir = database_path('seeders/assets/units');

        if (! File::isDirectory($sourceDir)) {
            return;
        }

        foreach (File::files($sourceDir) as $file) {
            $targetPath = 'units/' . $file->getFilename();
            Storage::disk('public')->put($targetPath, File::get($file->getPathname()));
        }
    }
}
