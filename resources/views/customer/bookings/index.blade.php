<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Riwayat Sewa Saya
                </h2>
                <p class="text-sm text-espresso-700 mt-1">
                    Pantau seluruh riwayat sewa PlayStation, status booking, dan unduh struk pembayaran Anda.
                </p>
            </div>
            <div>
                <a href="{{ route('customer.bookings.create') }}" class="pr-btn-primary text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                    </svg>
                    Booking Rental Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Statistik Sewa Pelanggan -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pr-enter">
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-espresso-500 font-bold uppercase tracking-wider">Total Pesanan</span>
                <p class="font-display text-2xl font-extrabold text-espresso-900 mt-1">{{ $stats['total'] }} Kali</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-honey-700 font-bold uppercase tracking-wider">Menunggu Main</span>
                <p class="font-display text-2xl font-extrabold text-honey-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-coral-600 font-bold uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-coral-500 animate-pulse"></span> Sedang Jalan
                </span>
                <p class="font-display text-2xl font-extrabold text-coral-600 mt-1">{{ $stats['in_progress'] }}</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-sage-700 font-bold uppercase tracking-wider">Selesai Main</span>
                <p class="font-display text-2xl font-extrabold text-sage-700 mt-1">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <!-- Filter Riwayat -->
        <div class="pr-panel p-4 pr-enter pr-enter-1">
            <form method="GET" action="{{ route('customer.bookings.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking TRX atau nama konsol..." class="w-full pl-10 pr-4 py-2.5 bg-[#FFFDF9] border border-[#DFC9AE] rounded-xl text-sm text-espresso-900 placeholder-espresso-500/60 focus:ring-coral-500 focus:border-coral-500">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-espresso-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="w-full sm:w-48">
                    <select name="status" class="w-full py-2.5 px-3 bg-[#FFFDF9] border border-[#DFC9AE] rounded-xl text-sm text-espresso-900 focus:ring-coral-500 focus:border-coral-500">
                        <option value="">Semua Status</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-espresso-900 hover:bg-coral-600 text-white text-sm font-bold rounded-xl transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('customer.bookings.index') }}" class="px-4 py-2.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-700 text-sm font-semibold rounded-xl border border-[#DFC9AE] transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat Sewa Saya -->
        <div class="pr-panel overflow-hidden pr-enter pr-enter-2">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-espresso-700">
                    <thead class="pr-table-head">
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
                    <tbody>
                        @forelse ($rentals as $rental)
                            <tr class="pr-table-row">
                                <td class="px-6 py-4 font-mono font-bold text-coral-600 whitespace-nowrap">
                                    {{ $rental->rental_code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-espresso-900 flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-[#F7EDE0] text-espresso-800">
                                            {{ $rental->unit->type }}
                                        </span>
                                        {{ $rental->unit->name }}
                                    </div>
                                    <div class="text-xs text-espresso-500 font-mono">Kode: {{ $rental->unit->code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-espresso-900">{{ $rental->package->name }}</div>
                                    <div class="text-xs text-espresso-500">{{ $rental->package->duration_hours }} Jam</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-espresso-900">{{ $rental->start_time->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-espresso-500 font-mono">{{ $rental->start_time->translatedFormat('H:i') }} - {{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-display font-extrabold text-espresso-900">{{ $rental->formatted_total_amount }}</div>
                                    <div class="mt-0.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $rental->payment_status_badge_class }}">
                                            {{ $rental->payment_status_label }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium">
                                    <div class="inline-flex items-center gap-2 justify-end">
                                        <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs text-coral-600 hover:text-coral-700 font-bold transition">
                                            Rincian &rarr;
                                        </a>

                                        @if($rental->payments->isNotEmpty())
                                            <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="p-1.5 text-sage-700 hover:bg-sage-50 rounded-lg transition" title="Unduh Struk PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <x-mascot mood="chill" size="md" />
                                        <h3 class="font-display text-base font-bold text-espresso-900">Belum ada riwayat sewa</h3>
                                        <p class="text-sm text-espresso-500 max-w-sm">
                                            Anda belum memiliki pesanan sewa PlayStation. Yuk buat booking pertama Anda!
                                        </p>
                                        <div class="mt-3">
                                            <a href="{{ route('customer.bookings.create') }}" class="pr-btn-primary text-xs">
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
                <div class="p-4 border-t border-[#EFE2D0]">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
