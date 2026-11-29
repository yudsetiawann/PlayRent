<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Master Paket & Tarif Rental
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola paket durasi sewa, tarif pokok per jam/paket, dan ketentuan denda keterlambatan.
                </p>
            </div>
            @can('packages.create')
                <div>
                    <a href="{{ route('packages.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Paket Baru
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Statistik Paket -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Paket</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Paket Aktif
                </span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['active'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium">Paket PS5</span>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['ps5'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-sky-600 font-medium">Paket PS4</span>
                <p class="text-2xl font-bold text-sky-700 mt-1">{{ $stats['ps4'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-600 font-medium">Paket PS3</span>
                <p class="text-2xl font-bold text-slate-700 mt-1">{{ $stats['ps3'] }}</p>
            </div>
        </div>

        <!-- Filter & Form Pencarian -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('packages.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket tarif atau deskripsi..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full md:w-48">
                    <select name="console_type" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Konsol</option>
                        <option value="PS5" {{ request('console_type') === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ request('console_type') === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ request('console_type') === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                        <option value="all" {{ request('console_type') === 'all' ? 'selected' : '' }}>Semua Konsol</option>
                    </select>
                </div>

                <div class="w-full md:w-40">
                    <select name="is_active" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-aktif</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'console_type', 'is_active']))
                        <a href="{{ route('packages.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Paket Tarif -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nama Paket</th>
                            <th scope="col" class="px-6 py-4">Jenis Konsol</th>
                            <th scope="col" class="px-6 py-4">Durasi</th>
                            <th scope="col" class="px-6 py-4">Tarif Pokok</th>
                            <th scope="col" class="px-6 py-4">Denda Keterlambatan</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($packages as $package)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900 text-base">
                                        <a href="{{ route('packages.show', $package) }}" class="hover:text-indigo-600 transition">
                                            {{ $package->name }}
                                        </a>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-1 max-w-xs">
                                        {{ $package->description ?: 'Tanpa deskripsi tambahan' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-extrabold border {{ $package->console_type_badge_class }}">
                                        {{ $package->console_type_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $package->duration_hours }} Jam
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $package->formatted_price }}
                                    </div>
                                    @if($package->duration_hours > 1)
                                        <span class="text-[11px] text-slate-400 font-mono">
                                            (~Rp {{ number_format($package->hourly_rate, 0, ',', '.') }}/jam)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-rose-600 font-mono text-xs">
                                        {{ $package->formatted_penalty }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">/ jam</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($package->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 me-1.5"></span> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            Non-aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('packages.show', $package) }}" class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-slate-100 rounded-md transition" title="Lihat Rincian">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @can('packages.edit')
                                            <a href="{{ route('packages.edit', $package) }}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-slate-100 rounded-md transition" title="Edit Paket">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endcan

                                        @can('packages.delete')
                                            <form method="POST" action="{{ route('packages.destroy', $package) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket tarif {{ $package->name }}?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-md transition" title="Hapus Paket">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z" />
                                        </svg>
                                    </div>
                                    <p class="font-medium text-slate-700">Tidak ada paket tarif sewa yang ditemukan</p>
                                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter konsol Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            @if($packages->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $packages->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
