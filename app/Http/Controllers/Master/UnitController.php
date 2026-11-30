<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreUnitRequest;
use App\Http\Requests\Master\UpdateUnitRequest;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UnitController extends Controller
{
    /**
     * Tampilkan daftar unit konsol PlayStation dengan fitur pencarian, filter, dan paginasi.
     */
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->can('units.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data unit konsol.');

        $query = Unit::query()->latest();

        // Pencarian berdasarkan kode, nama, atau serial number
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter berdasarkan Tipe Konsol (PS3, PS4, PS5)
        if ($type = $request->input('type')) {
            $query->filterType($type);
        }

        // Filter berdasarkan Status Ketersediaan
        if ($status = $request->input('status')) {
            $query->filterStatus($status);
        }

        $units = $query->paginate(9)->withQueryString();

        // Statistik ringkasan unit
        $stats = [
            'total' => Unit::count(),
            'available' => Unit::where('status', Unit::STATUS_AVAILABLE)->count(),
            'in_use' => Unit::where('status', Unit::STATUS_IN_USE)->count(),
            'booked' => Unit::where('status', Unit::STATUS_BOOKED)->count(),
            'maintenance' => Unit::where('status', Unit::STATUS_MAINTENANCE)->count(),
        ];

        return view('units.index', compact('units', 'stats'));
    }

    /**
     * Tampilkan form penambahan unit konsol baru (Khusus Admin).
     */
    public function create(): View
    {
        abort_unless(Auth::user()->can('units.create'), 403, 'Anda tidak memiliki hak akses untuk menambah unit konsol.');

        return view('units.create');
    }

    /**
     * Simpan unit konsol baru ke basis data.
     */
    public function store(StoreUnitRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            // Penanganan upload foto konsol
            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('units', 'public');
            }

            Unit::create($data);
        });

        return redirect()->route('units.index')
            ->with('success', "Unit konsol '{$request->code} - {$request->name}' berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail spesifikasi unit konsol.
     */
    public function show(Unit $unit): View
    {
        abort_unless(Auth::user()->can('units.view'), 403, 'Anda tidak memiliki hak akses untuk melihat detail unit.');

        return view('units.show', compact('unit'));
    }

    /**
     * Tampilkan form edit unit konsol (Khusus Admin).
     */
    public function edit(Unit $unit): View
    {
        abort_unless(Auth::user()->can('units.edit'), 403, 'Anda tidak memiliki hak akses untuk mengedit unit konsol.');

        return view('units.edit', compact('unit'));
    }

    /**
     * Simpan pembaruan data unit konsol.
     */
    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        DB::transaction(function () use ($request, $unit) {
            $data = $request->validated();

            // Penanganan hapus foto lama jika dicentang
            if ($request->boolean('remove_photo') && $unit->photo) {
                $this->deleteUnusedPhoto($unit->photo, $unit->id);
                $data['photo'] = null;
            }

            // Penanganan upload foto baru pengganti
            if ($request->hasFile('photo')) {
                $this->deleteUnusedPhoto($unit->photo, $unit->id);
                $data['photo'] = $request->file('photo')->store('units', 'public');
            }

            $unit->update($data);
        });

        return redirect()->route('units.index')
            ->with('success', "Data unit konsol '{$unit->code}' berhasil diperbarui.");
    }

    /**
     * Hapus unit konsol dari sistem (Khusus Admin).
     */
    public function destroy(Unit $unit): RedirectResponse
    {
        abort_unless(Auth::user()->can('units.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus unit konsol.');

        // Proteksi Aturan Bisnis: Unit yang sedang aktif disewa atau dipesan dilarang dihapus
        if (in_array($unit->status, [Unit::STATUS_IN_USE, Unit::STATUS_BOOKED])) {
            return back()->with('error', "Unit '{$unit->code}' sedang aktif ({$unit->status_label}) dan tidak dapat dihapus.");
        }

        // Proteksi Integritas Relasi: Unit yang memiliki riwayat transaksi dilarang dihapus
        if ($unit->rentals()->exists()) {
            return back()->with('error', "Unit konsol '{$unit->code}' tidak dapat dihapus karena memiliki riwayat transaksi sewa.");
        }

        // Hapus file foto dari penyimpanan jika tidak dipakai unit lain
        $this->deleteUnusedPhoto($unit->photo, $unit->id);

        $code = $unit->code;
        $unit->delete();

        return redirect()->route('units.index')
            ->with('success', "Unit konsol '{$code}' berhasil dihapus dari sistem.");
    }

    /**
     * Hapus file foto dari disk public hanya jika tidak lagi dipakai oleh unit lain.
     */
    private function deleteUnusedPhoto(?string $photoPath, int $excludeUnitId): void
    {
        if (! $photoPath) {
            return;
        }

        $stillUsedByOthers = Unit::where('id', '!=', $excludeUnitId)
            ->where('photo', $photoPath)
            ->exists();

        if (! $stillUsedByOthers && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }
    }
}
