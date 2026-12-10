<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Pusat Kendali Operasional Rental</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Meja Kasir & Operasional"
            title="Pusat Kendali Operasional Rental"
            description="Selamat bertugas, {{ Auth::user()->name }}. Pantau konsol aktif, antrean booking, dan walk-in kasir."
        >
            <x-slot name="actions">
                <x-button variant="primary" size="sm" :href="route('rentals.create')">
                    + Walk-in Sewa Baru
                </x-button>
                <x-button variant="secondary" size="sm" :href="route('customers.create')">
                    + Pelanggan Baru
                </x-button>
            </x-slot>
        </x-page-header>

        <!-- Statistik Hari Ini (Klik untuk filter langsung) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card
                label="Kas Masuk Hari Ini"
                :value="'Rp ' . number_format($cashierTodayTotal, 0, ',', '.')"
                :hint="'Dari ' . $cashierTransactionsCount . ' pembayaran kasir'"
                icon="wallet"
                tone="primary"
                :href="route('rentals.index', ['payment_status' => 'paid', 'date' => today()->toDateString()])"
            />
            <x-stat-card
                label="Sedang Bermain"
                :value="$activeSessions->count() . ' Unit'"
                hint="Lihat konsol aktif"
                icon="play"
                tone="warning"
                :href="route('rentals.index', ['status' => 'in_progress'])"
            />
            <x-stat-card
                label="Booking Hari Ini"
                :value="$todayBookings->count() . ' Pesanan'"
                hint="Lihat antrean booking"
                icon="calendar"
                tone="accent"
                :href="route('rentals.index', ['status' => 'booked', 'date' => today()->toDateString()])"
            />
            <x-stat-card
                label="Tagihan Belum Lunas"
                :value="$unpaidRentalsCount"
                hint="Lihat tagihan belum lunas"
                icon="alert"
                tone="danger"
                :href="route('rentals.index', ['payment_status' => 'unpaid'])"
            />
        </div>

        <!-- Penanda Perlu Refund -->
        @if (isset($needsRefundRentals) && $needsRefundRentals->isNotEmpty())
            <x-card padding="sm" class="border-l-4 border-l-red-600 bg-status-maintenance-bg/40">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-badge :refund="true" size="sm" />
                            <h2 class="font-display font-bold text-base text-ink">Perlu Refund ({{ $needsRefundRentals->count() }} Transaksi)</h2>
                        </div>
                        <p class="text-xs text-muted mt-1">Transaksi dibatalkan yang masih memiliki pembayaran bersih untuk dikembalikan secara manual.</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($needsRefundRentals as $refRental)
                        <a href="{{ route('rentals.show', $refRental) }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-surface border border-line text-xs font-semibold text-ink hover:border-primary transition-colors">
                            <span class="font-mono text-primary">{{ $refRental->rental_code }}</span>
                            <span>({{ $refRental->customer->name ?? '-' }})</span>
                            <span class="font-bold">Rp {{ number_format($refRental->net_paid, 0, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>
            </x-card>
        @endif

        <!-- Sesi Aktif Bermain -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="type-h2 text-ink">Konsol Sedang Digunakan (In Progress)</h2>
                    <p class="text-xs text-muted">Pantau sisa waktu, keterlambatan, dan status tagihan.</p>
                </div>
                <x-badge status="in_progress" :label="$activeSessions->count() . ' Sesi Aktif'" size="sm" />
            </div>

            @if ($activeSessions->isEmpty())
                <x-empty-state title="Belum ada konsol yang aktif" description="Gunakan tombol + Walk-in Sewa Baru atau mulai sesi dari antrean booking." />
            @else
                <x-table :headers="['Konsol & Kode', 'Pelanggan', 'Paket Sewa', 'Mulai Aktual', 'Rencana Selesai', 'Tagihan', 'Aksi Kasir']">
                    <x-slot name="mobile">
                        @foreach ($activeSessions as $rental)
                            @php $isOverdue = now()->gt($rental->planned_end_time); @endphp
                            <div class="p-4 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <p class="font-bold text-ink">{{ $rental->unit->name }}</p>
                                        <p class="text-xs text-muted font-mono">{{ $rental->unit->code }} &bull; {{ $rental->unit->type }}</p>
                                    </div>
                                    @if ($isOverdue)
                                        <x-badge :overdue="true" size="sm" />
                                    @else
                                        <x-badge :status="$rental->payment_status" size="sm" />
                                    @endif
                                </div>
                                <div class="text-xs text-muted">
                                    <strong class="text-ink">{{ $rental->customer->name }}</strong> &bull; {{ $rental->package->name }}
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-line/60 text-xs">
                                    <div>
                                        <span class="font-mono font-bold text-ink">Selesai {{ $rental->planned_end_time->format('H:i') }} WIB</span>
                                        @if ($isOverdue)
                                            <span class="block font-bold text-red-700">Melewati Waktu! Toleransi 10 mnt</span>
                                            @if ($rental->estimated_penalty > 0)
                                                <span class="block font-bold text-red-700">Est. Denda: Rp {{ number_format($rental->estimated_penalty, 0, ',', '.') }}</span>
                                            @endif
                                        @endif
                                    </div>
                                    <x-button variant="primary" size="sm" :href="route('rentals.show', $rental)">Kelola Sesi &rarr;</x-button>
                                </div>
                            </div>
                        @endforeach
                    </x-slot>

                    @foreach ($activeSessions as $rental)
                        @php $isOverdue = now()->gt($rental->planned_end_time); @endphp
                        <tr class="hover:bg-surface-2 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-ink">{{ $rental->unit->name }}</div>
                                <div class="text-xs text-muted font-mono">{{ $rental->unit->code }} &bull; {{ $rental->unit->type }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-ink">{{ $rental->customer->name }}</div>
                                <div class="text-xs text-muted">{{ $rental->customer->phone }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-xs font-bold text-primary">{{ $rental->package->name }}</span>
                                <div class="text-[11px] text-muted">{{ $rental->package->duration_hours }} Jam</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-ink">
                                {{ $rental->actual_start_time ? $rental->actual_start_time->format('H:i') . ' WIB' : '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="font-mono font-bold text-xs text-ink">{{ $rental->planned_end_time->format('H:i') }} WIB</span>
                                @if ($isOverdue)
                                    <span class="block text-[11px] font-bold text-red-700 mt-0.5">Melewati Waktu!</span>
                                    <span class="block text-[10px] text-muted">Toleransi 10 mnt, denda per jam</span>
                                    @if ($rental->estimated_penalty > 0)
                                        <span class="block text-[10px] font-bold text-red-700">Est. Denda: Rp {{ number_format($rental->estimated_penalty, 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    <span class="block text-[11px] text-muted">Sisa {{ now()->diffForHumans($rental->planned_end_time, true) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge :status="$rental->payment_status" size="sm" />
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <x-button variant="secondary" size="sm" :href="route('rentals.show', $rental)">Kelola Sesi &rarr;</x-button>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </div>

        <!-- Antrean Booking & Papan Unit Siap Pakai -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-card padding="none" class="overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">Antrean Booking Hari Ini</h3>
                        <p class="text-xs text-muted mt-0.5">Pesanan booking yang dijadwalkan main hari ini.</p>
                    </div>
                    <x-badge status="booked" :label="$todayBookings->count() . ' Booking'" size="sm" />
                </div>
                <div class="divide-y divide-line max-h-80 overflow-y-auto">
                    @forelse ($todayBookings as $rental)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-surface-2 transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-ink bg-surface-2 border border-line px-2 py-0.5 rounded-sm">
                                        {{ $rental->start_time->format('H:i') }} WIB
                                    </span>
                                    <a href="{{ route('rentals.show', $rental) }}" class="font-semibold text-xs text-primary hover:underline">
                                        {{ $rental->rental_code }}
                                    </a>
                                </div>
                                <p class="text-xs font-bold text-ink mt-1 truncate">
                                    {{ $rental->customer->name }} &bull; <span class="font-normal text-muted">{{ $rental->unit->name }}</span>
                                </p>
                            </div>
                            <x-button variant="success" size="sm" :href="route('rentals.show', $rental)">Mulai Sesi</x-button>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-muted">
                            Tidak ada jadwal booking tersisa untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </x-card>

            <x-card padding="none" class="overflow-hidden">
                <div class="p-5 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 class="type-h3 text-ink">Konsol Siap Pakai</h3>
                        <p class="text-xs text-muted mt-0.5">Unit yang siap disewakan langsung untuk pelanggan walk-in.</p>
                    </div>
                    <x-badge status="available" :label="$availableUnits->count() . ' Siap'" size="sm" />
                </div>
                <div class="p-4 grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-80 overflow-y-auto">
                    @forelse ($availableUnits as $unit)
                        <div class="p-3.5 rounded-md border border-line bg-surface-2 hover:border-primary transition-colors flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[10px] font-bold uppercase text-accent">{{ $unit->type }}</span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                </div>
                                <h4 class="font-bold text-xs text-ink mt-1.5 truncate">{{ $unit->name }}</h4>
                                <p class="text-[11px] text-muted font-mono">{{ $unit->code }}</p>
                            </div>
                            <x-button variant="primary" size="sm" class="w-full mt-3" :href="route('rentals.create', ['unit_id' => $unit->id])">
                                Sewa Unit
                            </x-button>
                        </div>
                    @empty
                        <div class="col-span-full p-6 text-center text-xs text-muted">
                            Semua konsol sedang terisi atau dalam masa perbaikan.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
