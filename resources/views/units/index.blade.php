<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Master Unit & Konsol PlayStation
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola data stasiun konsol PS3, PS4, dan PS5 beserta status ketersediaannya secara real-time.
                </p>
            </div>
            @can('units.create')
                <div>
                    <a href="{{ route('units.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Konsol Baru
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Statistik Ketersediaan Unit -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Konsol</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }} Unit</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tersedia
                </span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['available'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-blue-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Sedang Digunakan
                </span>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['in_use'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-amber-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Dipesan (Booked)
                </span>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-rose-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Perawatan
                </span>
                <p class="text-2xl font-bold text-rose-700 mt-1">{{ $stats['maintenance'] }}</p>
            </div>
        </div>

        <!-- Filter & Form Pencarian -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('units.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode unit, nama stasiun, no. seri..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full md:w-44">
                    <select name="type" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Tipe Konsol</option>
                        <option value="PS5" {{ request('type') === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ request('type') === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ request('type') === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                    </select>
                </div>

                <div class="w-full md:w-44">
                    <select name="status" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="in_use" {{ request('status') === 'in_use' ? 'selected' : '' }}>Sedang Digunakan</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Dalam Perawatan</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('units.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Grid Tampilan Kartu Unit Konsol -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($units as $unit)
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs hover:shadow-md transition flex flex-col overflow-hidden">
                    <!-- Bagian Foto / Thumbnail -->
                    <div class="h-44 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                        @if($unit->photo_url)
                            <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-slate-300 flex flex-col items-center">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                                </svg>
                                <span class="text-xs font-medium text-slate-400 mt-1">Belum ada foto</span>
                            </div>
                        @endif

                        <!-- Badge Tipe Konsol (Pojok Kiri Atas) -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-extrabold border shadow-xs {{ $unit->type_badge_class }}">
                                {{ $unit->type }}
                            </span>
                        </div>

                        <!-- Badge Status (Pojok Kanan Atas) -->
                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border shadow-xs bg-white {{ $unit->status_badge_class }}">
                                <span class="w-1.5 h-1.5 rounded-full me-1.5
                                    @if($unit->status === 'available') bg-emerald-500
                                    @elseif($unit->status === 'in_use') bg-blue-500
                                    @elseif($unit->status === 'booked') bg-amber-500
                                    @else bg-rose-500 @endif">
                                </span>
                                {{ $unit->status_label }}
                            </span>
                        </div>
                    </div>

                    <!-- Informasi Unit -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-400 font-mono mb-1">
                                <span>KODE: {{ $unit->code }}</span>
                                <span>SN: {{ $unit->serial_number ?? '-' }}</span>
                            </div>

                            <h3 class="font-bold text-slate-900 text-lg leading-snug hover:text-indigo-600 transition">
                                <a href="{{ route('units.show', $unit) }}">{{ $unit->name }}</a>
                            </h3>

                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                {{ $unit->description ?: 'Tidak ada catatan tambahan untuk stasiun ini.' }}
                            </p>
                        </div>

                        <!-- Tombol Aksi & Status Toggle -->
                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <!-- Toggle Status Cepat (Kasir & Admin) -->
                            @can('units.status.update')
                                @if($unit->status === 'available')
                                    <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="maintenance">
                                        <button type="submit" class="text-xs px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-medium rounded-lg border border-rose-200 transition" title="Tandai unit butuh perbaikan">
                                            Set Perawatan
                                        </button>
                                    </form>
                                @elseif($unit->status === 'maintenance')
                                    <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="available">
                                        <button type="submit" class="text-xs px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-medium rounded-lg border border-emerald-200 transition" title="Tandai unit siap digunakan">
                                            Set Tersedia
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Rental Aktif</span>
                                @endif
                            @endcan

                            <!-- Menu Detail, Edit, Hapus -->
                            <div class="flex items-center space-x-1">
                                <a href="{{ route('units.show', $unit) }}" class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-slate-100 rounded-md transition" title="Lihat Spesifikasi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                @can('units.edit')
                                    <a href="{{ route('units.edit', $unit) }}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-slate-100 rounded-md transition" title="Edit Konsol">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                @endcan

                                @can('units.delete')
                                    @if(! in_array($unit->status, ['in_use', 'booked']))
                                        <form method="POST" action="{{ route('units.destroy', $unit) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit {{ $unit->code }}?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-md transition" title="Hapus Konsol">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-xl border border-slate-200 text-center text-slate-500">
                    <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">Tidak ada unit konsol yang cocok</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        Coba sesuaikan kata kunci pencarian atau ubah filter tipe dan status konsol Anda.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Paginasi -->
        @if($units->hasPages())
            <div class="bg-white px-6 py-4 rounded-xl border border-slate-200 shadow-xs">
                {{ $units->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
