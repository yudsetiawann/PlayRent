<?php

namespace App\Http\Requests\Rental;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ExtendRentalRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses rentals.extend yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('rentals.extend');
    }

    /**
     * Aturan validasi penambahan durasi sewa berjalan.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'additional_hours' => ['required', 'integer', 'min:1', 'max:12'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'additional_hours.required' => 'Jumlah jam perpanjangan waktu sewa wajib ditentukan.',
            'additional_hours.integer' => 'Jam tambahan harus berupa angka bulat positif.',
            'additional_hours.min' => 'Perpanjangan sewa minimal adalah 1 jam.',
            'additional_hours.max' => 'Perpanjangan sewa maksimal adalah 12 jam dalam satu kali penambahan.',
        ];
    }
}
