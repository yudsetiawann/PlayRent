<?php

namespace App\Policies;

use App\Models\Rental;
use App\Models\User;

class RentalPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat rincian transaksi rental.
     * Staf (Admin & Kasir) dapat melihat seluruh transaksi.
     * Pelanggan HANYA dapat melihat transaksi miliknya sendiri (Data Isolation).
     */
    public function view(User $user, Rental $rental): bool
    {
        if ($user->hasRole(['admin', 'kasir'])) {
            return true;
        }

        return $rental->customer && $rental->customer->user_id === $user->id;
    }

    /**
     * Menentukan apakah pelanggan dapat membatalkan pesanan booking miliknya.
     */
    public function cancel(User $user, Rental $rental): bool
    {
        if ($user->hasRole(['admin', 'kasir'])) {
            return in_array($rental->status, [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS]);
        }

        // Pelanggan mandiri hanya dapat membatalkan sewa miliknya sendiri yang masih berstatus 'booked'
        return $rental->customer
            && $rental->customer->user_id === $user->id
            && $rental->status === Rental::STATUS_BOOKED;
    }
}
