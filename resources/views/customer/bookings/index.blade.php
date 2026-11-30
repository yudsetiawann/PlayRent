<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Riwayat Sewa Saya
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau seluruh riwayat sewa PlayStation, status booking mandiri, dan unduh struk pembayaran Anda.
                </p>
            </div>
            <div>
                <a href="{{ route('customer.bookings.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Booking Rental Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Statistik Sewa Pelanggan -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Pesanan</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }} Kali</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-amber-600 font-medium">Menunggu Main (Booking)</span>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span> Sedang Berjalan
                </span>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium">Selesai Dimainkan</span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <!-- Filter Riwayat -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('customer.bookings.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking TRX atau nama konsol..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full sm:w-48">
                    <select name="status" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('customer.bookings.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat Sewa Saya -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Kode Transaksi</th>
                            <th scope="col" class="px-6 py-3.5">Unit Konsol</th>
                            <th scope="col" class="px-6 py-3.5">Paket Sewa</th>
                            <th scope="col" class="px-6 py-3.5">Jadwal Bermain</th>
                            <th scope="col" class="px-6 py-3.5">Total Biaya</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($rentals as $rental)
                            <tr class="hover:bg-slate-50/75 transition">
                                <td class="px-6 py-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    {{ $rental->rental_code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                                        <span class="px-1.5 py-0.2 rounded text-2xs font-extrabold uppercase bg-slate-100 text-slate-700">
                                            {{ $rental->unit->type }}
                                        </span>
                                        {{ $rental->unit->name }}
                                    </div>
                                    <div class="text-xs text-slate-400 font-mono">Kode: {{ $rental->unit->code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $rental->package->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $rental->package->duration_hours }} Jam</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ $rental->start_time->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ $rental->start_time->translatedFormat('H:i') }} - {{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $rental->formatted_total_amount }}</div>
                                    <div class="mt-0.5">
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-2xs font-semibold border {{ $rental->payment_status_badge_class }}">
                                            {{ $rental->payment_status_label }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium">
                                    <div class="inline-flex items-center gap-2 justify-end">
                                        <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold transition">
                                            Rincian →
                                        </a>

                                        @if($rental->payments->isNotEmpty())
                                            <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="p-1 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded transition" title="Unduh Struk PDF">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        @endif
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
                                        <h3 class="text-base font-semibold text-slate-700">Belum ada riwayat sewa</h3>
                                        <p class="text-sm text-slate-500 mt-1 max-w-sm">
                                            Anda belum memiliki pesanan sewa PlayStation. Silakan buat booking rental pertama Anda!
                                        </p>
                                        <div class="mt-4">
                                            <a href="{{ route('customer.bookings.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg uppercase tracking-wider transition">
                                                Booking Sekarang
                                            </a>
                                        </div>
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
