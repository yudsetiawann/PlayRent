<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Daftar seluruh peran (roles) dengan jumlah pengguna & permissions.
     */
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->can('roles.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data peran.');

        $query = Role::withCount(['users', 'permissions'])->orderBy('name');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->paginate(10)->withQueryString();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Tampilkan form pembuatan peran baru beserta checklist permissions.
     */
    public function create(): View
    {
        abort_unless(Auth::user()->can('roles.create'), 403, 'Anda tidak memiliki hak akses untuk menambah peran.');

        $groupedPermissions = $this->getGroupedPermissions();
        $allPermissions = Permission::orderBy('name')->get();

        return view('admin.roles.create', compact('groupedPermissions', 'allPermissions'));
    }

    /**
     * Simpan peran baru dan hak aksesnya ke basis data.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $role = Role::create([
                'name' => strtolower($request->name),
                'guard_name' => 'web',
            ]);

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }
        });

        return redirect()->route('admin.roles.index')
            ->with('success', "Peran '{$request->name}' berhasil dibuat dengan hak akses yang ditentukan.");
    }

    /**
     * Tampilkan detail peran, permissions yang aktif, dan pengguna terkait.
     */
    public function show(Role $role): View
    {
        abort_unless(Auth::user()->can('roles.view'), 403, 'Anda tidak memiliki hak akses untuk melihat detail peran.');

        $role->load(['permissions', 'users']);
        $groupedPermissions = $this->getGroupedPermissions();

        return view('admin.roles.show', compact('role', 'groupedPermissions'));
    }

    /**
     * Tampilkan form edit peran dan checklist permissions.
     */
    public function edit(Role $role): View
    {
        abort_unless(Auth::user()->can('roles.edit'), 403, 'Anda tidak memiliki hak akses untuk mengedit peran.');

        $groupedPermissions = $this->getGroupedPermissions();
        $allPermissions = Permission::orderBy('name')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'groupedPermissions', 'allPermissions', 'rolePermissions'));
    }

    /**
     * Simpan perubahan peran dan permissions.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        // Proteksi nama peran sistem utama
        $systemRoles = ['admin', 'kasir', 'pelanggan'];
        if (in_array($role->name, $systemRoles) && strtolower($request->name) !== $role->name) {
            return back()->withInput()->with('error', "Nama peran sistem bawaan '{$role->name}' tidak boleh diubah.");
        }

        DB::transaction(function () use ($request, $role, $systemRoles) {
            if (! in_array($role->name, $systemRoles)) {
                $role->name = strtolower($request->name);
                $role->save();
            }

            // Sync permissions
            $permissions = $request->input('permissions', []);

            // Proteksi khusus: Role admin selalu memiliki izin kritis agar sistem tidak terkunci
            if ($role->name === 'admin') {
                $criticalPermissions = ['roles.view', 'roles.edit', 'permissions.manage', 'users.view', 'users.edit'];
                $permissions = array_unique(array_merge($permissions, $criticalPermissions));
            }

            $role->syncPermissions($permissions);
        });

        return redirect()->route('admin.roles.index')
            ->with('success', "Peran '{$role->name}' dan hak aksesnya berhasil diperbarui.");
    }

    /**
     * Hapus peran non-sistem yang tidak memiliki pengguna aktif.
     */
    public function destroy(Role $role): RedirectResponse
    {
        abort_unless(Auth::user()->can('roles.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus peran.');

        // Proteksi 1: Mencegah penghapusan peran sistem bawaan
        $systemRoles = ['admin', 'kasir', 'pelanggan'];
        if (in_array($role->name, $systemRoles)) {
            return back()->with('error', "Peran '{$role->name}' adalah peran sistem utama dan tidak dapat dihapus.");
        }

        // Proteksi 2: Mencegah penghapusan peran yang masih memiliki user aktif
        if ($role->users()->count() > 0) {
            return back()->with('error', "Peran '{$role->name}' tidak dapat dihapus karena masih digunakan oleh {$role->users()->count()} pengguna.");
        }

        $roleName = $role->name;
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', "Peran '{$roleName}' berhasil dihapus dari sistem.");
    }

    /**
     * Definisi pengelompokan permission berdasarkan modul sistem.
     *
     * @return array<string, array<string, string>>
     */
    private function getGroupedPermissions(): array
    {
        return [
            'Manajemen Pengguna (User)' => [
                'users.view' => 'Melihat daftar dan detail pengguna',
                'users.create' => 'Menambah pengguna baru',
                'users.edit' => 'Mengubah data pengguna',
                'users.delete' => 'Menghapus pengguna',
            ],
            'Peran & Hak Akses (RBAC)' => [
                'roles.view' => 'Melihat daftar peran (roles)',
                'roles.create' => 'Membuat peran baru',
                'roles.edit' => 'Mengubah peran dan hak akses',
                'roles.delete' => 'Menghapus peran',
                'permissions.manage' => 'Mengelola checklist hak akses per peran via UI',
            ],
            'Master Unit Konsol' => [
                'units.view' => 'Melihat katalog unit PlayStation',
                'units.create' => 'Menambah unit konsol baru',
                'units.edit' => 'Mengubah data unit konsol',
                'units.delete' => 'Menghapus unit konsol',
                'units.status.update' => 'Mengubah status pemeliharaan unit',
            ],
            'Master Paket & Tarif' => [
                'packages.view' => 'Melihat daftar paket tarif sewa',
                'packages.create' => 'Menambah paket tarif sewa baru',
                'packages.edit' => 'Mengubah tarif dan durasi sewa',
                'packages.delete' => 'Menghapus paket sewa',
            ],
            'Master Game' => [
                'games.view' => 'Melihat daftar game terpasang',
                'games.manage' => 'Mengelola game dan relasi konsol',
            ],
            'Data Pelanggan' => [
                'customers.view' => 'Melihat daftar dan detail pelanggan',
                'customers.create' => 'Mendaftarkan pelanggan walk-in',
                'customers.edit' => 'Mengubah data kontak pelanggan',
                'customers.delete' => 'Menghapus data pelanggan',
            ],
            'Transaksi Rental & Operasional' => [
                'rentals.view' => 'Melihat seluruh transaksi rental',
                'rentals.create' => 'Membuat transaksi sewa baru / booking',
                'rentals.start' => 'Memulai sesi sewa konsol',
                'rentals.finish' => 'Menyelesaikan sewa & hitung denda',
                'rentals.extend' => 'Memperpanjang durasi jam sewa',
                'rentals.cancel' => 'Membatalkan jadwal rental',
                'rentals.delete' => 'Menghapus data draft transaksi',
            ],
            'Pembayaran & Struk' => [
                'payments.view' => 'Melihat riwayat pembayaran kasir',
                'payments.create' => 'Menerima & menginput pembayaran',
                'payments.receipt' => 'Mengunduh / mencetak struk transaksi PDF',
            ],
            'Dashboard' => [
                'dashboard.admin' => 'Mengakses dashboard manajerial admin',
                'dashboard.cashier' => 'Mengakses dashboard operasional kasir',
                'dashboard.customer' => 'Mengakses dashboard portal pelanggan',
            ],
            'Laporan Keuangan & Ekspor' => [
                'reports.view' => 'Melihat laporan transaksi & rekap omzet',
                'reports.export' => 'Mengekspor laporan ke file PDF / Excel',
            ],
        ];
    }
}
