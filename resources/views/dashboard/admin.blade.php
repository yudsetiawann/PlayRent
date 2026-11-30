<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-berry-100 text-berry-700 border border-berry-100">
                        Administrator
                    </span>
                    <span class="text-xs font-medium text-espresso-500 hidden sm:inline">
                        {{ now()->translatedFormat('l, d F Y - H:i') }} WIB (Asia/Jakarta)
                    </span>
                </div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight mt-1">
                    Ringkasan Eksekutif &amp; Analitik Bisnis
                </h2>
                <p class="text-sm text-espresso-700 mt-0.5">
                    Halo kembali, <strong>{{ Auth::user()->name }}</strong>. Pantau omzet, utilisasi konsol, dan ritme transaksi hari ini.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.index') }}" class="pr-btn-primary text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Buka Laporan Keuangan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Asymmetric KPI Row: Featured Omzet Hari Ini (5 cols) + 3 Metrics (7 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Featured KPI: Omzet Hari Ini -->
            <div class="lg:col-span-5 bg-gradient-to-br from-[#2B1B22] to-[#4A282B] text-white rounded-[1.75rem] p-6 border border-[#5E3538] border-b-[4px] border-b-[#1B1015] shadow-warm-md flex flex-col justify-between pr-enter">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#FFB37B]">Omzet Hari Ini</span>
                    <span class="p-2.5 rounded-2xl bg-coral-500/20 text-coral-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <div class="my-4">
                    <p class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                        Rp {{ number_format($omzetToday, 0, ',', '.') }}
                    </p>
                </div>
                <div class="text-xs text-[#F7EDE0]/80 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sage-100 animate-pulse"></span>
                    <span>Pemasukan real-time per kasir hari ini</span>
                </div>
            </div>

            <!-- 3 Secondary KPIs -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="pr-card-tactile pr-card-hover p-5 flex flex-col justify-between pr-enter pr-enter-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Omzet Bulan</span>
                        <span class="p-2 rounded-xl bg-coral-50 text-coral-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                    </div>
                    <p class="font-display text-xl sm:text-2xl font-extrabold text-espresso-900 mt-3">
                        Rp {{ number_format($omzetMonth, 0, ',', '.') }}
                    </p>
                    <div class="mt-2 text-xs text-espresso-500">
                        {{ now()->translatedFormat('F Y') }}
                    </div>
                </div>

                <div class="pr-card-tactile pr-card-hover p-5 flex flex-col justify-between pr-enter pr-enter-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Transaksi</span>
                        <span class="p-2 rounded-xl bg-honey-100 text-honey-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="font-display text-2xl sm:text-3xl font-extrabold text-espresso-900 mt-3">
                        {{ number_format($totalRentals, 0, ',', '.') }}
                    </p>
                    <div class="mt-2 text-xs text-espresso-500">
                        <strong class="text-espresso-800">{{ $rentalsThisMonth }}</strong> sesi bulan ini
                    </div>
                </div>

                <div class="pr-card-tactile pr-card-hover p-5 flex flex-col justify-between pr-enter pr-enter-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-espresso-500 uppercase tracking-wider">Pengguna</span>
                        <span class="p-2 rounded-xl bg-sage-100 text-sage-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="font-display text-2xl sm:text-3xl font-extrabold text-espresso-900 mt-3">
                        {{ $totalCustomers }}
                    </p>
                    <div class="mt-2 text-xs text-espresso-500">
                        Pelanggan &bull; <strong class="text-espresso-800">{{ $totalStaff }}</strong> staf
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Kedua: Grafik Pendapatan 7 Hari & Status Unit Konsol -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Grafik Bar Visual Pendapatan 7 Hari Terakhir (7 cols) -->
            <div class="lg:col-span-7 pr-panel p-6 pr-enter pr-enter-2">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Tren Pendapatan Harian (7 Hari Terakhir)</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Fluktuasi omzet kasir rental sepekan ke belakang.</p>
                    </div>
                    <span class="text-xs font-bold text-espresso-700 bg-[#F7EDE0] px-3 py-1 rounded-full">
                        IDR
                    </span>
                </div>

                <!-- CSS Flexbox Bar Chart Visualizer -->
                <div class="h-56 flex items-end justify-between gap-3 pt-6 pb-2 border-b border-[#EFE2D0]">
                    @foreach($dailyRevenues as $data)
                        @php
                            $heightPercent = $maxRevenue > 0 ? max(10, round(($data['revenue'] / $maxRevenue) * 100)) : 10;
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 group h-full justify-end">
                            <div class="text-[11px] font-bold text-coral-600 transition truncate opacity-0 group-hover:opacity-100 mb-1">
                                {{ $data['formatted'] }}
                            </div>
                            <div class="w-full bg-[#F4E6D4] group-hover:bg-coral-500 rounded-t-2xl transition-all duration-300 relative" style="height: {{ $heightPercent }}%;"></div>
                            <span class="text-xs font-semibold text-espresso-700 group-hover:text-coral-600 transition mt-1 truncate">
                                {{ $data['short_day'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between mt-3 text-xs text-espresso-500">
                    <span>Arahkan kursor pada batang untuk detail nominal</span>
                    <span>Update {{ now()->format('H:i') }} WIB</span>
                </div>
            </div>

            <!-- Status Ketersediaan Unit Konsol (5 cols) -->
            <div class="lg:col-span-5 pr-panel p-6 flex flex-col justify-between pr-enter pr-enter-3">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-display font-bold text-lg text-espresso-900">Utilisasi Unit Konsol</h3>
                        <a href="{{ route('units.index') }}" class="text-xs font-bold text-coral-600 hover:text-coral-700">
                            Kelola Unit &rarr;
                        </a>
                    </div>
                    <p class="text-xs text-espresso-500 mb-5">Distribusi status operasional PlayStation saat ini.</p>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-sage-50 border border-sage-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-sage-600"></span>
                                <span class="text-xs font-bold text-sage-700">Tersedia (Available)</span>
                            </div>
                            <span class="font-display font-extrabold text-base text-sage-700">{{ $unitsCount['available'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-coral-50 border border-coral-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-coral-500 animate-pulse"></span>
                                <span class="text-xs font-bold text-coral-700">Sedang Digunakan (In Use)</span>
                            </div>
                            <span class="font-display font-extrabold text-base text-coral-700">{{ $unitsCount['in_use'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-honey-50 border border-honey-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-honey-600"></span>
                                <span class="text-xs font-bold text-honey-700">Dipesan (Booked)</span>
                            </div>
                            <span class="font-display font-extrabold text-base text-honey-700">{{ $unitsCount['booked'] }} Unit</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-[#FCECEC] border border-[#F5CACA]">
                            <div class="flex items-center gap-2.5">
                                <span class="w-3 h-3 rounded-full bg-[#C9362B]"></span>
                                <span class="text-xs font-bold text-[#9E241B]">Perbaikan (Maintenance)</span>
                            </div>
                            <span class="font-display font-extrabold text-base text-[#9E241B]">{{ $unitsCount['maintenance'] }} Unit</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-[#EFE2D0] flex items-center justify-between text-xs text-espresso-500">
                    <span>Total Unit Fisik</span>
                    <span class="font-display font-bold text-espresso-900">{{ $unitsCount['total'] }} Konsol</span>
                </div>
            </div>
        </div>

        <!-- Baris Ketiga: Unit Konsol Terpopuler & Transaksi Sewa Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 5 Unit Konsol Paling Sering Disewa -->
            <div class="pr-panel overflow-hidden pr-enter pr-enter-3">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">5 Konsol Terpopuler</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Unit dengan frekuensi rental tertinggi.</p>
                    </div>
                    <span class="text-xs font-bold text-espresso-700 bg-[#F7EDE0] px-2.5 py-1 rounded-full">Total Sesi</span>
                </div>
                <div class="divide-y divide-[#F2E6D7]">
                    @forelse($popularUnits as $index => $unit)
                        <div class="p-4 flex items-center justify-between hover:bg-[#FFF6EA]/70 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-extrabold font-display {{ $index === 0 ? 'bg-coral-500 text-white' : 'bg-[#F7EDE0] text-espresso-700' }}">
                                    #{{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-espresso-900">{{ $unit->name }}</h4>
                                    <p class="text-xs text-espresso-500">
                                        Kode: <span class="font-mono">{{ $unit->code }}</span> &bull; <span class="font-semibold text-coral-600">{{ $unit->type }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-extrabold text-base text-espresso-900">{{ $unit->rentals_count }}</span>
                                <span class="text-[11px] text-espresso-500 block">Penyewaan</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center flex flex-col items-center gap-2">
                            <x-mascot mood="search" size="sm" />
                            <p class="text-xs text-espresso-500">Belum ada riwayat transaksi rental untuk dianalisis.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 5 Transaksi Sewa Terbaru -->
            <div class="pr-panel overflow-hidden pr-enter pr-enter-4">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Transaksi Rental Terkini</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">5 aktivitas penyewaan terbaru.</p>
                    </div>
                    <a href="{{ route('rentals.index') }}" class="text-xs font-bold text-coral-600 hover:text-coral-700">
                        Lihat Semua &rarr;
                    </a>
                </div>
                <div class="divide-y divide-[#F2E6D7]">
                    @forelse($recentRentals as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-[#FFF6EA]/70 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-xs text-coral-600 hover:underline">
                                        {{ $rental->rental_code }}
                                    </a>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </div>
                                <p class="text-xs text-espresso-700 mt-1">
                                    <strong>{{ $rental->customer->name }}</strong> &bull; <span class="text-espresso-500">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-bold text-sm text-espresso-900 block">{{ $rental->formatted_total_amount }}</span>
                                <span class="text-[11px] text-espresso-500">{{ $rental->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center flex flex-col items-center gap-2">
                            <x-mascot mood="chill" size="sm" />
                            <p class="text-xs text-espresso-500">Belum ada aktivitas penyewaan terbaru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
