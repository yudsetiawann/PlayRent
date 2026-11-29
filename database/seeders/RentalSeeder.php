<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cashier = User::where('email', 'kasir@playrent.test')->first() ?? User::first();
        $dimas = Customer::where('name', 'Dimas Anggara')->first() ?? Customer::first();
        $rizky = Customer::where('name', 'Rizky Ramadhan')->first() ?? Customer::skip(1)->first() ?? $dimas;
        $kevin = Customer::where('name', 'Kevin Sanjaya')->first() ?? Customer::skip(2)->first() ?? $dimas;

        $ps5Unit1 = Unit::where('code', 'PS5-01')->first() ?? Unit::where('type', 'PS5')->first();
        $ps5Unit2 = Unit::where('code', 'PS5-02')->first() ?? Unit::where('type', 'PS5')->skip(1)->first() ?? $ps5Unit1;
        $ps4Unit1 = Unit::where('code', 'PS4-01')->first() ?? Unit::where('type', 'PS4')->first();

        $pkgPs5_3h = RentalPackage::where('name', 'Paket Mabar 3 Jam PS5')->first() ?? RentalPackage::where('console_type', 'PS5')->first();
        $pkgPs5_1h = RentalPackage::where('name', 'Paket Reguler 1 Jam PS5')->first() ?? RentalPackage::first();
        $pkgPs4_2h = RentalPackage::where('name', 'Paket Seru 2 Jam PS4')->first() ?? RentalPackage::where('console_type', 'PS4')->first() ?? RentalPackage::first();

        if (! $dimas || ! $ps5Unit1 || ! $pkgPs5_3h) {
            return;
        }

        // 1. Transaksi Sedang Bermain (In Progress) di unit PS5-01
        $existingActive = Rental::where('rental_code', 'TRX-'.date('Ymd').'-0001')->first();
        if (! $existingActive) {
            $startTime = now()->subMinutes(45);
            $plannedEnd = (clone $startTime)->addHours($pkgPs5_3h->duration_hours);

            Rental::create([
                'rental_code' => 'TRX-'.date('Ymd').'-0001',
                'customer_id' => $dimas->id,
                'unit_id' => $ps5Unit1->id,
                'package_id' => $pkgPs5_3h->id,
                'cashier_id' => $cashier?->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => $startTime,
                'planned_end_time' => $plannedEnd,
                'package_price' => $pkgPs5_3h->price,
                'total_amount' => $pkgPs5_3h->price,
                'status' => Rental::STATUS_IN_PROGRESS,
                'payment_status' => Rental::PAYMENT_PAID,
                'notes' => 'Main FIFA/FC 24 dengan teman',
            ]);

            $ps5Unit1->update(['status' => Unit::STATUS_IN_USE]);
        }

        // 2. Transaksi Booking Terjadwal (Booked) di unit PS5-02
        if ($ps5Unit2) {
            $existingBooked = Rental::where('rental_code', 'TRX-'.date('Ymd').'-0002')->first();
            if (! $existingBooked) {
                $bookStart = now()->addHours(2);
                $bookEnd = (clone $bookStart)->addHours($pkgPs5_1h->duration_hours);

                Rental::create([
                    'rental_code' => 'TRX-'.date('Ymd').'-0002',
                    'customer_id' => $rizky->id,
                    'unit_id' => $ps5Unit2->id,
                    'package_id' => $pkgPs5_1h->id,
                    'cashier_id' => $cashier?->id,
                    'rental_type' => Rental::TYPE_WALK_IN,
                    'start_time' => $bookStart,
                    'planned_end_time' => $bookEnd,
                    'package_price' => $pkgPs5_1h->price,
                    'total_amount' => $pkgPs5_1h->price,
                    'status' => Rental::STATUS_BOOKED,
                    'payment_status' => Rental::PAYMENT_UNPAID,
                    'notes' => 'Sudah bayar DP via kasir',
                ]);

                $ps5Unit2->update(['status' => Unit::STATUS_BOOKED]);
            }
        }

        // 3. Transaksi Selesai Kemarin (Completed) di unit PS4-01
        if ($ps4Unit1 && $pkgPs4_2h) {
            $yesterday = Carbon::yesterday();
            $existingCompleted = Rental::where('rental_code', 'TRX-'.$yesterday->format('Ymd').'-0001')->first();
            if (! $existingCompleted) {
                $pastStart = (clone $yesterday)->setTime(14, 0);
                $pastEnd = (clone $pastStart)->addHours($pkgPs4_2h->duration_hours);

                Rental::create([
                    'rental_code' => 'TRX-'.$yesterday->format('Ymd').'-0001',
                    'customer_id' => $kevin->id,
                    'unit_id' => $ps4Unit1->id,
                    'package_id' => $pkgPs4_2h->id,
                    'cashier_id' => $cashier?->id,
                    'rental_type' => Rental::TYPE_WALK_IN,
                    'start_time' => $pastStart,
                    'planned_end_time' => $pastEnd,
                    'actual_end_time' => $pastEnd,
                    'package_price' => $pkgPs4_2h->price,
                    'total_amount' => $pkgPs4_2h->price,
                    'status' => Rental::STATUS_COMPLETED,
                    'payment_status' => Rental::PAYMENT_PAID,
                    'notes' => 'Sewa PS4 sepulang sekolah, selesai tepat waktu',
                ]);
            }
        }
    }
}
