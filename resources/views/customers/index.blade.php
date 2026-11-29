<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Data Pelanggan
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola data pelanggan rental PlayStation, baik pelanggan walk-in maupun yang mendaftar melalui website.
                </p>
            </div>
            @can('customers.create')
                <div>
                    <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Tambah Pelanggan Walk-in
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Statistik Pelanggan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Pelanggan Terdaftar</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-amber-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Pelanggan Walk-in (Kasir)
                </span>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['walk_in'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Akun Web Mandiri
                </span>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['web'] }}</p>
            </div>
        </div>

        <!-- Filter & Form Pencarian -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('customers.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode pelanggan, no. HP, atau no. identitas..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full md:w-48">
                    <select name="identity_type" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Identitas</option>
                        <option value="ktp" {{ request('identity_type') === 'ktp' ? 'selected' : '' }}>KTP</option>
                        <option value="sim" {{ request('identity_type') === 'sim' ? 'selected' : '' }}>SIM</option>
                        <option value="kartu_pelajar" {{ request('identity_type') === 'kartu_pelajar' ? 'selected' : '' }}>Kartu Pelajar / Mahasiswa</option>
                        <option value="lainnya" {{ request('identity_type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="w-full md:w-48">
                    <select name="account_type" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Tipe Akun</option>
                        <option value="walk_in" {{ request('account_type') === 'walk_in' ? 'selected' : '' }}>Walk-in Saja</option>
                        <option value="web" {{ request('account_type') === 'web' ? 'selected' : '' }}>Terhubung Akun Web</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'identity_type', 'account_type']))
                        <a href="{{ route('customers.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Data Pelanggan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Kode Pelanggan</th>
                            <th scope="col" class="px-6 py-3.5">Nama & Akun</th>
                            <th scope="col" class="px-6 py-3.5">Kontak / WhatsApp</th>
                            <th scope="col" class="px-6 py-3.5">Identitas</th>
                            <th scope="col" class="px-6 py-3.5">Alamat / Catatan</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-slate-50/75 transition">
                                <td class="px-6 py-4 font-mono font-medium text-slate-900 whitespace-nowrap">
                                    {{ $customer->code }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">{{ $customer->name }}</div>
                                    <div class="mt-1">
                                        @if($customer->user_id)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                <svg class="w-3 h-3 me-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                Akun Web: {{ $customer->user->email ?? '-' }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                Walk-in (Offline)
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-slate-800 font-medium">{{ $customer->phone }}</div>
                                    @if($customer->whatsapp_url)
                                        <a href="{{ $customer->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center mt-1 text-xs text-emerald-600 hover:text-emerald-700 font-medium transition">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-500 fill-current" viewBox="0 0 24 24">
                                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                            </svg>
                                            Hubungi WhatsApp
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $customer->identity_type_label }}
                                    </span>
                                    <div class="text-xs text-slate-500 font-mono mt-1">
                                        {{ $customer->identity_number ?: '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 max-w-xs">
                                    <div class="truncate text-slate-700" title="{{ $customer->address }}">
                                        {{ $customer->address ?: '-' }}
                                    </div>
                                    @if($customer->notes)
                                        <div class="text-xs text-slate-400 truncate mt-0.5" title="{{ $customer->notes }}">
                                            Catatan: {{ $customer->notes }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        <a href="{{ route('customers.show', $customer) }}" class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @can('customers.edit')
                                            <a href="{{ route('customers.edit', $customer) }}" class="p-1.5 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endcan

                                        @can('customers.delete')
                                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-customer-deletion-{{ $customer->id }}')" class="p-1.5 text-rose-600 hover:text-rose-900 hover:bg-rose-50 rounded-lg transition" title="Hapus Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>

                                            <x-modal name="confirm-customer-deletion-{{ $customer->id }}" focusable>
                                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="p-6">
                                                    @csrf
                                                    @method('DELETE')

                                                    <h3 class="text-lg font-bold text-slate-900">
                                                        Konfirmasi Hapus Data Pelanggan
                                                    </h3>

                                                    <p class="mt-2 text-sm text-slate-600">
                                                        Apakah Anda yakin ingin menghapus pelanggan <strong>{{ $customer->name }}</strong> (Kode: <code>{{ $customer->code }}</code>)? Tindakan ini tidak dapat dibatalkan.
                                                    </p>

                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <x-secondary-button x-on:click="$dispatch('close')">
                                                            Batal
                                                        </x-secondary-button>

                                                        <x-danger-button>
                                                            Ya, Hapus Pelanggan
                                                        </x-danger-button>
                                                    </div>
                                                </form>
                                            </x-modal>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <h3 class="text-base font-semibold text-slate-700">Tidak ada data pelanggan ditemukan</h3>
                                        <p class="text-sm text-slate-500 mt-1 max-w-sm">
                                            @if(request()->hasAny(['search', 'identity_type', 'account_type']))
                                                Tidak ditemukan pelanggan yang cocok dengan kata kunci atau filter pencarian Anda. Silakan coba atur ulang filter.
                                            @else
                                                Belum ada pelanggan yang terdaftar di sistem PlayRent.
                                            @endif
                                        </p>
                                        @can('customers.create')
                                            <div class="mt-4">
                                                <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg uppercase tracking-wider transition">
                                                    Tambah Pelanggan Baru
                                                </a>
                                            </div>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
