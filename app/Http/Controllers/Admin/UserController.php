<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna dengan filter pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        // Otorisasi melalui Spatie Permission
        abort_unless(Auth::user()->can('users.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data pengguna.');

        $query = User::with('roles', 'customer')->latest();

        // Fitur Pencarian berdasarkan Nama, Email, atau Nomor HP
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan Peran (Role)
        if ($roleFilter = $request->input('role')) {
            $query->role($roleFilter);
        }

        // Filter berdasarkan Status Akun
        if ($request->has('status') && $request->input('status') !== '') {
            $query->where('is_active', (bool) $request->input('status'));
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = Role::orderBy('name')->get();

        // Statistik ringkas untuk widget
        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'admins' => User::role('admin')->count(),
            'cashiers' => User::role('kasir')->count(),
            'customers' => User::role('pelanggan')->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'stats'));
    }

    /**
     * Tampilkan form pembuatan user baru.
     */
    public function create(): View
    {
        abort_unless(Auth::user()->can('users.create'), 403, 'Anda tidak memiliki hak akses untuk menambah pengguna.');

        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Simpan user baru ke basis data.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'is_active' => (bool) $request->is_active,
                'email_verified_at' => now(),
            ]);

            // Tetapkan role yang dipilih
            $user->syncRoles([$request->role]);

            // Jika user berposisi sebagai pelanggan, otomatis buatkan record data Customer
            if ($request->role === 'pelanggan') {
                Customer::create([
                    'user_id' => $user->id,
                    'code' => Customer::generateCode(),
                    'name' => $user->name,
                    'phone' => $user->phone ?? '-',
                    'identity_type' => 'ktp',
                ]);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$request->name} berhasil ditambahkan ke dalam sistem.");
    }

    /**
     * Tampilkan rincian detail profil pengguna.
     */
    public function show(User $user): View
    {
        abort_unless(Auth::user()->can('users.view'), 403, 'Anda tidak memiliki hak akses untuk melihat detail pengguna.');

        $user->load('roles.permissions', 'permissions', 'customer');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Tampilkan form edit pengguna.
     */
    public function edit(User $user): View
    {
        abort_unless(Auth::user()->can('users.edit'), 403, 'Anda tidak memiliki hak akses untuk mengedit pengguna.');

        $roles = Role::orderBy('name')->get();
        $user->load('roles');

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Simpan perubahan data pengguna.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        // Proteksi Akun Sendiri: Administrator tidak boleh menonaktifkan akunnya sendiri
        if ($user->id === Auth::id() && ! $request->is_active) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri saat sedang login.');
        }

        // Proteksi Role: Administrator tidak boleh mencabut role admin dari dirinya sendiri
        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat mencabut peran Administrator dari akun Anda sendiri.');
        }

        DB::transaction(function () use ($request, $user) {
            $user->fill([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => (bool) $request->is_active,
            ]);

            // Jika kata sandi baru diisi, perbarui kata sandi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            // Sinkronkan peran baru
            $user->syncRoles([$request->role]);

            // Sinkronkan ke data customer jika ada
            if ($user->customer) {
                $user->customer->update([
                    'name' => $user->name,
                    'phone' => $user->phone ?? $user->customer->phone,
                ]);
            } elseif ($request->role === 'pelanggan') {
                Customer::create([
                    'user_id' => $user->id,
                    'code' => Customer::generateCode(),
                    'name' => $user->name,
                    'phone' => $user->phone ?? '-',
                    'identity_type' => 'ktp',
                ]);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna dari sistem.
     */
    public function destroy(User $user): RedirectResponse
    {
        abort_unless(Auth::user()->can('users.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus pengguna.');

        // Proteksi: Tidak boleh menghapus akun sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tindakan ditolak: Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Proteksi: Mencegah penghapusan Administrator terakhir
        if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
            return back()->with('error', 'Tindakan ditolak: Sistem harus memiliki setidaknya satu Administrator aktif.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$userName} berhasil dihapus dari sistem.");
    }
}
