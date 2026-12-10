<?php

namespace App\Http\Requests\Rental;

use App\Models\Payment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRefundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('payments.create');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in([Payment::METHOD_CASH, Payment::METHOD_TRANSFER, Payment::METHOD_QRIS])],
            'amount' => ['required', 'numeric', 'min:100'],
            'refund_reason' => ['required', 'string', 'min:5', 'max:500'],
            'reference_number' => ['nullable', 'required_if:payment_method,transfer,qris', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Pilih metode pengembalian dana.',
            'amount.required' => 'Nominal refund wajib diisi.',
            'amount.numeric' => 'Nominal refund harus berupa angka.',
            'amount.min' => 'Nominal refund minimal Rp 100.',
            'refund_reason.required' => 'Alasan refund wajib diisi.',
            'refund_reason.min' => 'Alasan refund minimal 5 karakter.',
            'reference_number.required_if' => 'Nomor referensi wajib diisi untuk refund via Transfer atau QRIS.',
        ];
    }
}
