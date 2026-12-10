<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran {{ $payment->payment_code }}</title>
    <style>
        @page {
            margin: 8px 10px;
        }
        body {
            font-family: 'Courier New', Courier, monospace, sans-serif;
            font-size: 9px;
            line-height: 1.25;
            color: #000;
            margin: 0;
            padding: 4px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .uppercase {
            text-transform: uppercase;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .double-divider {
            border-top: 2px dashed #000;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .brand-title {
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .brand-sub {
            font-size: 7.5px;
            color: #333;
        }
        .badge-lunas {
            border: 1px solid #000;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            margin: 5px 0;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <!-- Header Toko -->
    <div class="text-center">
        <div class="brand-title">PLAYRENT</div>
        <div class="brand-sub">RENTAL PLAYSTATION & GAMING LOUNGE</div>
        <div class="brand-sub">Jl. Boulevard PlayRent No. 88, Jakarta Selatan</div>
        <div class="brand-sub">WhatsApp: 0812-3456-7890</div>
    </div>

    <div class="divider"></div>

    <!-- Metadata Transaksi -->
    <table>
        <tr>
            <td>No. Struk</td>
            <td>:</td>
            <td class="font-bold text-right">{{ $payment->payment_code }}</td>
        </tr>
        <tr>
            <td>No. Invoice</td>
            <td>:</td>
            <td class="font-bold text-right">{{ $payment->rental->rental_code }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td class="text-right">{{ $payment->payment_date->translatedFormat('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>:</td>
            <td class="text-right">{{ $payment->cashier->name ?? 'Kasir PlayRent' }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>:</td>
            <td class="text-right font-bold">{{ $payment->rental->customer->name }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Rincian Konsol & Durasi -->
    <table>
        <tr>
            <td colspan="3" class="font-bold">
                [{{ $payment->rental->unit->type }}] {{ $payment->rental->unit->name }} ({{ $payment->rental->unit->code }})
            </td>
        </tr>
        <tr>
            <td colspan="3">
                {{ $payment->rental->package->name }} ({{ $payment->rental->package->duration_hours }} Jam)
            </td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 8px; color: #444;">
                Jadwal: {{ $payment->rental->start_time->translatedFormat('H:i') }} - {{ $payment->rental->planned_end_time->translatedFormat('H:i') }} WIB
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Rincian Biaya -->
    <table>
        <tr>
            <td>Tarif Pokok Paket</td>
            <td class="text-right">{{ $payment->rental->formatted_package_price }}</td>
        </tr>
        @if($payment->rental->additional_hours > 0)
            <tr>
                <td>Jam Tambahan (+{{ $payment->rental->additional_hours }} Jam)</td>
                <td class="text-right">+{{ $payment->rental->formatted_additional_fee }}</td>
            </tr>
        @endif
        @if($payment->rental->penalty_fee > 0)
            <tr>
                <td>Denda Telat ({{ $payment->rental->overdue_minutes }} mnt)</td>
                <td class="text-right">+{{ $payment->rental->formatted_penalty_fee }}</td>
            </tr>
        @endif
        @if($payment->rental->discount > 0)
            <tr>
                <td>Potongan Diskon</td>
                <td class="text-right">-{{ $payment->rental->formatted_discount }}</td>
            </tr>
        @endif
    </table>

    <div class="double-divider"></div>

    <!-- Total & Pembayaran -->
    <table>
        <tr class="font-bold">
            <td style="font-size: 10px;">TOTAL TAGIHAN</td>
            <td class="text-right" style="font-size: 10px;">{{ $payment->rental->formatted_total_amount }}</td>
        </tr>
        <tr>
            <td>Metode Bayar</td>
            <td class="text-right font-bold uppercase">{{ $payment->payment_method_label }}</td>
        </tr>
        <tr>
            <td>{{ $payment->type === 'refund' ? 'Nominal Refund' : 'Nominal Dibayar' }}</td>
            <td class="text-right font-bold">{{ $payment->type === 'refund' ? '-' : '' }}{{ $payment->formatted_amount }}</td>
        </tr>
        @if($payment->type === 'refund' && $payment->refund_reason)
            <tr>
                <td colspan="2" style="font-size: 7.5px; color: #333;">Alasan Refund: {{ $payment->refund_reason }}</td>
            </tr>
        @endif
        <tr>
            <td>Pembayaran Bersih</td>
            <td class="text-right">Rp {{ number_format($payment->rental->net_paid, 0, ',', '.') }}</td>
        </tr>
        @if($payment->payment_method === 'cash' && $payment->cash_tendered)
            <tr>
                <td>Uang Diterima</td>
                <td class="text-right">{{ $payment->formatted_cash_tendered }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-right">{{ $payment->formatted_cash_change }}</td>
            </tr>
        @endif
        @if($payment->reference_number)
            <tr>
                <td>No. Referensi</td>
                <td class="text-right" style="font-size: 7.5px;">{{ $payment->reference_number }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <!-- Status Stamp Lunas -->
    <div class="text-center">
        <div class="badge-lunas">
            @if($payment->type === 'refund')
                *** BUKTI REFUND ***
            @elseif($payment->rental->payment_status === 'paid')
                *** L U N A S ***
            @elseif($payment->rental->payment_status === 'refunded')
                *** R E F U N D E D ***
            @else
                *** SEBAGIAN (SISA: {{ $payment->rental->formatted_remaining_balance }}) ***
            @endif
        </div>
    </div>

    <!-- Footer Struk -->
    <div class="text-center" style="font-size: 7.5px; margin-top: 4px; color: #333;">
        <div>Aturan denda: toleransi 10 mnt, pembulatan per jam.</div>
        <div>Terima kasih telah bermain di PlayRent!</div>
        <div>Simpan struk ini sebagai bukti pembayaran sah.</div>
        <div style="margin-top: 2px;">WiFi: <strong>PlayRent-Lounge</strong> | Pass: <strong>mainpsyuk</strong></div>
    </div>
</body>
</html>
