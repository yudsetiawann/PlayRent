<?php

namespace App\Http\Requests\Master;

use App\Models\Unit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses units.edit yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('units.edit');
    }

    /**
     * Aturan validasi pembaruan unit.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $unitId = $this->route('unit') instanceof Unit ? $this->route('unit')->id : $this->route('unit');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('units', 'code')->ignore($unitId),
                'regex:/^[A-Z0-9_\-]+$/i',
            ],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in([Unit::TYPE_PS3, Unit::TYPE_PS4, Unit::TYPE_PS5])],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in([
                Unit::STATUS_AVAILABLE,
                Unit::STATUS_IN_USE,
                Unit::STATUS_BOOKED,
                Unit::STATUS_MAINTENANCE,
            ])],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode unit konsol wajib diisi.',
            'code.unique' => 'Kode unit konsol ini sudah digunakan oleh unit lain.',
            'code.regex' => 'Kode unit hanya boleh berisi huruf, angka, garis bawah, atau tanda hubung.',
            'name.required' => 'Nama stasiun / unit konsol wajib diisi.',
            'type.required' => 'Tipe konsol PlayStation wajib dipilih.',
            'type.in' => 'Tipe konsol harus salah satu dari: PS3, PS4, atau PS5.',
            'status.required' => 'Status unit wajib ditentukan.',
            'status.in' => 'Status unit yang dipilih tidak valid.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto harus berupa JPEG, PNG, JPG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal adalah 2MB.',
        ];
    }
}
