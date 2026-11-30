<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cashier = User::where('email', 'kasir@playrent.test')->first() ?? User::first();

        // Cari seluruh rental yang berstatus lunas namun belum memiliki record payment
        $paidRentals = Rental::where('payment_status', Rental::PAYMENT_PAID)
            ->whereDoesntHave('payments')
            ->get();

        $methods = [
            Payment::METHOD_CASH,
            Payment::METHOD_TRANSFER,
            Payment::METHOD_QRIS,
        ];

        foreach ($paidRentals as $index => $rental) {
            $method = $methods[$index % count($methods)];
            $code = 'PAY-'.($rental->start_time ? $rental->start_time->format('Ymd') : date('Ymd')).'-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

            $cashTendered = null;
            $cashChange = 0.00;

            if ($method === Payment::METHOD_CASH) {
                $cashTendered = ceil($rental->total_amount / 10000) * 10000;
                if ($cashTendered < $rental->total_amount) {
                    $cashTendered += 10000;
                }
                $cashChange = $cashTendered - $rental->total_amount;
            }

            $refNumber = match ($method) {
                Payment::METHOD_TRANSFER => 'TRF-BCA-'.rand(100000, 999999),
                Payment::METHOD_QRIS => 'QRIS-GOPAY-'.rand(100000, 999999),
                default => null,
            };

            Payment::create([
                'payment_code' => $code,
                'rental_id' => $rental->id,
                'cashier_id' => $cashier?->id,
                'amount' => $rental->total_amount,
                'cash_tendered' => $cashTendered,
                'cash_change' => $cashChange,
                'payment_method' => $method,
                'payment_date' => $rental->start_time ?: now(),
                'reference_number' => $refNumber,
                'notes' => 'Pembayaran lunas terverifikasi via kasir outlet.',
            ]);
        }
    }
}
