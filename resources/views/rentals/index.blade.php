<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Transaksi Rental PlayStation</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Operasional Kasir"
            title="Transaksi Rental PlayStation"
            description="Kelola operasional sewa PlayStation, pantau sesi bermain konsol, dan catat transaksi walk-in kasir."
        >
            <x-slot name="actions">
                @can('rentals.create')
                    <x-button variant="primary" size="sm" :href="route('rentals.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Sewa Baru (Walk-in)
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <!-- Statistik Transaksi -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-stat-card label="Sewa Hari Ini" :value="$stats['today_total']" icon="receipt" tone="neutral" />
            <x-stat-card label="Sedang Bermain" :value="$stats['in_progress']" icon="play" tone="warning" />
            <x-stat-card label="Booking Terjadwal" :value="$stats['booked']" icon="calendar" tone="accent" />
            <x-stat-card label="Selesai Hari Ini" :value="$stats['completed_today']" icon="check-circle" tone="success" />
        </div>

        <!-- Filter Bar -->
        <x-card padding="sm">
            <form method="GET" action="{{ route('rentals.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari kode invoice TRX, nama pelanggan, atau nama unit..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>

                <div class="w-full md:w-44">
                    <x-select name="status">
                        <option value="">Semua Status Sewa</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </x-select>
                </div>

                <div class="w-full md:w-40">
                    <x-select name="payment_status">
                        <option value="">Semua Bayar</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                    </x-select>
                </div>

                <div class="w-full md:w-40">
                    <x-input type="date" name="date" :value="request('date')" />
                </div>

                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Filter</x-button>
                    @if (request()->hasAny(['search', 'status', 'payment_status', 'date']))
                        <x-button variant="secondary" size="md" :href="route('rentals.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <!-- Tabel Transaksi -->
        @if ($rentals->isEmpty())
            <x-empty-state title="Belum ada transaksi rental" description="Tidak ada transaksi yang sesuai dengan filter saat ini.">
                @can('rentals.create')
                    <x-button variant="primary" size="sm" :href="route('rentals.create')">+ Walk-in Sewa Baru</x-button>
                @endcan
            </x-empty-state>
        @else
            <x-table :headers="['Kode Transaksi', 'Konsol & Paket', 'Pelanggan', 'Jadwal Main', 'Total Biaya', 'Status Rental', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($rentals as $rental)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-bold text-sm text-primary">{{ $rental->rental_code }}</span>
                                <x-badge :status="$rental->status" size="sm" />
                            </div>
                            <div class="text-xs text-muted">
                                <strong class="text-ink">{{ $rental->customer->name }}</strong> &bull; {{ $rental->unit->name }} ({{ $rental->package->name }})
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-line/60">
                                <div class="flex items-center gap-2">
                                    <span class="font-display font-bold text-ink">{{ $rental->formatted_total_amount }}</span>
                                    <x-badge :status="$rental->payment_status" size="sm" />
                                </div>
                                <a href="{{ route('rentals.show', $rental) }}" class="text-xs font-bold text-primary hover:underline">Kelola &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($rentals as $rental)
                    <tr class="hover:bg-surface-2 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-mono font-bold text-ink">{{ $rental->rental_code }}</div>
                            <div class="text-xs text-muted mt-0.5">{{ $rental->rental_type_label }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $rental->unit->name }}</div>
                            <div class="text-xs text-muted">{{ $rental->unit->type }} &bull; {{ $rental->package->name }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $rental->customer->name }}</div>
                            <div class="text-xs text-muted">{{ $rental->customer->phone }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="text-xs font-semibold text-ink">{{ $rental->start_time->translatedFormat('d M Y') }}</div>
                            <div class="text-xs text-muted font-mono">{{ $rental->start_time->format('H:i') }} - {{ $rental->planned_end_time->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-display font-bold text-ink">{{ $rental->formatted_total_amount }}</div>
                            <div class="mt-1">
                                <x-badge :status="$rental->payment_status" size="sm" />
                            </div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1 items-start">
                                <x-badge :status="$rental->status" size="sm" />
                                @if ($rental->needs_refund)
                                    <x-badge :refund="true" size="sm" />
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <x-button variant="secondary" size="sm" :href="route('rentals.show', $rental)">Kelola &rarr;</x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$rentals" />
        @endif
    </div>
</x-app-layout>
