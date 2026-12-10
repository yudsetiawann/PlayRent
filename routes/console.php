<?php

use App\Models\Rental;
use App\Models\Unit;
use App\Services\UnitStatusService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rentals:cancel-no-shows', function (UnitStatusService $unitStatusService) {
    $cutoff = now()->subMinutes(30);
    $noShowIds = Rental::where('status', Rental::STATUS_BOOKED)
        ->where('start_time', '<=', $cutoff)
        ->pluck('id');

    $cancelledCount = 0;

    foreach ($noShowIds as $rentalId) {
        DB::transaction(function () use ($rentalId, $cutoff, $unitStatusService, &$cancelledCount) {
            $rentalRef = Rental::find($rentalId);
            if (! $rentalRef) {
                return;
            }

            $unit = Unit::lockForUpdate()->findOrFail($rentalRef->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rentalId);

            if ($rental->status !== Rental::STATUS_BOOKED || $rental->start_time->gt($cutoff)) {
                return;
            }

            $reason = 'Dibatalkan otomatis: pelanggan tidak hadir (no-show > 30 menit).';
            $rental->update([
                'status' => Rental::STATUS_CANCELLED,
                'cancellation_reason' => $reason,
                'actual_end_time' => now(),
            ]);

            $unitStatusService->sync($unit);
            $rental->logStatusChange(Rental::STATUS_BOOKED, Rental::STATUS_CANCELLED, null, $reason);
            $cancelledCount++;
        });
    }

    $this->info("Dibatalkan otomatis {$cancelledCount} booking no-show.");
})->purpose('Batalkan otomatis booking yang tidak dimulai > 30 menit dari jadwal');

Schedule::command('rentals:cancel-no-shows')->everyMinute()->withoutOverlapping();

Artisan::command('units:sync-status', function (UnitStatusService $unitStatusService) {
    $unitIds = Unit::pluck('id');
    foreach ($unitIds as $unitId) {
        DB::transaction(function () use ($unitId, $unitStatusService) {
            $unit = Unit::lockForUpdate()->find($unitId);
            if ($unit) {
                $unitStatusService->sync($unit);
            }
        });
    }

    $this->info('Status seluruh unit telah disinkronkan.');
})->purpose('Sinkronisasi status fisik unit berdasarkan jadwal booking/sewa aktif');

Schedule::command('units:sync-status')->everyMinute()->withoutOverlapping();
