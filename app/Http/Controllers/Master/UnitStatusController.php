<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateUnitStatusRequest;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class UnitStatusController extends Controller
{
    /**
     * Ubah status cepat unit konsol (Tersedia / Perawatan) oleh Kasir dan Admin.
     */
    public function update(UpdateUnitStatusRequest $request, Unit $unit): RedirectResponse
    {
        abort_unless(Auth::user()->can('units.status.update'), 403, 'Anda tidak memiliki hak akses untuk mengubah status unit.');

        // Proteksi: Unit yang sedang digunakan dalam rental aktif tidak boleh diubah statusnya manual
        if ($unit->status === Unit::STATUS_IN_USE) {
            return back()->with('error', "Gagal: Unit '{$unit->code}' sedang aktif digunakan dalam rental berjalan.");
        }

        $oldStatusLabel = $unit->status_label;
        $unit->status = $request->status;
        $unit->save();

        return back()->with('success', "Status unit '{$unit->code}' berhasil diubah dari '{$oldStatusLabel}' menjadi '{$unit->status_label}'.");
    }
}
