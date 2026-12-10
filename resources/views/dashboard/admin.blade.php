<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Ringkasan Eksekutif &amp; Analitik Bisnis</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Administrator &bull; {{ now()->translatedFormat('l, d F Y - H:i') }} WIB (Asia/Jakarta)"
            title="Ringkasan Eksekutif &amp; Analitik Bisnis"
            description="Halo kembali, {{ Auth::user()->name }}. Pantau omzet, utilisasi konsol, dan ritme transaksi hari ini."
        >
            <x-slot name="actions">
                <x-button variant="primary" size="sm" :href="route('admin.reports.index')">
                    <x-icon name="chart" class="w-4 h-4" />
                    Buka Laporan Keuangan
                </x-button>
            </x-slot>
        </x-page-header>

        <!-- KPI Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card
                label="Omzet Hari Ini"
                :value="'Rp ' . number_format($omzetToday, 0, ',', '.')"
                hint="Pemasukan real-time hari ini"
                icon="wallet"
                tone="primary"
            />
            <x-stat-card
                label="Omzet Bulan"
                :value="'Rp ' . number_format($omzetMonth, 0, ',', '.')"
                :hint="now()->translatedFormat('F Y')"
                icon="calendar"
                tone="accent"
            />
            <x-stat-card
                label="Transaksi"
                :value="number_format($totalRentals, 0, ',', '.')"
                :hint="$rentalsThisMonth . ' sesi bulan ini'"
                icon="play"
                tone="warning"
            />
            <x-stat-card
                label="Pengguna"
                :value="$totalCustomers"
                :hint="'Pelanggan • ' . $totalStaff . ' staf'"
                icon="users"
                tone="success"
            />
        </div>

        <!-- Grafik Pendapatan & Utilisasi Unit -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <x-card class="lg:col-span-7">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="type-h3 text-ink">Tren Pendapatan Harian (7 Hari Terakhir)</h2>
                        <p class="text-xs text-muted mt-0.5">Fluktuasi omzet kasir rental sepekan ke belakang.</p>
                    </div>
                    <span class="text-xs font-bold text-muted bg-surface-2 border border-line px-2.5 py-1 rounded-full">IDR</span>
                </div>

                <div class="h-52 flex items-end justify-between gap-3 pt-6 pb-2 border-b border-line">
                    @foreach ($dailyRevenues as $data)
                        @php $heightPercent = $maxRevenue > 0 ? max(10, round(($data['revenue'] / $maxRevenue) * 100)) : 10; @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 group h-full justify-end">
                            <div class="text-[11px] font-bold text-primary transition truncate opacity-0 group-hover:opacity-100">
                                {{ $data['formatted'] }}
                            </div>
                            <div class="w-full bg-accent/25 group-hover:bg-primary rounded-t-md transition-all duration-200" style="height: {{ $heightPercent }}%;"></div>
                            <span class="text-xs font-semibold text-muted group-hover:text-ink truncate">
                                {{ $data['short_day'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between mt-3 text-xs text-muted">
                    <span>Arahkan kursor pada batang untuk detail nominal</span>
                    <span>Update {{ now()->format('H:i') }} WIB</span>
                </div>
            </x-card>

            <x-card class="lg:col-span-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="type-h3 text-ink">Utilisasi Unit Konsol</h2>
                        <a href="{{ route('units.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola Unit &rarr;</a>
                    </div>
                    <p class="text-xs text-muted mb-5">Distribusi status operasional PlayStation saat ini.</p>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-md bg-surface-2 border border-line">
                            <x-badge status="available" label="Tersedia (Available)" size="sm" />
                            <span class="font-display font-bold text-ink">{{ $unitsCount['available'] }} Unit</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-md bg-surface-2 border border-line">
                            <x-badge status="in_use" label="Sedang Digunakan (In Use)" size="sm" />
                            <span class="font-display font-bold text-ink">{{ $unitsCount['in_use'] }} Unit</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-md bg-surface-2 border border-line">
                            <x-badge status="booked" label="Dipesan (Booked)" size="sm" />
                            <span class="font-display font-bold text-ink">{{ $unitsCount['booked'] }} Unit</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-md bg-surface-2 border border-line">
                            <x-badge status="maintenance" label="Perbaikan (Maintenance)" size="sm" />
                            <span class="font-display font-bold text-ink">{{ $unitsCount['maintenance'] }} Unit</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-line flex items-center justify-between text-xs text-muted">
                    <span>Total Unit Fisik</span>
                    <span class="font-display font-bold text-ink">{{ $unitsCount['total'] }} Konsol</span>
                </div>
            </x-card>
        </div>

        <!-- 5 Konsol Terpopuler & Transaksi Terkini -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-card padding="none" class="overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">5 Konsol Terpopuler</h3>
                        <p class="text-xs text-muted mt-0.5">Unit dengan frekuensi rental tertinggi.</p>
                    </div>
                    <span class="text-xs font-semibold text-muted bg-surface-2 border border-line px-2.5 py-1 rounded-full">Total Sesi</span>
                </div>
                <div class="divide-y divide-line">
                    @forelse ($popularUnits as $index => $unit)
                        <div class="p-4 flex items-center justify-between hover:bg-surface-2 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-md flex items-center justify-center text-xs font-bold font-display {{ $index === 0 ? 'bg-primary text-primary-contrast' : 'bg-surface-2 border border-line text-ink' }}">
                                    #{{ $index + 1 }}
                                </span>
                                <div>
                                    <h4 class="font-bold text-sm text-ink">{{ $unit->name }}</h4>
                                    <p class="text-xs text-muted">Kode: <span class="font-mono">{{ $unit->code }}</span> &bull; {{ $unit->type }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-bold text-base text-ink">{{ $unit->rentals_count }}</span>
                                <span class="text-[11px] text-muted block">Penyewaan</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-muted">Belum ada riwayat transaksi rental untuk dianalisis.</div>
                    @endforelse
                </div>
            </x-card>

            <x-card padding="none" class="overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">Transaksi Rental Terkini</h3>
                        <p class="text-xs text-muted mt-0.5">5 aktivitas penyewaan terbaru.</p>
                    </div>
                    <a href="{{ route('rentals.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="divide-y divide-line">
                    @forelse ($recentRentals as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-surface-2 transition-colors">
                            <div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-xs text-primary hover:underline">{{ $rental->rental_code }}</a>
                                    <x-badge :status="$rental->status" size="sm" />
                                </div>
                                <p class="text-xs text-ink mt-1">
                                    <strong>{{ $rental->customer->name }}</strong> &bull; <span class="text-muted">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-bold text-sm text-ink block">{{ $rental->formatted_total_amount }}</span>
                                <span class="text-[11px] text-muted">{{ $rental->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-muted">Belum ada aktivitas penyewaan terbaru.</div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
