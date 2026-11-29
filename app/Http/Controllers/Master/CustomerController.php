<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreCustomerRequest;
use App\Http\Requests\Master\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Tampilkan daftar pelanggan dengan pencarian, filter, dan paginasi.
     */
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->can('customers.view'), 403, 'Anda tidak memiliki hak akses untuk melihat data pelanggan.');

        $query = Customer::with('user')->latest();

        // Pencarian nama, kode, nomor HP, atau nomor identitas
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter berdasarkan jenis identitas
        if ($type = $request->input('identity_type')) {
            $query->filterIdentityType($type);
        }

        // Filter berdasarkan status akun (walk-in atau terhubung ke akun web)
        if ($accountType = $request->input('account_type')) {
            $query->filterAccount($accountType);
        }

        $customers = $query->paginate(10)->withQueryString();

        // Statistik ringkasan data pelanggan
        $stats = [
            'total' => Customer::count(),
            'web' => Customer::whereNotNull('user_id')->count(),
            'walk_in' => Customer::whereNull('user_id')->count(),
        ];

        return view('customers.index', compact('customers', 'stats'));
    }

    /**
     * Tampilkan form registrasi pelanggan walk-in baru.
     */
    public function create(): View
    {
        abort_unless(Auth::user()->can('customers.create'), 403, 'Anda tidak memiliki hak akses untuk menambah data pelanggan.');

        return view('customers.create');
    }

    /**
     * Simpan data pelanggan baru ke database.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = Customer::generateCode();

        $customer = Customer::create($data);

        return redirect()->route('customers.index')
            ->with('success', "Pelanggan '{$customer->name}' ({$customer->code}) berhasil didaftarkan ke dalam sistem.");
    }

    /**
     * Tampilkan detail profil pelanggan.
     */
    public function show(Customer $customer): View
    {
        abort_unless(Auth::user()->can('customers.view'), 403, 'Anda tidak memiliki hak akses untuk melihat detail pelanggan.');

        $customer->load('user');

        return view('customers.show', compact('customer'));
    }

    /**
     * Tampilkan form edit data pelanggan.
     */
    public function edit(Customer $customer): View
    {
        abort_unless(Auth::user()->can('customers.edit'), 403, 'Anda tidak memiliki hak akses untuk mengedit data pelanggan.');

        return view('customers.edit', compact('customer'));
    }

    /**
     * Simpan pembaruan data pelanggan.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        DB::transaction(function () use ($request, $customer) {
            $customer->update($request->validated());

            // Jika pelanggan terhubung dengan akun user PlayRent, sinkronkan nama dan nomor telepon
            if ($customer->user) {
                $customer->user->update([
                    'name' => $request->name,
                    'phone' => $request->phone,
                ]);
            }
        });

        return redirect()->route('customers.index')
            ->with('success', "Data pelanggan '{$customer->name}' ({$customer->code}) berhasil diperbarui.");
    }

    /**
     * Hapus data pelanggan dari sistem (Khusus Admin).
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        abort_unless(Auth::user()->can('customers.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus data pelanggan.');

        // Proteksi integritas: jika di masa mendatang pelanggan memiliki relasi transaksi rental, tolak penghapusan
        if (method_exists($customer, 'rentals') && $customer->rentals()->exists()) {
            return redirect()->route('customers.index')
                ->with('error', "Pelanggan '{$customer->name}' tidak dapat dihapus karena memiliki riwayat transaksi rental.");
        }

        $customerName = $customer->name;
        $customerCode = $customer->code;

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', "Data pelanggan '{$customerName}' ({$customerCode}) berhasil dihapus dari sistem.");
    }
}
