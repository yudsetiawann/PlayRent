<?php

namespace App\Http\Requests\Master;

use App\Models\Unit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitStatusRequest extends FormRequest
{
    /**
     * Otorisasi: Diizinkan bagi user dengan hak akses units.status.update (Admin & Kasir).
     */
    public function authorize(): bool
    {
        return $this->user()->can('units.status.update');
    }

    /**
     * Aturan validasi perubahan status cepat.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                Unit::STATUS_AVAILABLE,
                Unit::STATUS_MAINTENANCE,
            ])],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status unit wajib ditentukan.',
            'status.in' => 'Status yang dapat diubah manual hanya: Tersedia atau Perawatan.',
        ];
    }
}
