<?php

namespace App\Services;

use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class RentalScheduleService
{
    /**
     * Memeriksa apakah terjadi bentrok jadwal (schedule collision) pada suatu unit PlayStation.
     *
     * LOGIKA MATEMATIS PENCEGAHAN BENTROK JADWAL:
     * Dua rentang waktu [S1, E1] dan [S2, E2] dikatakan saling beririsan (overlap) jika dan hanya jika:
     *   (S1 < E2) DAN (E1 > S2)
     *
     * Di mana:
     * - S1 = start_time jadwal yang sudah ada di database
     * - E1 = planned_end_time jadwal yang sudah ada di database
     * - S2 = $requestedStartTime (waktu mulai sewa yang diminta)
     * - E2 = $requestedEndTime (waktu selesai sewa yang diminta)
     *
     * Transaksi yang dicek HANYA yang berstatus 'booked' (dipesan) atau 'in_progress' (sedang bermain).
     * Transaksi berstatus 'completed' (selesai) dan 'cancelled' (batal) diabaikan.
     *
     * @param  int  $unitId  ID unit PlayStation yang akan disewa
     * @param  Carbon|string  $startTime  Waktu mulai sewa
     * @param  Carbon|string  $endTime  Waktu selesai sewa
     * @param  int|null  $excludeRentalId  ID rental yang dikecualikan (digunakan saat edit/perpanjang sewa)
     * @return bool True jika ada jadwal bentrok, False jika jadwal aman/tersedia
     */
    public function hasCollision(int $unitId, Carbon|string $startTime, Carbon|string $endTime, ?int $excludeRentalId = null): bool
    {
        return $this->buildCollisionQuery($unitId, $startTime, $endTime, $excludeRentalId)->exists();
    }

    /**
     * Mengambil record transaksi sewa yang bertabrakan jadwalnya (jika ada).
     * Berguna untuk menampilkan pesan kesalahan yang ramah dan informatif kepada kasir/pelanggan.
     */
    public function findConflictingRental(int $unitId, Carbon|string $startTime, Carbon|string $endTime, ?int $excludeRentalId = null): ?Rental
    {
        return $this->buildCollisionQuery($unitId, $startTime, $endTime, $excludeRentalId)
            ->with(['customer', 'unit'])
            ->first();
    }

    /**
     * Query builder internal untuk mendeteksi bentrok jadwal.
     */
    protected function buildCollisionQuery(int $unitId, Carbon|string $startTime, Carbon|string $endTime, ?int $excludeRentalId = null): Builder
    {
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);
        $now = now();

        $query = Rental::query()
            ->where('unit_id', $unitId)
            ->whereIn('status', [Rental::STATUS_BOOKED, Rental::STATUS_IN_PROGRESS])
            ->where('start_time', '<', $end)
            ->where(function (Builder $q) use ($start, $now) {
                // Untuk sesi in_progress yang melewati planned_end_time, akhir efektif = max(planned_end_time, now())
                $q->where('planned_end_time', '>', $start);
                if ($now->gte($start)) {
                    $q->orWhere('status', Rental::STATUS_IN_PROGRESS);
                }
            });

        if ($excludeRentalId) {
            $query->where('id', '!=', $excludeRentalId);
        }

        return $query;
    }
}
