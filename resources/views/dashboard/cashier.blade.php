<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                        Meja Kasir & Operasional
                    </span>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        Pusat Kendali Operasional Rental
                    </h2>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Selamat bertugas, <strong>{{ Auth::user()->name }}</strong>. Pantau konsol aktif, antrean booking, dan proses walk-in kasir.
                </p>
            </div>
            <!-- Tombol Aksi Cepat Kasir -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('rentals.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    + Walk-in Sewa Baru
                </a>
                <a href="{{ route('customers.create') }}" class="inline-flex items-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-lg transition">
                    + Pelanggan Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- 4 Kartu Metrik Operasional Kasir -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Sedang Bermain -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sedang Bermain</span>
                    <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                        <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-black text-indigo-700 mt-2">{{ $activeSessions->count() }} <span class="text-xs font-normal text-slate-500">Unit</span></p>
                <div class="mt-2 text-xs text-slate-500">
                    Konsol aktif terisi di outlet
                </div>
            </div>

            <!-- Booking Hari Ini -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Booking Hari Ini</span>
                    <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-black text-amber-700 mt-2">{{ $todayBookings->count() }} <span class="text-xs font-normal text-slate-500">Pesanan</span></p>
                <div class="mt-2 text-xs text-slate-500">
                    Menunggu kedatangan pelanggan
                </div>
            </div>

            <!-- Tagihan Belum Lunas -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Perlu Penagihan</span>
                    <span class="p-2 rounded-lg bg-rose-50 text-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-black text-rose-700 mt-2">{{ $unpaidRentalsCount }} <span class="text-xs font-normal text-slate-500">Transaksi</span></p>
                <div class="mt-2 text-xs text-slate-500">
                    Status sewa belum terbayar
                </div>
            </div>

            <!-- Kas Diterima Hari Ini -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penerimaan Kasir Hari Ini</span>
                    <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-black text-emerald-700 mt-2">Rp {{ number_format($cashierTodayTotal, 0, ',', '.') }}</p>
                <div class="mt-2 text-xs text-slate-500">
                    Dari <strong class="text-slate-800">{{ $cashierTransactionsCount }}</strong> pembayaran kasir
                </div>
            </div>
        </div>

        <!-- Tabel 1: Sesi Konsol yang Sedang Aktif Bermain -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Konsol Sedang Digunakan (In Progress)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau durasi, rencana waktu selesai bermain, dan status tagihan.</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $activeSessions->count() }} Sesi Aktif
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Konsol & Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Paket Sewa</th>
                            <th class="px-5 py-3">Mulai Aktual</th>
                            <th class="px-5 py-3">Rencana Selesai</th>
                            <th class="px-5 py-3">Tagihan</th>
                            <th class="px-5 py-3 text-right">Aksi Kasir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($activeSessions as $rental)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $rental->unit->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $rental->unit->code }} &bull; {{ $rental->unit->type }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-800">{{ $rental->customer->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $rental->customer->phone }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-semibold text-indigo-600">{{ $rental->package->name }}</span>
                                    <div class="text-2xs text-slate-400">{{ $rental->package->duration_hours }} Jam</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-700 font-medium">
                                    {{ $rental->actual_start_time ? $rental->actual_start_time->format('H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-bold text-xs text-slate-900">
                                        {{ $rental->planned_end_time->format('H:i') }} WIB
                                    </span>
                                    @if(now()->gt($rental->planned_end_time))
                                        <span class="block text-2xs font-bold text-rose-600 mt-0.5">Melewati Waktu!</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->payment_status_badge_class }}">
                                        {{ $rental->payment_status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('rentals.show', $rental) }}" class="inline-flex items-center px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white font-medium text-xs rounded-lg transition shadow-xs">
                                        Kelola Sesi &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-400">
                                    Saat ini belum ada konsol yang sedang aktif digunakan.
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
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Antrean Booking Hari Ini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pesanan booking yang dijadwalkan main hari ini.</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded bg-amber-100 text-amber-800">
                        {{ $todayBookings->count() }} Booking
                    </span>
                </div>
                <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                    @forelse($todayBookings as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-slate-800 bg-slate-100 px-1.5 py-0.5 rounded">
                                        {{ $rental->start_time->format('H:i') }} WIB
                                    </span>
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-semibold text-xs text-indigo-600 hover:underline">
                                        {{ $rental->rental_code }}
                                    </a>
                                </div>
                                <p class="text-xs font-semibold text-slate-800 mt-1">
                                    {{ $rental->customer->name }} &bull; <span class="font-normal text-slate-500">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('rentals.show', $rental) }}" class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg transition border border-emerald-200">
                                    Mulai Sesi
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Tidak ada jadwal booking tersisa untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Konsol Siap Pakai (Available) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Konsol Siap Pakai (Available)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Unit konsol yang siap disewakan langsung ke pelanggan walk-in.</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded bg-emerald-100 text-emerald-800">
                        {{ $availableUnits->count() }} Siap
                    </span>
                </div>
                <div class="p-4 grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-80 overflow-y-auto">
                    @forelse($availableUnits as $unit)
                        <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-white hover:border-indigo-300 transition">
                            <span class="px-1.5 py-0.5 text-2xs font-extrabold rounded {{ $unit->type_badge_class }}">
                                {{ $unit->type }}
                            </span>
                            <h4 class="font-bold text-xs text-slate-900 mt-1.5 truncate">{{ $unit->name }}</h4>
                            <p class="text-2xs text-slate-400 font-mono">{{ $unit->code }}</p>
                            <div class="mt-2">
                                <a href="{{ route('rentals.create', ['unit_id' => $unit->id]) }}" class="block text-center text-2xs font-bold text-indigo-600 hover:text-indigo-800 py-1 bg-indigo-50 rounded">
                                    Sewa Konsol Ini
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-6 text-center text-xs text-slate-400">
                            Semua konsol sedang terisi atau dalam masa perbaikan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
