<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="ID: {{ $customer->code }}"
            title="Halo, {{ Auth::user()->name }}!"
            description="Siap lanjut main? Pantau sesi aktif dan booking konsol favoritmu di sini."
            class="mb-0"
        >
            <x-slot name="actions">
                <x-button variant="primary" :href="route('customer.bookings.create')">
                    <x-icon name="plus" class="w-4 h-4" />
                    Booking Rental Baru
                </x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6">
        <!-- Sesi Aktif / Booking Terdekat -->
        @if ($myActiveRentals->isNotEmpty())
            <section class="space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-muted">Sesi Rental Aktif Anda</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($myActiveRentals as $activeRental)
                        <x-card variant="raised" class="border-primary/40 flex flex-col justify-between gap-4">
                            <div class="flex items-center justify-between gap-2">
                                <x-badge :status="$activeRental->status" />
                                <span class="text-xs font-mono font-bold text-muted">{{ $activeRental->rental_code }}</span>
                            </div>

                            <div>
                                <h3 class="type-h2 text-ink">{{ $activeRental->unit->name }} ({{ $activeRental->unit->type }})</h3>
                                <p class="text-xs text-muted mt-1">
                                    Paket: <strong class="text-ink">{{ $activeRental->package->name }}</strong> &bull; {{ $activeRental->package->duration_hours }} Jam
                                </p>
                            </div>

                            <div class="pt-3 border-t border-line flex items-center justify-between">
                                <div class="text-xs">
                                    <span class="block text-muted">Jadwal Selesai</span>
                                    <strong class="font-display text-sm text-ink">{{ $activeRental->planned_end_time->translatedFormat('H:i') }} WIB</strong>
                                </div>
                                <x-button variant="primary" size="sm" :href="route('customer.bookings.show', $activeRental)">
                                    Lihat Rincian &rarr;
                                </x-button>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Statistik Bermain -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="Total Pesanan" :value="$totalBookings . ' Kali'" icon="receipt" tone="neutral" />
            <x-stat-card label="Selesai Main" :value="$completedBookings . ' Sesi'" icon="check-circle" tone="success" />
            <x-stat-card label="Estimasi Waktu Main" :value="$totalHoursPlayed . ' Jam'" icon="clock" tone="primary" />
            <x-stat-card label="Total Pengeluaran" :value="'Rp ' . number_format($totalSpent, 0, ',', '.')" icon="wallet" tone="accent" />
        </div>

        <!-- Riwayat Terakhir & Rekomendasi Paket -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <x-card padding="none" class="lg:col-span-7 overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">Riwayat Rental Terakhir</h3>
                        <p class="text-xs text-muted mt-0.5">3 aktivitas penyewaan PlayStation Anda sebelumnya.</p>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="text-xs font-bold text-primary hover:underline">
                        Semua Riwayat &rarr;
                    </a>
                </div>
                <div class="divide-y divide-line">
                    @forelse ($recentBookings as $rental)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-surface-2/60 transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono font-bold text-xs text-primary">{{ $rental->rental_code }}</span>
                                    <x-badge :status="$rental->status" size="sm" />
                                </div>
                                <p class="text-sm font-semibold text-ink mt-1 truncate">
                                    {{ $rental->unit->name }} &bull; <span class="text-muted font-normal">{{ $rental->package->name }}</span>
                                </p>
                                <span class="text-xs text-muted">{{ $rental->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-display font-bold text-sm text-ink block">{{ $rental->formatted_total_amount }}</span>
                                <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs font-bold text-primary hover:underline">
                                    Rincian &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-sm text-muted">Belum ada riwayat sewa. Yuk pilih konsol favorit dan mulai sesi pertamamu!</p>
                            <x-button variant="primary" size="sm" class="mt-4" :href="route('customer.bookings.create')">
                                Buat Booking Pertama
                            </x-button>
                        </div>
                    @endforelse
                </div>
            </x-card>

            <x-card padding="none" class="lg:col-span-5 overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">Rekomendasi Paket Hemat</h3>
                        <p class="text-xs text-muted mt-0.5">Paket favorit dengan tarif terbaik.</p>
                    </div>
                    <a href="{{ route('catalog.packages') }}" class="text-xs font-bold text-accent hover:underline">
                        Semua Paket &rarr;
                    </a>
                </div>
                <div class="divide-y divide-line">
                    @forelse ($recommendedPackages ?? [] as $pkg)
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-[11px] font-bold uppercase text-accent">{{ $pkg->console_type_label }}</span>
                                <p class="text-sm font-bold text-ink truncate">{{ $pkg->name }}</p>
                                <p class="text-xs text-muted">{{ $pkg->duration_hours }} Jam</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-display font-bold text-primary">{{ $pkg->formatted_price }}</p>
                                <a href="{{ route('customer.bookings.create', ['package_id' => $pkg->id]) }}" class="text-xs font-semibold text-ink hover:text-primary">
                                    Pilih &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted">
                            Lihat seluruh tarif di <a href="{{ route('catalog.packages') }}" class="text-primary underline">Katalog Paket</a>.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
