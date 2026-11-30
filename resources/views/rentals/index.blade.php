<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Transaksi Rental PlayStation
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola operasional sewa PlayStation, pantau sesi bermain konsol, dan catat transaksi walk-in kasir.
                </p>
            </div>
            @can('rentals.create')
                <div>
                    <a href="{{ route('rentals.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Sewa Baru (Walk-in)
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Statistik Transaksi Rental -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Sewa Hari Ini</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['today_total'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-ping"></span> Sedang Bermain
                </span>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-amber-600 font-medium">Booking Terjadwal</span>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium">Selesai Hari Ini</span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['completed_today'] }}</p>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('rentals.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode invoice TRX, nama pelanggan, atau nama unit..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full md:w-44">
                    <select name="status" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status Sewa</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="w-full md:w-40">
                    <select name="payment_status" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Bayar</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                </div>

                <div class="w-full md:w-40">
                    <input type="date" name="date" value="{{ request('date') }}" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status', 'payment_status', 'date']))
                        <a href="{{ route('rentals.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Transaksi Rental -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Kode Transaksi</th>
                            <th scope="col" class="px-6 py-3.5">Konsol & Paket</th>
                            <th scope="col" class="px-6 py-3.5">Pelanggan</th>
                            <th scope="col" class="px-6 py-3.5">Jadwal Main</th>
                            <th scope="col" class="px-6 py-3.5">Total Biaya</th>
                            <th scope="col" class="px-6 py-3.5">Status Rental</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($rentals as $rental)
                            <tr class="hover:bg-slate-50/75 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900">{{ $rental->rental_code }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        {{ $rental->rental_type_label }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 font-semibold text-slate-800">
                                        <span class="px-1.5 py-0.5 rounded text-2xs font-extrabold uppercase
                                            @if($rental->unit->type === 'PS5') bg-indigo-100 text-indigo-700 border border-indigo-200
                                            @elseif($rental->unit->type === 'PS4') bg-sky-100 text-sky-700 border border-sky-200
                                            @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                                            {{ $rental->unit->type }}
                                        </span>
                                        {{ $rental->unit->name }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $rental->package->name }} ({{ $rental->package->duration_hours }} Jam)
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $rental->customer->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $rental->customer->phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-slate-800 font-medium">
                                        {{ $rental->start_time->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5 font-mono">
                                        {{ $rental->start_time->translatedFormat('H:i') }} - {{ $rental->planned_end_time->translatedFormat('H:i') }} WIB
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $rental->formatted_total_amount }}</div>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->payment_status_badge_class }}">
                                            {{ $rental->payment_status_label }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        <a href="{{ route('rentals.show', $rental) }}" class="p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" title="Lihat Rincian">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @if($rental->status === 'booked')
                                            <a href="{{ route('rentals.edit', $rental) }}" class="p-1.5 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition" title="Ubah Data Sewa">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endif

                                        @if($rental->payment_status !== 'paid' && $rental->status !== 'cancelled')
                                            <a href="{{ route('payments.create', $rental) }}" class="p-1.5 text-emerald-600 hover:text-emerald-900 hover:bg-emerald-50 rounded-lg transition" title="Bayar Kasir">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </a>
                                        @elseif($rental->payments->isNotEmpty())
                                            <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="p-1.5 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition" title="Cetak Struk PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        @endif

                                        @can('rentals.delete')
                                            @if(in_array($rental->status, ['booked', 'cancelled']))
                                                <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-rental-deletion-{{ $rental->id }}')" class="p-1.5 text-rose-600 hover:text-rose-900 hover:bg-rose-50 rounded-lg transition" title="Hapus Transaksi">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>

                                                <x-modal name="confirm-rental-deletion-{{ $rental->id }}" focusable>
                                                    <form method="POST" action="{{ route('rentals.destroy', $rental) }}" class="p-6">
                                                        @csrf
                                                        @method('DELETE')

                                                        <h3 class="text-lg font-bold text-slate-900">
                                                            Konfirmasi Hapus Transaksi Rental
                                                        </h3>

                                                        <p class="mt-2 text-sm text-slate-600">
                                                            Apakah Anda yakin ingin menghapus transaksi <strong>{{ $rental->rental_code }}</strong> (Unit: {{ $rental->unit->name }}, Pelanggan: {{ $rental->customer->name }})? Tindakan ini tidak dapat dibatalkan.
                                                        </p>

                                                        <div class="mt-6 flex justify-end gap-3">
                                                            <x-secondary-button x-on:click="$dispatch('close')">
                                                                Batal
                                                            </x-secondary-button>

                                                            <x-danger-button>
                                                                Ya, Hapus Transaksi
                                                            </x-danger-button>
                                                        </div>
                                                    </form>
                                                </x-modal>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="text-base font-semibold text-slate-700">Belum ada transaksi sewa</h3>
                                        <p class="text-sm text-slate-500 mt-1 max-w-sm">
                                            @if(request()->hasAny(['search', 'status', 'payment_status', 'date']))
                                                Tidak ditemukan transaksi rental yang sesuai dengan kriteria filter Anda.
                                            @else
                                                Belum ada transaksi rental PlayStation yang tercatat. Silakan mulai transaksi baru.
                                            @endif
                                        </p>
                                        @can('rentals.create')
                                            <div class="mt-4">
                                                <a href="{{ route('rentals.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg uppercase tracking-wider transition">
                                                    Mulai Sewa Baru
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

            @if($rentals->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
