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
        $customers = Customer::all();
        $units = Unit::all();
        $packages = RentalPackage::all();

        if ($customers->isEmpty() || $units->isEmpty() || $packages->isEmpty()) {
            return;
        }

        // 1. Data Historis Selesai (Completed) selama 7 hari terakhir
        for ($day = 6; $day >= 1; $day--) {
            $date = Carbon::today()->subDays($day);

            // Buat 2-3 transaksi per hari
            for ($seq = 1; $seq <= 3; $seq++) {
                $rentalCode = 'TRX-'.$date->format('Ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

                if (Rental::where('rental_code', $rentalCode)->exists()) {
                    continue;
                }

                $customer = $customers->random();
                $package = $packages->random();
                $compatibleUnits = $units->filter(fn ($u) => $package->console_type === 'ALL' || $package->console_type === $u->type);
                $unit = $compatibleUnits->isNotEmpty() ? $compatibleUnits->random() : $units->first();

                $hour = 10 + ($seq * 3);
                $start = (clone $date)->setTime($hour, 0);
                $plannedEnd = (clone $start)->addHours($package->duration_hours);

                // 20% kemungkinan ada denda keterlambatan (telat 25 menit -> denda resmi 1 jam)
                $hasPenalty = ($seq === 2);
                $overdueMinutes = $hasPenalty ? 25 : 0;
                $penaltyAmount = $hasPenalty ? (float) $package->hourly_overdue_penalty : 0.00;
                $actualEnd = (clone $plannedEnd)->addMinutes($overdueMinutes);

                $totalAmount = (float) $package->price + $penaltyAmount;

                Rental::create([
                    'rental_code' => $rentalCode,
                    'customer_id' => $customer->id,
                    'unit_id' => $unit->id,
                    'package_id' => $package->id,
                    'cashier_id' => $cashier?->id,
                    'rental_type' => Rental::TYPE_WALK_IN,
                    'start_time' => $start,
                    'started_at' => $start,
                    'planned_end_time' => $plannedEnd,
                    'actual_end_time' => $actualEnd,
                    'package_price' => $package->price,
                    'discount' => 0.00,
                    'overdue_minutes' => $overdueMinutes,
                    'penalty_fee' => $penaltyAmount,
                    'total_amount' => $totalAmount,
                    'status' => Rental::STATUS_COMPLETED,
                    'payment_status' => Rental::PAYMENT_PAID,
                    'notes' => $hasPenalty ? 'Selesai melewati batas waktu (25 menit), dikenakan denda resmi 1 jam.' : 'Sesi bermain selesai tepat waktu.',
                ]);
            }
        }

        // 2. Transaksi Hari Ini: 1 Selesai di Pagi Hari
        $todayCode1 = 'TRX-'.date('Ymd').'-0001';
        if (! Rental::where('rental_code', $todayCode1)->exists()) {
            $cust = $customers->first();
            $pkg = $packages->where('console_type', 'PS5')->first() ?? $packages->first();
            $u = $units->where('type', 'PS5')->first() ?? $units->first();

            $start = Carbon::today()->setTime(9, 0);
            $end = (clone $start)->addHours($pkg->duration_hours);

            Rental::create([
                'rental_code' => $todayCode1,
                'customer_id' => $cust->id,
                'unit_id' => $u->id,
                'package_id' => $pkg->id,
                'cashier_id' => $cashier?->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => $start,
                'planned_end_time' => $end,
                'actual_end_time' => $end,
                'package_price' => $pkg->price,
                'total_amount' => $pkg->price,
                'status' => Rental::STATUS_COMPLETED,
                'payment_status' => Rental::PAYMENT_PAID,
                'notes' => 'Sesi pagi hari selesai lancar.',
            ]);
        }

        // 3. Transaksi Hari Ini: 2 Sesi Sedang Berjalan (In Progress)
        $inProgressUnit1 = $units->where('code', 'PS5-01')->first() ?? $units->first();
        $inProgressUnit2 = $units->where('code', 'PS4-01')->first() ?? $units->skip(1)->first();

        $todayCode2 = 'TRX-'.date('Ymd').'-0002';
        if ($inProgressUnit1 && ! Rental::where('rental_code', $todayCode2)->exists()) {
            $pkg = $packages->where('console_type', 'PS5')->skip(1)->first() ?? $packages->first();
            $cust = $customers->skip(1)->first() ?? $customers->first();

            $start = now()->subMinutes(30);
            $plannedEnd = (clone $start)->addHours($pkg->duration_hours);

            Rental::create([
                'rental_code' => $todayCode2,
                'customer_id' => $cust->id,
                'unit_id' => $inProgressUnit1->id,
                'package_id' => $pkg->id,
                'cashier_id' => $cashier?->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => $start,
                'planned_end_time' => $plannedEnd,
                'package_price' => $pkg->price,
                'total_amount' => $pkg->price,
                'status' => Rental::STATUS_IN_PROGRESS,
                'payment_status' => Rental::PAYMENT_PAID,
                'notes' => 'Main bareng teman di ruang VIP 1.',
            ]);

            $inProgressUnit1->update(['status' => Unit::STATUS_IN_USE]);
        }

        $todayCode3 = 'TRX-'.date('Ymd').'-0003';
        if ($inProgressUnit2 && ! Rental::where('rental_code', $todayCode3)->exists()) {
            $pkg = $packages->where('console_type', 'PS4')->first() ?? $packages->first();
            $cust = $customers->skip(2)->first() ?? $customers->first();

            $start = now()->subMinutes(15);
            $plannedEnd = (clone $start)->addHours($pkg->duration_hours);

            Rental::create([
                'rental_code' => $todayCode3,
                'customer_id' => $cust->id,
                'unit_id' => $inProgressUnit2->id,
                'package_id' => $pkg->id,
                'cashier_id' => $cashier?->id,
                'rental_type' => Rental::TYPE_WALK_IN,
                'start_time' => $start,
                'planned_end_time' => $plannedEnd,
                'package_price' => $pkg->price,
                'total_amount' => $pkg->price,
                'status' => Rental::STATUS_IN_PROGRESS,
                'payment_status' => Rental::PAYMENT_UNPAID,
                'notes' => 'Bayar saat selesai bermain.',
            ]);

            $inProgressUnit2->update(['status' => Unit::STATUS_IN_USE]);
        }

        // 4. Transaksi Hari Ini: 2 Booking Menunggu Waktu Main (Booked)
        $bookedUnit1 = $units->where('code', 'PS5-02')->first() ?? $units->skip(2)->first();
        $todayCode4 = 'TRX-'.date('Ymd').'-0004';

        if ($bookedUnit1 && ! Rental::where('rental_code', $todayCode4)->exists()) {
            $pkg = $packages->where('console_type', 'PS5')->first() ?? $packages->first();
            $cust = $customers->skip(3)->first() ?? $customers->first();

            $start = now()->addHours(2);
            $plannedEnd = (clone $start)->addHours($pkg->duration_hours);

            Rental::create([
                'rental_code' => $todayCode4,
                'customer_id' => $cust->id,
                'unit_id' => $bookedUnit1->id,
                'package_id' => $pkg->id,
                'cashier_id' => null,
                'rental_type' => Rental::TYPE_BOOKING,
                'start_time' => $start,
                'planned_end_time' => $plannedEnd,
                'package_price' => $pkg->price,
                'total_amount' => $pkg->price,
                'status' => Rental::STATUS_BOOKED,
                'payment_status' => Rental::PAYMENT_UNPAID,
                'notes' => 'Booking mandiri online oleh pelanggan.',
            ]);

            $bookedUnit1->update(['status' => Unit::STATUS_BOOKED]);
        }

        // 5. Transaksi Dibatalkan (Cancelled)
        $cancelCode = 'TRX-'.date('Ymd').'-0005';
        if (! Rental::where('rental_code', $cancelCode)->exists()) {
            $cust = $customers->skip(4)->first() ?? $customers->first();
            $pkg = $packages->first();
            $u = $units->where('code', 'PS3-01')->first() ?? $units->first();

            $start = Carbon::today()->setTime(11, 0);
            $plannedEnd = (clone $start)->addHours($pkg->duration_hours);

            Rental::create([
                'rental_code' => $cancelCode,
                'customer_id' => $cust->id,
                'unit_id' => $u->id,
                'package_id' => $pkg->id,
                'cashier_id' => null,
                'rental_type' => Rental::TYPE_BOOKING,
                'start_time' => $start,
                'planned_end_time' => $plannedEnd,
                'actual_end_time' => Carbon::today()->setTime(10, 30),
                'package_price' => $pkg->price,
                'total_amount' => $pkg->price,
                'status' => Rental::STATUS_CANCELLED,
                'payment_status' => Rental::PAYMENT_UNPAID,
                'cancellation_reason' => 'Ada keperluan mendadak di kampus sehingga batal main.',
            ]);
        }
    }
}
