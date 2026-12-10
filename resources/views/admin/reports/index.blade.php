<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Laporan Transaksi &amp; Pendapatan</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Manajerial &amp; Akuntansi"
            title="Laporan Transaksi &amp; Pendapatan"
            description="Rekapitulasi omzet keuangan, durasi pemakaian konsol PlayStation, dan rincian transaksi per periode."
        >
            <x-slot name="actions">
                <x-button variant="danger" size="sm" :href="route('admin.reports.pdf', request()->query())" target="_blank">
                    Ekspor PDF
                </x-button>
                <x-button variant="success" size="sm" :href="route('admin.reports.excel', request()->query())">
                    Ekspor Excel / CSV
                </x-button>
            </x-slot>
        </x-page-header>

        <!-- Filter Periode -->
        <x-card>
            <h2 class="text-xs font-bold text-muted uppercase tracking-wider mb-4">Filter Periode &amp; Kriteria Laporan</h2>
            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <div>
                    <x-label for="start_date" value="Tanggal Mulai" class="text-xs" />
                    <x-input id="start_date" type="date" name="start_date" :value="$filters['start_date']" />
                </div>
                <div>
                    <x-label for="end_date" value="Tanggal Selesai" class="text-xs" />
                    <x-input id="end_date" type="date" name="end_date" :value="$filters['end_date']" />
                </div>
                <div>
                    <x-label for="unit_type" value="Tipe Konsol" class="text-xs" />
                    <x-select id="unit_type" name="unit_type">
                        <option value="">Semua Tipe</option>
                        <option value="PS5" {{ $filters['unit_type'] === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ $filters['unit_type'] === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ $filters['unit_type'] === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                    </x-select>
                </div>
                <div>
                    <x-label for="status" value="Status Rental" class="text-xs" />
                    <x-select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ $filters['status'] === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="in_progress" {{ $filters['status'] === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="booked" {{ $filters['status'] === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="cancelled" {{ $filters['status'] === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </x-select>
                </div>
                <div>
                    <x-label for="payment_status" value="Status Bayar" class="text-xs" />
                    <x-select id="payment_status" name="payment_status">
                        <option value="">Semua Pembayaran</option>
                        <option value="paid" {{ $filters['payment_status'] === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="unpaid" {{ $filters['payment_status'] === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                    </x-select>
                </div>
                <div class="flex items-end gap-2">
                    <x-button type="submit" variant="accent" size="md" class="flex-1">Filter</x-button>
                    <x-button variant="secondary" size="md" :href="route('admin.reports.index')" title="Reset Filter">Reset</x-button>
                </div>
            </form>
        </x-card>

        <!-- Stat Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <x-stat-card label="Total Omzet Lunas" :value="'Rp ' . number_format($stats['total_revenue'], 0, ',', '.')" hint="Periode terfilter" icon="wallet" tone="success" />
            <x-stat-card label="Total Transaksi" :value="number_format($stats['total_rentals'], 0, ',', '.') . ' Sesi'" :hint="$stats['completed_count'] . ' sesi selesai'" icon="receipt" tone="neutral" />
            <x-stat-card label="Denda Keterlambatan" :value="'Rp ' . number_format($stats['total_penalty'], 0, ',', '.')" hint="Dari toleransi 10 mnt" icon="alert" tone="danger" />
            <x-stat-card label="Jam Pemakaian Konsol" :value="number_format($stats['total_hours'], 0, ',', '.') . ' Jam'" hint="Total utilisasi waktu" icon="clock" tone="primary" />
            <x-stat-card label="Rata-rata / Transaksi" :value="'Rp ' . number_format($stats['average_transaction'], 0, ',', '.')" hint="Per sesi penyewaan" icon="chart" tone="accent" class="col-span-2 sm:col-span-1" />
        </div>

        <!-- Tabel Rincian -->
        @if ($rentals->isEmpty())
            <x-empty-state title="Tidak ada transaksi ditemukan" description="Coba sesuaikan rentang tanggal atau kriteria filter yang Anda pilih." />
        @else
            <x-table :headers="['Kode & Tanggal', 'Pelanggan', 'Konsol & Paket', 'Waktu Sewa', 'Tarif Dasar', 'Denda', 'Total Tagihan', 'Status Sewa', 'Status Bayar', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($rentals as $rental)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-xs text-primary">{{ $rental->rental_code }}</span>
                                <x-badge :status="$rental->status" size="sm" />
                            </div>
                            <p class="text-xs text-ink font-semibold">{{ $rental->customer->name ?? '-' }} &bull; {{ $rental->unit->name ?? '-' }}</p>
                            <div class="flex items-center justify-between pt-2 border-t border-line/60">
                                <span class="font-display font-bold text-ink">{{ $rental->formatted_total_amount }}</span>
                                <a href="{{ route('rentals.show', $rental) }}" class="text-xs font-bold text-primary hover:underline">Detail &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($rentals as $rental)
                    <tr class="hover:bg-surface-2 transition-colors text-xs">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <div class="font-mono font-bold text-primary">{{ $rental->rental_code }}</div>
                            <div class="text-muted">{{ $rental->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-ink">{{ $rental->customer->name ?? '-' }}</div>
                            <div class="text-muted font-mono">{{ $rental->customer->phone ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-ink">{{ $rental->unit->name ?? '-' }}</div>
                            <div class="text-muted">[{{ $rental->unit->type ?? '-' }}] {{ $rental->package->name ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <div class="font-medium text-ink">
                                {{ $rental->start_time ? $rental->start_time->format('d/m H:i') : '-' }} s/d
                                {{ $rental->planned_end_time ? $rental->planned_end_time->format('H:i') : '-' }}
                            </div>
                            <div class="text-muted">{{ $rental->package ? $rental->package->duration_hours . ' Jam' : '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-right font-medium text-ink">{{ $rental->formatted_package_price }}</td>
                        <td class="px-5 py-3.5 text-right font-medium {{ $rental->penalty_amount > 0 ? 'text-red-700 font-bold' : 'text-muted' }}">{{ $rental->formatted_penalty }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-ink">{{ $rental->formatted_total_amount }}</td>
                        <td class="px-5 py-3.5 text-center"><x-badge :status="$rental->status" size="sm" /></td>
                        <td class="px-5 py-3.5 text-center"><x-badge :status="$rental->payment_status" size="sm" /></td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('rentals.show', $rental) }}" class="text-primary font-bold hover:underline">Detail &rarr;</a>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$rentals" />
        @endif
    </div>
</x-app-layout>
