<?php

namespace App\Http\Requests\Rental;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePaymentRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses payments.create yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('payments.create');
    }

    /**
     * Aturan validasi penerimaan pembayaran kasir.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in([Payment::METHOD_CASH, Payment::METHOD_TRANSFER, Payment::METHOD_QRIS])],
            'amount' => ['required', 'numeric', 'min:100'],
            'cash_tendered' => ['nullable', 'numeric', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'payment_method.required' => 'Pilih salah satu metode pembayaran yang valid.',
            'payment_method.in' => 'Metode pembayaran harus salah satu dari: Tunai, Transfer Bank, atau QRIS.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal pembayaran minimal adalah Rp 100.',
            'cash_tendered.numeric' => 'Uang tunai yang diterima harus berupa angka.',
            'reference_number.max' => 'Nomor referensi bukti transfer/QRIS maksimal 100 karakter.',
            'notes.max' => 'Catatan pembayaran maksimal 1000 karakter.',
        ];
    }

    /**
     * Validasi lanjutan: kecukupan uang tunai dan batas sisa tagihan sewa.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $rental = $this->route('rental');
            if (! ($rental instanceof Rental)) {
                $rental = Rental::find($rental);
            }

            if (! $rental) {
                return;
            }

            // 1. Cek apakah transaksi sewa sudah lunas
            if ($rental->payment_status === Rental::PAYMENT_PAID) {
                $v->errors()->add('amount', 'Transaksi sewa ini sudah lunas sebelumnya.');

                return;
            }

            // 2. Cek apakah transaksi sewa berstatus batal
            if ($rental->status === Rental::STATUS_CANCELLED) {
                $v->errors()->add('amount', 'Transaksi sewa yang telah dibatalkan tidak dapat menerima pembayaran.');

                return;
            }

            $remaining = $rental->remaining_balance;
            $payAmount = (float) $this->amount;

            // 3. Batasi agar pembayaran tidak melebihi sisa tagihan
            if ($payAmount > $remaining) {
                $formattedRemaining = 'Rp '.number_format($remaining, 0, ',', '.');
                $v->errors()->add('amount', "Nominal pembayaran melebihi sisa tagihan sewa ({$formattedRemaining}).");

                return;
            }

            // 4. Jika pembayaran tunai dan kasir memasukkan nominal uang diterima (tendered), pastikan cukup
            if ($this->payment_method === Payment::METHOD_CASH && $this->filled('cash_tendered')) {
                $tendered = (float) $this->cash_tendered;
                if ($tendered < $payAmount) {
                    $v->errors()->add('cash_tendered', 'Uang tunai yang diterima dari pelanggan kurang dari nominal pembayaran yang harus dibayar.');
                }
            }
        });
    }
}
