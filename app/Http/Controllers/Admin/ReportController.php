<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\RentalPackage;
use App\Models\Unit;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Tampilkan laporan transaksi dan pendapatan keuangan PlayRent dengan filter parameter lengkap.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildReportQuery($filters);

        // Agregasi finansial dari seluruh data yang terfilter
        $stats = $this->calculateSummaryStats(clone $baseQuery);

        // Ambil data untuk tabel paginasi
        $rentals = (clone $baseQuery)
            ->with(['customer', 'unit', 'package', 'payments', 'cashier'])
            ->latest('start_time')
            ->paginate(15)
            ->withQueryString();

        $units = Unit::orderBy('name')->get();
        $packages = RentalPackage::orderBy('name')->get();

        return view('admin.reports.index', compact('rentals', 'stats', 'filters', 'units', 'packages'));
    }

    /**
     * Ekspor laporan transaksi ke dalam format PDF resmi PlayRent.
     */
    public function exportPdf(Request $request): Response
    {
        $this->authorizeExport();

        $filters = $this->extractFilters($request);
        $rentals = $this->buildReportQuery($filters)
            ->with(['customer', 'unit', 'package', 'payments', 'cashier'])
            ->latest('start_time')
            ->get();

        $stats = $this->calculateSummaryStats($this->buildReportQuery($filters));

        $pdf = Pdf::loadView('admin.reports.pdf', compact('rentals', 'stats', 'filters'))
            ->setPaper('a4', 'landscape');

        $fileName = 'laporan-rental-'.$filters['start_date'].'-sd-'.$filters['end_date'].'.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }

    /**
     * Ekspor laporan transaksi ke dalam format Spreadsheet CSV / Excel dengan UTF-8 BOM.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $this->authorizeExport();

        $filters = $this->extractFilters($request);
        $rentals = $this->buildReportQuery($filters)
            ->with(['customer', 'unit', 'package', 'payments', 'cashier'])
            ->latest('start_time')
            ->get();

        $fileName = 'laporan-rental-'.$filters['start_date'].'-sd-'.$filters['end_date'].'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($rentals) {
            $handle = fopen('php://output', 'w');

            // Tambahkan UTF-8 BOM agar terbaca sempurna di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom CSV
            fputcsv($handle, [
                'No',
                'Kode Transaksi',
                'Tipe Rental',
                'Nama Pelanggan',
                'Kode Pelanggan',
                'No. Telepon',
                'Unit Konsol',
                'Tipe Konsol',
                'Paket Sewa',
                'Durasi (Jam)',
                'Waktu Mulai',
                'Rencana Selesai',
                'Selesai Aktual',
                'Harga Paket (Rp)',
                'Diskon (Rp)',
                'Denda Telat (Rp)',
                'Total Tagihan (Rp)',
                'Status Rental',
                'Status Bayar',
                'Metode Pembayaran',
                'Kasir',
                'Catatan',
            ], ';');

            $number = 1;
            foreach ($rentals as $rental) {
                $paymentMethods = $rental->payments->pluck('payment_method_label')->implode(', ') ?: '-';

                fputcsv($handle, [
                    $number++,
                    $rental->rental_code,
                    $rental->rental_type_label,
                    $rental->customer->name ?? '-',
                    $rental->customer->code ?? '-',
                    $rental->customer->phone ?? '-',
                    $rental->unit->name ?? '-',
                    $rental->unit->type ?? '-',
                    $rental->package->name ?? '-',
                    $rental->package->duration_hours ?? 0,
                    $rental->start_time ? $rental->start_time->format('Y-m-d H:i') : '-',
                    $rental->planned_end_time ? $rental->planned_end_time->format('Y-m-d H:i') : '-',
                    $rental->actual_end_time ? $rental->actual_end_time->format('Y-m-d H:i') : '-',
                    (float) $rental->package_price,
                    (float) $rental->discount,
                    (float) $rental->penalty_amount,
                    (float) $rental->total_amount,
                    $rental->status_label,
                    $rental->payment_status_label,
                    $paymentMethods,
                    $rental->cashier->name ?? 'Online / Mandiri',
                    $rental->notes ?: '-',
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekstraksi filter request dengan nilai bawaan.
     *
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request): array
    {
        return [
            'start_date' => $request->input('start_date', now()->startOfMonth()->format('Y-m-d')),
            'end_date' => $request->input('end_date', now()->format('Y-m-d')),
            'unit_type' => $request->input('unit_type'),
            'unit_id' => $request->input('unit_id'),
            'package_id' => $request->input('package_id'),
            'status' => $request->input('status'),
            'payment_status' => $request->input('payment_status'),
            'payment_method' => $request->input('payment_method'),
        ];
    }

    /**
     * Membangun query Eloquent berdasarkan kumpulan filter.
     */
    private function buildReportQuery(array $filters): Builder
    {
        $start = Carbon::parse($filters['start_date'])->startOfDay();
        $end = Carbon::parse($filters['end_date'])->endOfDay();

        $query = Rental::query()
            ->whereBetween('start_time', [$start, $end]);

        if (! empty($filters['unit_type'])) {
            $query->whereHas('unit', function (Builder $q) use ($filters) {
                $q->where('type', $filters['unit_type']);
            });
        }

        if (! empty($filters['unit_id'])) {
            $query->where('unit_id', $filters['unit_id']);
        }

        if (! empty($filters['package_id'])) {
            $query->where('package_id', $filters['package_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (! empty($filters['payment_method'])) {
            $query->whereHas('payments', function (Builder $q) use ($filters) {
                $q->where('payment_method', $filters['payment_method']);
            });
        }

        return $query;
    }

    /**
     * Hitung ringkasan agregat keuangan untuk laporan.
     *
     * @return array<string, mixed>
     */
    private function calculateSummaryStats(Builder $query): array
    {
        $rentals = $query->get();

        $totalRentals = $rentals->count();
        $totalRevenue = $rentals->where('payment_status', Rental::PAYMENT_PAID)->sum('total_amount');
        $totalPenalty = $rentals->sum('penalty_amount');
        $totalDiscount = $rentals->sum('discount');
        $totalHours = $rentals->sum(fn ($r) => $r->package ? $r->package->duration_hours : 0);
        $averageTransaction = $totalRentals > 0 ? ($totalRevenue / $totalRentals) : 0;

        return [
            'total_rentals' => $totalRentals,
            'total_revenue' => (float) $totalRevenue,
            'total_penalty' => (float) $totalPenalty,
            'total_discount' => (float) $totalDiscount,
            'total_hours' => (int) $totalHours,
            'average_transaction' => (float) $averageTransaction,
            'completed_count' => $rentals->where('status', Rental::STATUS_COMPLETED)->count(),
            'cancelled_count' => $rentals->where('status', Rental::STATUS_CANCELLED)->count(),
        ];
    }

    /**
     * Proteksi otorisasi berlapis untuk melihat laporan.
     */
    private function authorizeAccess(): void
    {
        $user = Auth::user();
        abort_unless($user && ($user->hasRole('admin') || $user->can('reports.view')), 403, 'Anda tidak memiliki hak akses untuk melihat laporan keuangan.');
    }

    /**
     * Proteksi otorisasi berlapis untuk mengekspor laporan.
     */
    private function authorizeExport(): void
    {
        $user = Auth::user();
        abort_unless($user && ($user->hasRole('admin') || $user->can('reports.export')), 403, 'Anda tidak memiliki hak akses untuk mengekspor laporan transaksi.');
    }
}
