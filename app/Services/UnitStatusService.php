<?php

namespace App\Services;

use App\Models\Rental;
use App\Models\Unit;

class UnitStatusService
{
    public const BOOKING_LOOKAHEAD_MINUTES = 30;

    /**
     * Sinkronisasi status fisik unit secara terpusat berdasarkan transaksi aktif:
     * 1. Status maintenance tidak pernah ditimpa otomatis.
     * 2. Jika ada transaksi in_progress -> in_use.
     * 3. Jika ada transaksi booked yang dimulai dalam 30 menit ke depan -> booked.
     * 4. Selain itu -> available.
     */
    public function sync(Unit $unit): void
    {
        if ($unit->status === Unit::STATUS_MAINTENANCE) {
            return;
        }

        $hasInProgress = Rental::where('unit_id', $unit->id)
            ->where('status', Rental::STATUS_IN_PROGRESS)
            ->exists();

        if ($hasInProgress) {
            $newStatus = Unit::STATUS_IN_USE;
        } else {
            $lookaheadLimit = now()->addMinutes(self::BOOKING_LOOKAHEAD_MINUTES);
            $hasNearBooking = Rental::where('unit_id', $unit->id)
                ->where('status', Rental::STATUS_BOOKED)
                ->where('start_time', '<=', $lookaheadLimit)
                ->exists();

            $newStatus = $hasNearBooking ? Unit::STATUS_BOOKED : Unit::STATUS_AVAILABLE;
        }

        if ($unit->status !== $newStatus) {
            $unit->update(['status' => $newStatus]);
        }
    }
}
