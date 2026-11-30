<?php

namespace App\Http\Requests\Rental;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CancelRentalRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses rentals.cancel yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('rentals.cancel');
    }

    /**
     * Aturan validasi pembatalan transaksi rental.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'cancellation_reason.required' => 'Alasan pembatalan transaksi sewa wajib diisi.',
            'cancellation_reason.min' => 'Alasan pembatalan minimal harus 5 karakter.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ];
    }
}
