<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rental\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Rental;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Tampilkan antarmuka kasir pembayaran transaksi rental.
     */
    public function create(Rental $rental): View|RedirectResponse
    {
        abort_unless(Auth::user()->can('payments.create'), 403, 'Anda tidak memiliki hak akses untuk menerima pembayaran kasir.');

        if ($rental->status === Rental::STATUS_CANCELLED) {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Transaksi sewa yang telah dibatalkan tidak dapat menerima pembayaran.');
        }

        if ($rental->payment_status === Rental::PAYMENT_PAID) {
            $latestPayment = $rental->payments()->latest()->first();
            if ($latestPayment) {
                return redirect()->route('payments.receipt', $latestPayment)
                    ->with('info', 'Transaksi sewa ini sudah lunas sebelumnya. Berikut struk pembayarannya.');
            }

            return redirect()->route('rentals.show', $rental)
                ->with('info', 'Transaksi sewa ini sudah lunas.');
        }

        $rental->load(['customer', 'unit', 'package', 'payments']);

        return view('payments.create', compact('rental'));
    }

    /**
     * Simpan transaksi pembayaran kasir dan sinkronkan status lunas rental.
     */
    public function store(StorePaymentRequest $request, Rental $rental): RedirectResponse
    {
        $payment = DB::transaction(function () use ($request, $rental) {
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            $amount = (float) $request->amount;
            $tendered = $request->payment_method === Payment::METHOD_CASH
                ? (float) ($request->cash_tendered ?: $amount)
                : null;
            $change = $tendered !== null ? max(0, $tendered - $amount) : 0.00;

            $payment = Payment::create([
                'payment_code' => Payment::generateCode(),
                'rental_id' => $rental->id,
                'cashier_id' => Auth::id(),
                'amount' => $amount,
                'cash_tendered' => $tendered,
                'cash_change' => $change,
                'payment_method' => $request->payment_method,
                'payment_date' => now(),
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
            ]);

            // Hitung ulang akumulasi total pembayaran yang masuk
            $totalPaid = (float) $rental->payments()->sum('amount');

            if ($totalPaid >= (float) $rental->total_amount) {
                $rental->update(['payment_status' => Rental::PAYMENT_PAID]);
            } elseif ($totalPaid > 0) {
                $rental->update(['payment_status' => Rental::PAYMENT_PARTIALLY_PAID]);
            }

            return $payment;
        });

        return redirect()->route('payments.receipt', $payment)
            ->with('success', "Pembayaran sebesar {$payment->formatted_amount} berhasil dicatat! Struk pembayaran siap dicetak.");
    }

    /**
     * Menghasilkan dan menampilkan/mengunduh struk pembayaran PDF resmi PlayRent.
     */
    public function receipt(Payment $payment, Request $request): Response
    {
        $user = Auth::user();

        // Otorisasi berlapis: Staf (Admin/Kasir) dapat melihat seluruh struk,
        // sedangkan Pelanggan HANYA dapat melihat struk milik transaksi sewanya sendiri (Data Isolation).
        $isStaff = $user->hasRole(['admin', 'kasir']) && $user->can('payments.receipt');
        $isOwner = $payment->rental->customer && $payment->rental->customer->user_id === $user->id;

        abort_unless($isStaff || $isOwner, 403, 'Anda tidak memiliki hak akses untuk melihat atau mencetak struk pembayaran ini.');

        $payment->load(['rental.customer', 'rental.unit', 'rental.package', 'cashier']);

        // Konfigurasi ukuran kertas struk kasir thermal 80mm x auto (point width 226.77 pt)
        $pdf = Pdf::loadView('receipts.pdf_receipt', compact('payment'))
            ->setPaper([0, 0, 226.77, 560], 'portrait');

        $fileName = "struk-{$payment->payment_code}.pdf";

        if ($request->boolean('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }
}
