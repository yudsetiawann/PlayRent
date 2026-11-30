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

        // 1. Pembayaran untuk rental aktif yang lunas
        $activeRental = Rental::where('status', Rental::STATUS_IN_PROGRESS)->first();
        if ($activeRental) {
            $existing = Payment::where('rental_id', $activeRental->id)->first();
            if (! $existing) {
                Payment::create([
                    'payment_code' => Payment::generateCode(),
                    'rental_id' => $activeRental->id,
                    'cashier_id' => $cashier?->id,
                    'amount' => $activeRental->total_amount,
                    'cash_tendered' => $activeRental->total_amount + 10000,
                    'cash_change' => 10000,
                    'payment_method' => Payment::METHOD_CASH,
                    'payment_date' => $activeRental->start_time,
                    'notes' => 'Pembayaran lunas tunai di awal sewa.',
                ]);
            }
        }

        // 2. Pembayaran untuk rental selesai kemarin via Transfer/QRIS
        $completedRental = Rental::where('status', Rental::STATUS_COMPLETED)->first();
        if ($completedRental) {
            $existing = Payment::where('rental_id', $completedRental->id)->first();
            if (! $existing) {
                Payment::create([
                    'payment_code' => Payment::generateCode(),
                    'rental_id' => $completedRental->id,
                    'cashier_id' => $cashier?->id,
                    'amount' => $completedRental->total_amount,
                    'cash_tendered' => null,
                    'cash_change' => 0,
                    'payment_method' => Payment::METHOD_QRIS,
                    'payment_date' => $completedRental->start_time,
                    'reference_number' => 'QRIS-BCA-20261129-99412',
                    'notes' => 'Pembayaran via QRIS BCA di kasir.',
                ]);
            }
        }
    }
}
