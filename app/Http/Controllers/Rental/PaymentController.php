<?php

namespace App\Http\Controllers\Rental;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rental\StorePaymentRequest;
use App\Http\Requests\Rental\StoreRefundRequest;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Unit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

        if ($rental->remaining_balance <= 0) {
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

            if ($rental->status === Rental::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'amount' => 'Transaksi sewa yang telah dibatalkan tidak dapat menerima pembayaran.',
                ]);
            }

            $remaining = $rental->remaining_balance;
            $amount = (float) $request->amount;

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Transaksi sewa ini sudah lunas sebelumnya.',
                ]);
            }

            if ($amount > $remaining) {
                $formattedRemaining = 'Rp '.number_format($remaining, 0, ',', '.');
                throw ValidationException::withMessages([
                    'amount' => "Nominal pembayaran melebihi sisa tagihan sewa ({$formattedRemaining}).",
                ]);
            }

            $tendered = $request->payment_method === Payment::METHOD_CASH
                ? (float) ($request->filled('cash_tendered') ? $request->cash_tendered : $amount)
                : null;
            $change = $tendered !== null ? max(0, $tendered - $amount) : 0.00;

            $payment = Payment::create([
                'payment_code' => Payment::generateCode(),
                'type' => Payment::TYPE_PAYMENT,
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

            $rental->syncPaymentStatus();

            return $payment;
        });

        return redirect()->route('payments.receipt', $payment)
            ->with('success', "Pembayaran sebesar {$payment->formatted_amount} berhasil dicatat! Struk pembayaran siap dicetak.");
    }

    /**
     * Memproses pengembalian dana (refund) secara manual untuk transaksi cancelled yang memiliki pembayaran bersih > 0 (K7).
     */
    public function refund(StoreRefundRequest $request, Rental $rental): RedirectResponse
    {
        $refund = DB::transaction(function () use ($request, $rental) {
            Unit::lockForUpdate()->findOrFail($rental->unit_id);
            $rental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($rental->status !== Rental::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'amount' => 'Refund hanya dapat dilakukan pada transaksi berstatus Dibatalkan.',
                ]);
            }

            $netPaid = $rental->net_paid;
            $amount = (float) $request->amount;

            if ($netPaid <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Transaksi ini tidak memiliki saldo pembayaran bersih untuk di-refund.',
                ]);
            }

            if ($amount > $netPaid) {
                $formatted = 'Rp '.number_format($netPaid, 0, ',', '.');
                throw ValidationException::withMessages([
                    'amount' => "Nominal refund melebihi pembayaran bersih yang tersedia ({$formatted}).",
                ]);
            }

            $refund = Payment::create([
                'payment_code' => Payment::generateCode(),
                'type' => Payment::TYPE_REFUND,
                'rental_id' => $rental->id,
                'cashier_id' => Auth::id(),
                'amount' => $amount,
                'cash_tendered' => null,
                'cash_change' => 0.00,
                'payment_method' => $request->payment_method,
                'payment_date' => now(),
                'reference_number' => $request->reference_number,
                'refund_reason' => $request->refund_reason,
            ]);

            $rental->syncPaymentStatus();
            $rental->logStatusChange(
                $rental->status,
                $rental->status,
                Auth::id(),
                "Refund Rp ".number_format($amount, 0, ',', '.').": {$request->refund_reason}"
            );

            return $refund;
        });

        return redirect()->route('rentals.show', $rental)
            ->with('success', "Refund sebesar {$refund->formatted_amount} berhasil dicatat.");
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
