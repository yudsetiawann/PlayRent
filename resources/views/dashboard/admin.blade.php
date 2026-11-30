<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                        Administrator
                    </span>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        Ringkasan Eksekutif & Analitik Bisnis
                    </h2>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>. Pantau omzet keuangan, utilisasi konsol, dan aktivitas rental terkini.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right text-xs text-slate-500 hidden md:block">
                    <span class="font-medium text-slate-700">Waktu Sistem (Asia/Jakarta):</span><br>
                    {{ now()->translatedFormat('l, d F Y - H:i:s') }} WIB
                </div>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Buka Laporan Keuangan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- 4 Kartu Metrik KPI Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Omzet Hari Ini -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omzet Hari Ini</span>
                    <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-2">
                    Rp {{ number_format($omzetToday, 0, ',', '.') }}
                </p>
                <div class="mt-2 text-xs text-slate-500 flex items-center gap-1">
                    <span class="text-emerald-600 font-semibold">&bull; Real-time</span> per kasir hari ini
                </div>
            </div>

            <!-- Omzet Bulan Ini -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omzet Bulan Ini</span>
                    <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-2">
                    Rp {{ number_format($omzetMonth, 0, ',', '.') }}
                </p>
                <div class="mt-2 text-xs text-slate-500">
                    Bulan {{ now()->translatedFormat('F Y') }}
                </div>
            </div>

            <!-- Total Transaksi Sewa -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Transaksi Sewa</span>
                    <span class="p-2 rounded-lg bg-sky-50 text-sky-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-2">
                    {{ number_format($totalRentals, 0, ',', '.') }}
                </p>
                <div class="mt-2 text-xs text-slate-500">
                    <strong class="text-slate-800">{{ $rentalsThisMonth }}</strong> sesi di bulan ini
                </div>
            </div>

            <!-- Total Pelanggan & Staf -->
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Basis Pengguna</span>
                    <span class="p-2 rounded-lg bg-purple-50 text-purple-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-2">
                    {{ $totalCustomers }} <span class="text-sm font-normal text-slate-500">Pelanggan</span>
                </p>
                <div class="mt-2 text-xs text-slate-500">
                    Didukung oleh <strong class="text-slate-800">{{ $totalStaff }}</strong> staf operasional
                </div>
            </div>
        </div>

        <!-- Baris Kedua: Grafik Pendapatan 7 Hari & Status Unit Konsol -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Grafik Bar Visual Pendapatan 7 Hari Terakhir (2 Kolom) -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Tren Pendapatan Harian (7 Hari Terakhir)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pantau fluktuasi omzet kasir rental sepekan ke belakang.</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded">
                        Mata Uang: IDR
                    </span>
                </div>

                <!-- CSS Flexbox Bar Chart Visualizer -->
                <div class="h-56 flex items-end justify-between gap-3 pt-6 pb-2 border-b border-slate-100">
                    @foreach($dailyRevenues as $data)
                        @php
                            $heightPercent = $maxRevenue > 0 ? max(8, round(($data['revenue'] / $maxRevenue) * 100)) : 8;
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 group h-full justify-end">
                            <div class="text-2xs font-semibold text-slate-400 group-hover:text-indigo-600 transition truncate opacity-0 group-hover:opacity-100 mb-1">
                                {{ $data['formatted'] }}
                            </div>
                            <div class="w-full bg-slate-100 group-hover:bg-indigo-600 rounded-t-lg transition-all duration-300 relative" style="height: {{ $heightPercent }}%;">
                                <div class="absolute inset-0 bg-indigo-500 opacity-0 group-hover:opacity-10 rounded-t-lg pointer-events-none"></div>
                            </div>
                            <span class="text-xs font-medium text-slate-600 group-hover:text-indigo-700 transition mt-1 truncate">
                                {{ $data['short_day'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between mt-3 text-xs text-slate-400">
                    <span>* Arahkan kursor pada batang untuk melihat nominal harian</span>
                    <span>Pembaruan: Hari ini {{ now()->format('H:i') }} WIB</span>
                </div>
            </div>

            <!-- Status Ketersediaan Unit Konsol (1 Kolom) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-base text-slate-900">Utilisasi Unit Konsol</h3>
                        <a href="{{ route('units.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            Kelola Unit &rarr;
                        </a>
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Distribusi status operasional PlayStation secara keseluruhan.</p>

                    <div class="space-y-3.5">
                        <div class="flex items-center justify-between p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-bold text-emerald-900">Tersedia (Available)</span>
                            </div>
                            <span class="font-black text-sm text-emerald-800">{{ $unitsCount['available'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-indigo-50 border border-indigo-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="text-xs font-bold text-indigo-900">Sedang Digunakan (In Use)</span>
                            </div>
                            <span class="font-black text-sm text-indigo-800">{{ $unitsCount['in_use'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-amber-50 border border-amber-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                <span class="text-xs font-bold text-amber-900">Dipesan (Booked)</span>
                            </div>
                            <span class="font-black text-sm text-amber-800">{{ $unitsCount['booked'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-rose-50 border border-rose-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                <span class="text-xs font-bold text-rose-900">Perbaikan (Maintenance)</span>
                            </div>
                            <span class="font-black text-sm text-rose-800">{{ $unitsCount['maintenance'] }} Unit</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Total Unit Fisik:</span>
                    <span class="font-bold text-slate-800">{{ $unitsCount['total'] }} Konsol</span>
                </div>
            </div>
        </div>

        <!-- Baris Ketiga: Unit Konsol Terpopuler & Transaksi Sewa Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 5 Unit Konsol Paling Sering Disewa -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">5 Konsol Terpopuler</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Unit dengan frekuensi rental tertinggi.</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">Total Sesi</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($popularUnits as $index => $unit)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                    #{{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-slate-900">{{ $unit->name }}</h4>
                                    <p class="text-xs text-slate-500">
                                        Kode: <span class="font-mono">{{ $unit->code }}</span> &bull; Tipe: <span class="font-semibold text-indigo-600">{{ $unit->type }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-sm text-slate-800">{{ $unit->rentals_count }}</span>
                                <span class="text-xs text-slate-500 block">Penyewaan</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Belum ada riwayat transaksi rental untuk dianalisis.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 5 Transaksi Sewa Terbaru -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Transaksi Rental Terkini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">5 aktivitas penyewaan terbaru.</p>
                    </div>
                    <a href="{{ route('rentals.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Lihat Semua &rarr;
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentRentals as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-xs text-indigo-600 hover:underline">
                                        {{ $rental->rental_code }}
                                    </a>
                                    <span class="px-2 py-0.5 rounded text-2xs font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1">
                                    {{ $rental->customer->name }} &bull; <span class="text-slate-500">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-xs text-slate-900 block">{{ $rental->formatted_total_amount }}</span>
                                <span class="text-2xs text-slate-400">{{ $rental->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Belum ada aktivitas penyewaan terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
