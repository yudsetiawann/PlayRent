<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreRentalPackageRequest;
use App\Http\Requests\Master\UpdateRentalPackageRequest;
use App\Models\RentalPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RentalPackageController extends Controller
{
    /**
     * Tampilkan daftar paket tarif rental dengan pencarian, filter, dan paginasi.
     */
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->can('packages.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data paket tarif.');

        $query = RentalPackage::query()->orderBy('console_type')->orderBy('duration_hours');

        // Pencarian nama paket atau deskripsi
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter berdasarkan jenis konsol
        if ($type = $request->input('console_type')) {
            $query->filterType($type);
        }

        // Filter berdasarkan status aktif
        if ($request->has('is_active') && $request->input('is_active') !== '') {
            $query->filterStatus($request->input('is_active'));
        }

        $packages = $query->paginate(10)->withQueryString();

        // Statistik ringkasan paket
        $stats = [
            'total' => RentalPackage::count(),
            'active' => RentalPackage::where('is_active', true)->count(),
            'ps5' => RentalPackage::where('console_type', RentalPackage::CONSOLE_PS5)->count(),
            'ps4' => RentalPackage::where('console_type', RentalPackage::CONSOLE_PS4)->count(),
            'ps3' => RentalPackage::where('console_type', RentalPackage::CONSOLE_PS3)->count(),
        ];

        return view('packages.index', compact('packages', 'stats'));
    }

    /**
     * Tampilkan form penambahan paket sewa baru (Khusus Admin).
     */
    public function create(): View
    {
        abort_unless(Auth::user()->can('packages.create'), 403, 'Anda tidak memiliki hak akses untuk menambah paket tarif.');

        return view('packages.create');
    }

    /**
     * Simpan paket sewa baru ke basis data.
     */
    public function store(StoreRentalPackageRequest $request): RedirectResponse
    {
        $package = RentalPackage::create($request->validated());

        return redirect()->route('packages.index')
            ->with('success', "Paket sewa '{$package->name}' berhasil ditambahkan ke dalam sistem.");
    }

    /**
     * Tampilkan detail rincian tarif paket sewa.
     */
    public function show(RentalPackage $package): View
    {
        abort_unless(Auth::user()->can('packages.view'), 403, 'Anda tidak memiliki hak akses untuk melihat detail paket sewa.');

        return view('packages.show', compact('package'));
    }

    /**
     * Tampilkan form edit paket sewa (Khusus Admin).
     */
    public function edit(RentalPackage $package): View
    {
        abort_unless(Auth::user()->can('packages.edit'), 403, 'Anda tidak memiliki hak akses untuk mengedit paket tarif.');

        return view('packages.edit', compact('package'));
    }

    /**
     * Simpan pembaruan data paket sewa.
     */
    public function update(UpdateRentalPackageRequest $request, RentalPackage $package): RedirectResponse
    {
        $package->update($request->validated());

        return redirect()->route('packages.index')
            ->with('success', "Paket sewa '{$package->name}' berhasil diperbarui.");
    }

    /**
     * Hapus paket sewa dari sistem (Khusus Admin).
     */
    public function destroy(RentalPackage $package): RedirectResponse
    {
        abort_unless(Auth::user()->can('packages.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus paket tarif.');

        // Proteksi Integritas Relasi: Paket yang memiliki riwayat transaksi dilarang dihapus
        if ($package->rentals()->exists()) {
            return back()->with('error', "Paket sewa '{$package->name}' tidak dapat dihapus karena memiliki riwayat transaksi sewa.");
        }

        $name = $package->name;
        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', "Paket sewa '{$name}' berhasil dihapus dari sistem.");
    }
}
