<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-honey-100 text-honey-700 border border-honey-100">
                        Meja Kasir &amp; Operasional
                    </span>
                </div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight mt-1">
                    Pusat Kendali Operasional Rental
                </h2>
                <p class="text-sm text-espresso-700 mt-0.5">
                    Selamat bertugas, <strong>{{ Auth::user()->name }}</strong>. Pantau konsol aktif, antrean booking, dan walk-in kasir.
                </p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('rentals.create') }}" class="pr-btn-primary text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                    </svg>
                    + Walk-in Sewa Baru
                </a>
                <a href="{{ route('customers.create') }}" class="pr-btn-secondary text-xs py-2.5">
                    + Pelanggan Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- 4 Kartu Metrik Operasional Kasir -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
            <!-- Kas Diterima Hari Ini (Featured 4 cols) -->
            <div class="lg:col-span-4 bg-gradient-to-br from-[#2B1B22] to-[#4A282B] text-white rounded-[1.5rem] p-5 border border-[#5E3538] border-b-[4px] border-b-[#1B1015] shadow-warm-md pr-enter">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#FFB37B]">Kas Masuk Hari Ini</span>
                    <span class="p-2 rounded-xl bg-coral-500/20 text-coral-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-white mt-2">
                    Rp {{ number_format($cashierTodayTotal, 0, ',', '.') }}
                </p>
                <div class="mt-2 text-xs text-[#F7EDE0]/80">
                    Dari <strong class="text-white">{{ $cashierTransactionsCount }}</strong> pembayaran kasir
                </div>
            </div>

            <!-- Sedang Bermain -->
            <div class="lg:col-span-3 pr-card-tactile p-5 pr-enter pr-enter-1">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Sedang Bermain</span>
                    <span class="p-2 rounded-xl bg-coral-50 text-coral-600">
                        <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-extrabold text-coral-600 mt-2">{{ $activeSessions->count() }} <span class="text-xs font-semibold text-espresso-500">Unit</span></p>
                <div class="mt-2 text-xs text-espresso-500">Konsol aktif di outlet</div>
            </div>

            <!-- Booking Hari Ini -->
            <div class="lg:col-span-3 pr-card-tactile p-5 pr-enter pr-enter-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Booking Hari Ini</span>
                    <span class="p-2 rounded-xl bg-honey-100 text-honey-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-extrabold text-honey-700 mt-2">{{ $todayBookings->count() }} <span class="text-xs font-semibold text-espresso-500">Pesanan</span></p>
                <div class="mt-2 text-xs text-espresso-500">Menunggu kedatangan</div>
            </div>

            <!-- Tagihan Belum Lunas -->
            <div class="lg:col-span-2 pr-card-tactile p-5 pr-enter pr-enter-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Tagihan</span>
                    <span class="p-2 rounded-xl bg-[#FCECEC] text-[#C9362B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-extrabold text-[#C9362B] mt-2">{{ $unpaidRentalsCount }}</p>
                <div class="mt-2 text-xs text-espresso-500">Belum lunas</div>
            </div>
        </div>

        <!-- Tabel 1: Sesi Konsol yang Sedang Aktif Bermain -->
        <div class="pr-panel overflow-hidden pr-enter pr-enter-2">
            <div class="p-5 border-b border-[#EFE2D0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-display font-bold text-lg text-espresso-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-sage-600 animate-pulse"></span>
                        Konsol Sedang Digunakan (In Progress)
                    </h3>
                    <p class="text-xs text-espresso-500 mt-0.5">Pantau durasi, rencana selesai, dan status tagihan.</p>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-coral-50 text-coral-700 border border-coral-200">
                    {{ $activeSessions->count() }} Sesi Aktif
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-espresso-700">
                    <thead class="pr-table-head">
                        <tr>
                            <th class="px-5 py-3">Konsol &amp; Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Paket Sewa</th>
                            <th class="px-5 py-3">Mulai Aktual</th>
                            <th class="px-5 py-3">Rencana Selesai</th>
                            <th class="px-5 py-3">Tagihan</th>
                            <th class="px-5 py-3 text-right">Aksi Kasir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeSessions as $rental)
                            <tr class="pr-table-row">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-espresso-900">{{ $rental->unit->name }}</div>
                                    <div class="text-xs text-espresso-500 font-mono">{{ $rental->unit->code }} &bull; {{ $rental->unit->type }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-espresso-900">{{ $rental->customer->name }}</div>
                                    <div class="text-xs text-espresso-500">{{ $rental->customer->phone }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-bold text-coral-600">{{ $rental->package->name }}</span>
                                    <div class="text-[11px] text-espresso-500">{{ $rental->package->duration_hours }} Jam</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-espresso-800 font-medium">
                                    {{ $rental->actual_start_time ? $rental->actual_start_time->format('H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-bold text-xs text-espresso-900">
                                        {{ $rental->planned_end_time->format('H:i') }} WIB
                                    </span>
                                    @if(now()->gt($rental->planned_end_time))
                                        <span class="block text-[11px] font-bold text-[#C9362B] mt-0.5">Melewati Waktu!</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $rental->payment_status_badge_class }}">
                                        {{ $rental->payment_status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('rentals.show', $rental) }}" class="inline-flex items-center px-3 py-1.5 bg-espresso-900 hover:bg-coral-600 text-white font-semibold text-xs rounded-xl transition shadow-warm-sm">
                                        Kelola Sesi &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <x-mascot mood="chill" size="sm" />
                                        <span class="text-xs text-espresso-500">Saat ini belum ada konsol yang sedang aktif digunakan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Baris Grid Dua Kolom: Antrean Booking Hari Ini & Konsol Siap Pakai -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Antrean Booking Hari Ini -->
            <div class="pr-panel overflow-hidden pr-enter pr-enter-3">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Antrean Booking Hari Ini</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Pesanan booking yang dijadwalkan main hari ini.</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-honey-100 text-honey-700">
                        {{ $todayBookings->count() }} Booking
                    </span>
                </div>
                <div class="divide-y divide-[#F2E6D7] max-h-80 overflow-y-auto">
                    @forelse($todayBookings as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-[#FFF6EA]/70 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-espresso-900 bg-[#F7EDE0] px-2 py-0.5 rounded-lg">
                                        {{ $rental->start_time->format('H:i') }} WIB
                                    </span>
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-semibold text-xs text-coral-600 hover:underline">
                                        {{ $rental->rental_code }}
                                    </a>
                                </div>
                                <p class="text-xs font-bold text-espresso-900 mt-1">
                                    {{ $rental->customer->name }} &bull; <span class="font-normal text-espresso-500">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('rentals.show', $rental) }}" class="px-3 py-1.5 bg-sage-50 hover:bg-sage-600 text-sage-700 hover:text-white text-xs font-bold rounded-xl transition border border-sage-100">
                                    Mulai Sesi
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-espresso-500">
                            Tidak ada jadwal booking tersisa untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Konsol Siap Pakai (Available) -->
            <div class="pr-panel overflow-hidden pr-enter pr-enter-4">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Konsol Siap Pakai</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Unit yang siap disewakan langsung untuk pelanggan walk-in.</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-sage-100 text-sage-700">
                        {{ $availableUnits->count() }} Siap
                    </span>
                </div>
                <div class="p-4 grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-80 overflow-y-auto">
                    @forelse($availableUnits as $unit)
                        <div class="p-3.5 rounded-2xl border border-[#E8D9C5] bg-[#FFF8EE] hover:bg-white hover:border-coral-400 transition">
                            <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full {{ $unit->type_badge_class }}">
                                {{ $unit->type }}
                            </span>
                            <h4 class="font-bold text-xs text-espresso-900 mt-2 truncate">{{ $unit->name }}</h4>
                            <p class="text-[11px] text-espresso-500 font-mono">{{ $unit->code }}</p>
                            <div class="mt-2.5">
                                <a href="{{ route('rentals.create', ['unit_id' => $unit->id]) }}" class="block text-center text-[11px] font-bold text-coral-600 hover:text-white hover:bg-coral-500 py-1.5 bg-coral-50 rounded-xl transition">
                                    Sewa Unit
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-6 text-center text-xs text-espresso-500">
                            Semua konsol sedang terisi atau dalam masa perbaikan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
