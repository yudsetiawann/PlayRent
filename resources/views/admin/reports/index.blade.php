<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                        Manajerial & Akuntansi
                    </span>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        Laporan Transaksi & Pendapatan
                    </h2>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Rekapitulasi omzet keuangan, durasi pemakaian konsol PlayStation, dan rincian transaksi per periode.
                </p>
            </div>

            <!-- Tombol Ekspor Laporan -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.reports.pdf', request()->query()) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Ekspor PDF
                </a>
                <a href="{{ route('admin.reports.excel', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Ekspor Excel / CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Form Filter Periode & Parameter Laporan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Filter Periode & Kriteria Laporan</h3>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-2xs font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] }}" class="w-full text-xs py-2 px-3 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label class="block text-2xs font-semibold text-slate-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] }}" class="w-full text-xs py-2 px-3 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Tipe Konsol -->
                <div>
                    <label class="block text-2xs font-semibold text-slate-600 mb-1">Tipe Konsol</label>
                    <select name="unit_type" class="w-full text-xs py-2 px-3 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Tipe</option>
                        <option value="PS5" {{ $filters['unit_type'] === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ $filters['unit_type'] === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ $filters['unit_type'] === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                    </select>
                </div>

                <!-- Status Sewa -->
                <div>
                    <label class="block text-2xs font-semibold text-slate-600 mb-1">Status Rental</label>
                    <select name="status" class="w-full text-xs py-2 px-3 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ $filters['status'] === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="in_progress" {{ $filters['status'] === 'in_progress' ? 'selected' : '' }}>Sedang Bermain</option>
                        <option value="booked" {{ $filters['status'] === 'booked' ? 'selected' : '' }}>Dipesan (Booking)</option>
                        <option value="cancelled" {{ $filters['status'] === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <!-- Status Pembayaran -->
                <div>
                    <label class="block text-2xs font-semibold text-slate-600 mb-1">Status Bayar</label>
                    <select name="payment_status" class="w-full text-xs py-2 px-3 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Pembayaran</option>
                        <option value="paid" {{ $filters['payment_status'] === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="unpaid" {{ $filters['payment_status'] === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                    </select>
                </div>

                <!-- Tombol Filter -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs rounded-lg transition text-center">
                        Filter
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg transition" title="Reset Filter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- 5 Kartu Agregasi Metrik Finansial -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Total Omzet -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Omzet Lunas</span>
                <p class="text-xl font-black text-emerald-600 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <span class="text-2xs text-slate-400 mt-0.5 block">Periode terfilter</span>
            </div>

            <!-- Total Transaksi -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Transaksi</span>
                <p class="text-xl font-black text-slate-800 mt-1">{{ number_format($stats['total_rentals'], 0, ',', '.') }} Sesi</p>
                <span class="text-2xs text-slate-400 mt-0.5 block">{{ $stats['completed_count'] }} sesi selesai</span>
            </div>

            <!-- Total Denda -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-rose-600 font-medium">Denda Keterlambatan</span>
                <p class="text-xl font-black text-rose-700 mt-1">Rp {{ number_format($stats['total_penalty'], 0, ',', '.') }}</p>
                <span class="text-2xs text-slate-400 mt-0.5 block">Dari toleransi 10 mnt</span>
            </div>

            <!-- Total Jam Main -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium">Jam Pemakaian Konsol</span>
                <p class="text-xl font-black text-indigo-700 mt-1">{{ number_format($stats['total_hours'], 0, ',', '.') }} Jam</p>
                <span class="text-2xs text-slate-400 mt-0.5 block">Total utilisasi waktu</span>
            </div>

            <!-- Rata-rata Transaksi -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
                <span class="text-xs text-slate-500 font-medium">Rata-rata / Transaksi</span>
                <p class="text-xl font-black text-slate-900 mt-1">Rp {{ number_format($stats['average_transaction'], 0, ',', '.') }}</p>
                <span class="text-2xs text-slate-400 mt-0.5 block">Per sesi penyewaan</span>
            </div>
        </div>

        <!-- Tabel Detail Transaksi Laporan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base text-slate-900">Rincian Transaksi Rental</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Menampilkan data sewa dari <strong>{{ \Carbon\Carbon::parse($filters['start_date'])->translatedFormat('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($filters['end_date'])->translatedFormat('d M Y') }}</strong>.
                    </p>
                </div>
                <span class="text-xs text-slate-500 font-mono">
                    Total: {{ $rentals->total() }} Data
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Kode & Tanggal</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Konsol & Paket</th>
                            <th class="px-5 py-3">Waktu Sewa</th>
                            <th class="px-5 py-3 text-right">Tarif Dasar</th>
                            <th class="px-5 py-3 text-right">Denda</th>
                            <th class="px-5 py-3 text-right">Total Tagihan</th>
                            <th class="px-5 py-3 text-center">Status Sewa</th>
                            <th class="px-5 py-3 text-center">Status Bayar</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($rentals as $rental)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-mono font-bold text-indigo-600">{{ $rental->rental_code }}</div>
                                    <div class="text-slate-400 text-2xs">{{ $rental->created_at->translatedFormat('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-800">{{ $rental->customer->name ?? '-' }}</div>
                                    <div class="text-slate-400 font-mono text-2xs">{{ $rental->customer->phone ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $rental->unit->name ?? '-' }}</div>
                                    <div class="text-slate-500 text-2xs">[{{ $rental->unit->type ?? '-' }}] {{ $rental->package->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="text-slate-800 font-medium">
                                        {{ $rental->start_time ? $rental->start_time->format('d/m H:i') : '-' }} s/d
                                        {{ $rental->planned_end_time ? $rental->planned_end_time->format('H:i') : '-' }}
                                    </div>
                                    <div class="text-slate-400 text-2xs">{{ $rental->package ? $rental->package->duration_hours . ' Jam' : '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium text-slate-700">
                                    {{ $rental->formatted_package_price }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium {{ $rental->penalty_amount > 0 ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                    {{ $rental->formatted_penalty }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-black text-slate-900">
                                    {{ $rental->formatted_total_amount }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->payment_status_badge_class }}">
                                        {{ $rental->payment_status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('rentals.show', $rental) }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-xs" title="Lihat Detail Transaksi">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="font-semibold text-slate-700">Tidak ada transaksi ditemukan</span>
                                        <p class="text-slate-400 text-xs mt-1">Coba sesuaikan rentang tanggal atau kriteria filter yang Anda pilih.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($rentals->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
