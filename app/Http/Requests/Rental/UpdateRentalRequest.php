<?php

namespace App\Http\Requests\Rental;

use App\Models\Rental;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRentalRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses rentals.create atau admin yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('rentals.create');
    }

    /**
     * Aturan validasi pembaruan data rental.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'discount.numeric' => 'Potongan harga diskon harus berupa angka.',
            'discount.min' => 'Diskon tidak boleh bernilai negatif.',
            'notes.max' => 'Catatan sewa maksimal 1000 karakter.',
        ];
    }
}
