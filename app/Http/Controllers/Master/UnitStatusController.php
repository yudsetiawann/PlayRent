<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateUnitStatusRequest;
use App\Models\Unit;
use App\Services\UnitStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnitStatusController extends Controller
{
    /**
     * Ubah status cepat unit konsol (Tersedia / Perawatan) oleh Kasir dan Admin.
     */
    public function update(UpdateUnitStatusRequest $request, Unit $unit, UnitStatusService $unitStatusService): RedirectResponse
    {
        abort_unless(Auth::user()->can('units.status.update'), 403, 'Anda tidak memiliki hak akses untuk mengubah status unit.');

        $error = DB::transaction(function () use ($request, $unit, $unitStatusService) {
            $unit = Unit::lockForUpdate()->findOrFail($unit->id);

            // Proteksi: Unit yang sedang digunakan dalam rental aktif tidak boleh diubah statusnya manual
            if ($unit->status === Unit::STATUS_IN_USE) {
                return "Gagal: Unit '{$unit->code}' sedang aktif digunakan dalam rental berjalan.";
            }

            $unit->status = $request->status;
            $unit->save();

            if ($unit->status !== Unit::STATUS_MAINTENANCE) {
                $unitStatusService->sync($unit);
            }

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        $unit->refresh();

        return back()->with('success', "Status unit '{$unit->code}' berhasil diperbarui menjadi '{$unit->status_label}'.");
    }
}
