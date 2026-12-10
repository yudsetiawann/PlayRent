<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="Portal Pelanggan"
            title="Riwayat Sewa Saya"
            description="Pantau seluruh riwayat sewa PlayStation, status booking, dan unduh struk pembayaran Anda."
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
        <!-- Statistik -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-stat-card label="Total Pesanan" :value="$stats['total'] . ' Kali'" icon="receipt" tone="neutral" />
            <x-stat-card label="Menunggu Main" :value="$stats['booked']" icon="calendar" tone="accent" />
            <x-stat-card label="Sedang Jalan" :value="$stats['in_progress']" icon="play" tone="warning" />
            <x-stat-card label="Selesai Main" :value="$stats['completed']" icon="check-circle" tone="success" />
        </div>

        <!-- Filter Bar & Status Chips -->
        <x-card padding="sm">
            <div class="flex flex-wrap items-center gap-2 mb-3 pb-3 border-b border-line">
                <x-chip :href="route('customer.bookings.index', ['search' => request('search')])" :active="!request('status')">Semua</x-chip>
                <x-chip :href="route('customer.bookings.index', ['status' => 'booked', 'search' => request('search')])" :active="request('status') === 'booked'">Booked</x-chip>
                <x-chip :href="route('customer.bookings.index', ['status' => 'in_progress', 'search' => request('search')])" :active="request('status') === 'in_progress'">Sedang Main</x-chip>
                <x-chip :href="route('customer.bookings.index', ['status' => 'completed', 'search' => request('search')])" :active="request('status') === 'completed'">Selesai</x-chip>
                <x-chip :href="route('customer.bookings.index', ['status' => 'cancelled', 'search' => request('search')])" :active="request('status') === 'cancelled'">Dibatalkan</x-chip>
            </div>

            <form method="GET" action="{{ route('customer.bookings.index') }}" class="flex flex-col sm:flex-row gap-3">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari kode booking TRX atau nama konsol..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Cari</x-button>
                    @if (request()->hasAny(['search', 'status']))
                        <x-button variant="secondary" size="md" :href="route('customer.bookings.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <!-- Daftar Riwayat (Mobile Cards + Desktop Table) -->
        @if ($rentals->isEmpty())
            <x-empty-state
                title="Belum ada riwayat sewa"
                description="Mulai pesan unit PlayStation favoritmu dan riwayat transaksi akan muncul di sini."
            >
                <x-button variant="primary" size="sm" :href="route('customer.bookings.create')">
                    Booking Rental Baru
                </x-button>
            </x-empty-state>
        @else
            <x-table :headers="['Kode Transaksi', 'Unit Konsol', 'Paket Sewa', 'Jadwal Bermain', 'Total Biaya', 'Status', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($rentals as $rental)
                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-bold text-sm text-primary">{{ $rental->rental_code }}</span>
                                <x-badge :status="$rental->status" size="sm" />
                            </div>
                            <div>
                                <p class="font-display font-bold text-ink">{{ $rental->unit->name }} <span class="text-xs font-normal text-muted">({{ $rental->unit->type }})</span></p>
                                <p class="text-xs text-muted">{{ $rental->package->name }} &bull; {{ $rental->start_time->translatedFormat('d M Y, H:i') }} WIB</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-line/60">
                                <div class="flex items-center gap-2">
                                    <span class="font-display font-bold text-ink">{{ $rental->formatted_total_amount }}</span>
                                    <x-badge :status="$rental->payment_status" size="sm" />
                                </div>
                                <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs font-bold text-primary hover:underline">
                                    Rincian &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($rentals as $rental)
                    <tr class="hover:bg-surface-2/60 transition-colors">
                        <td class="px-5 py-4 font-mono font-bold text-primary whitespace-nowrap">
                            {{ $rental->rental_code }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-semibold text-ink">{{ $rental->unit->name }}</div>
                            <div class="text-xs text-muted font-mono">{{ $rental->unit->type }} &bull; {{ $rental->unit->code }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $rental->package->name }}</div>
                            <div class="text-xs text-muted">{{ $rental->package->duration_hours }} Jam</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-semibold text-ink">{{ $rental->start_time->translatedFormat('d M Y') }}</div>
                            <div class="text-xs text-muted font-mono">{{ $rental->start_time->translatedFormat('H:i') }} - {{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-display font-bold text-ink">{{ $rental->formatted_total_amount }}</div>
                            <div class="mt-1">
                                <x-badge :status="$rental->payment_status" size="sm" />
                            </div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <x-badge :status="$rental->status" size="sm" />
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs font-bold text-primary hover:underline">
                                    Rincian &rarr;
                                </a>
                                @if ($rental->payments->isNotEmpty())
                                    <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="p-1.5 rounded-sm bg-surface-2 border border-line text-ink hover:border-accent" title="Unduh Struk PDF" aria-label="Unduh Struk PDF">
                                        <x-icon name="receipt" class="w-4 h-4" />
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$rentals" />
        @endif
    </div>
</x-app-layout>
