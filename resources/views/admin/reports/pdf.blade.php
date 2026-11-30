<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi PlayRent</title>
    <style>
        @page {
            margin: 28px 32px 35px 32px;
            size: a4 landscape;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 9pt;
            line-height: 1.35;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .logo-text {
            font-size: 18pt;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.5px;
        }
        .logo-highlight {
            color: #4f46e5;
        }
        .store-desc {
            font-size: 8pt;
            color: #64748b;
            margin-top: 2px;
        }
        .report-title {
            text-align: right;
        }
        .report-title h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
        }
        .report-title .period {
            font-size: 8.5pt;
            color: #475569;
            margin-top: 3px;
        }

        /* KPI Summary Grid */
        .summary-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: separate;
            border-spacing: 6px 0;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 8px 10px;
            text-align: center;
        }
        .summary-label {
            font-size: 7.5pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .summary-value {
            font-size: 12pt;
            font-weight: 900;
            color: #0f172a;
        }
        .summary-sub {
            font-size: 7pt;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 16px;
        }
        .data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 700;
            padding: 6px 6px;
            text-align: left;
            text-transform: uppercase;
            font-size: 7pt;
            letter-spacing: 0.3px;
        }
        .data-table td {
            padding: 5px 6px;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-mono {
            font-family: 'Courier New', Courier, monospace;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            font-size: 6.5pt;
            font-weight: 700;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-info {
            background-color: #e0e7ff;
            color: #3730a3;
        }

        /* Footer & Signatures */
        .footer-table {
            width: 100%;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 200px;
            text-align: center;
            font-size: 8pt;
        }
        .signature-space {
            height: 50px;
        }
        .signature-name {
            font-weight: 800;
            text-decoration: underline;
            color: #0f172a;
        }
        .meta-info {
            font-size: 7.5pt;
            color: #64748b;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Laporan Resmi -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 55%; vertical-align: middle;">
                <div class="logo-text">Play<span class="logo-highlight">Rent</span></div>
                <div class="store-desc">
                    Sistem Informasi Rental PlayStation Modern &bull; Layanan Sewa PS5, PS4, & PS3<br>
                    Jl. Danau Sunter Utara No. 88, Jakarta Utara &bull; WhatsApp: 0812-3456-7890
                </div>
            </td>
            <td style="width: 45%; vertical-align: middle;" class="report-title">
                <h2>Laporan Rekapitulasi Transaksi</h2>
                <div class="period">
                    Periode: <strong>{{ \Carbon\Carbon::parse($filters['start_date'])->translatedFormat('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($filters['end_date'])->translatedFormat('d F Y') }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <!-- Kotak Ringkasan Metrik Finansial -->
    <table class="summary-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Total Omzet Lunas</div>
                <div class="summary-value" style="color: #059669;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                <div class="summary-sub">Omzet kasir terbayar</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ number_format($stats['total_rentals'], 0, ',', '.') }} Sesi</div>
                <div class="summary-sub">{{ $stats['completed_count'] }} sesi selesai</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Denda Keterlambatan</div>
                <div class="summary-value" style="color: #dc2626;">Rp {{ number_format($stats['total_penalty'], 0, ',', '.') }}</div>
                <div class="summary-sub">Toleransi 10 menit</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Jam Pemakaian</div>
                <div class="summary-value" style="color: #4f46e5;">{{ number_format($stats['total_hours'], 0, ',', '.') }} Jam</div>
                <div class="summary-sub">Utilisasi konsol</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Rata-rata Transaksi</div>
                <div class="summary-value">Rp {{ number_format($stats['average_transaction'], 0, ',', '.') }}</div>
                <div class="summary-sub">Nilai per sesi</div>
            </td>
        </tr>
    </table>

    <!-- Tabel Data Transaksi -->
    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">No</th>
                <th style="width: 85px;">Kode TRX</th>
                <th style="width: 75px;">Waktu Sewa</th>
                <th>Nama Pelanggan</th>
                <th>Unit Konsol</th>
                <th>Paket (Durasi)</th>
                <th class="text-right" style="width: 65px;">Tarif Pokok</th>
                <th class="text-right" style="width: 55px;">Denda</th>
                <th class="text-right" style="width: 70px;">Total Bayar</th>
                <th class="text-center" style="width: 60px;">Status</th>
                <th class="text-center" style="width: 60px;">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rentals as $index => $rental)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-mono">{{ $rental->rental_code }}</td>
                    <td>{{ $rental->start_time ? $rental->start_time->format('d/m/y H:i') : '-' }}</td>
                    <td>
                        <strong>{{ $rental->customer->name ?? '-' }}</strong><br>
                        <span style="font-size: 7pt; color: #64748b;">{{ $rental->customer->phone ?? '' }}</span>
                    </td>
                    <td>
                        {{ $rental->unit->name ?? '-' }}
                        <span style="font-size: 7pt; color: #4f46e5;">({{ $rental->unit->type ?? '-' }})</span>
                    </td>
                    <td>
                        {{ $rental->package->name ?? '-' }}
                        <span style="font-size: 7pt; color: #64748b;">({{ $rental->package->duration_hours ?? 0 }} Jam)</span>
                    </td>
                    <td class="text-right">{{ $rental->formatted_package_price }}</td>
                    <td class="text-right" style="{{ $rental->penalty_amount > 0 ? 'color: #dc2626; font-weight: bold;' : 'color: #94a3b8;' }}">
                        {{ $rental->formatted_penalty }}
                    </td>
                    <td class="text-right font-mono" style="font-weight: bold;">{{ $rental->formatted_total_amount }}</td>
                    <td class="text-center">
                        @if($rental->status === 'completed')
                            <span class="badge badge-success">Selesai</span>
                        @elseif($rental->status === 'in_progress')
                            <span class="badge badge-info">Main</span>
                        @elseif($rental->status === 'booked')
                            <span class="badge badge-warning">Booked</span>
                        @else
                            <span class="badge badge-danger">Batal</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($rental->payment_status === 'paid')
                            <span class="badge badge-success">Lunas</span>
                        @else
                            <span class="badge badge-warning">Belum</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data transaksi rental yang tercatat pada rentang periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="6" class="text-right" style="padding: 6px;">TOTAL KESELURUHAN (DATA TERFILTER):</td>
                <td class="text-right">Rp {{ number_format($rentals->sum('package_price'), 0, ',', '.') }}</td>
                <td class="text-right" style="color: #dc2626;">Rp {{ number_format($stats['total_penalty'], 0, ',', '.') }}</td>
                <td class="text-right font-mono" style="color: #0f172a;">Rp {{ number_format($rentals->sum('total_amount'), 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <!-- Titimangsa & Tanda Tangan Penanggung Jawab -->
    <table class="footer-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="vertical-align: top;" class="meta-info">
                * Dokumen ini digenerate secara otomatis oleh Sistem Informasi PlayRent.<br>
                * Waktu Cetak: {{ now()->translatedFormat('d F Y - H:i:s') }} WIB &bull; Operator: {{ Auth::user()->name }}
            </td>
            <td style="width: 250px; text-align: right; vertical-align: top;">
                <div style="display: inline-block;" class="signature-box">
                    Jakarta, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>Manajer Operasional PlayRent</strong>
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ Auth::user()->name }}</div>
                    <div style="font-size: 7pt; color: #64748b;">NIP / ID: {{ Auth::user()->id }} &bull; Administrator</div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
