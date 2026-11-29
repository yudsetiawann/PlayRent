<?php

namespace App\Http\Requests\Master;

use App\Models\RentalPackage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRentalPackageRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses packages.edit yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('packages.edit');
    }

    /**
     * Aturan validasi pembaruan paket sewa.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $packageId = $this->route('package') instanceof RentalPackage ? $this->route('package')->id : $this->route('package');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rental_packages', 'name')->ignore($packageId),
            ],
            'console_type' => ['required', Rule::in([
                RentalPackage::CONSOLE_PS3,
                RentalPackage::CONSOLE_PS4,
                RentalPackage::CONSOLE_PS5,
                RentalPackage::CONSOLE_ALL,
            ])],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:72'],
            'price' => ['required', 'numeric', 'min:0'],
            'hourly_overdue_penalty' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama paket tarif sewa wajib diisi.',
            'name.unique' => 'Nama paket tarif ini sudah digunakan oleh paket lain.',
            'console_type.required' => 'Jenis konsol PlayStation wajib ditentukan.',
            'console_type.in' => 'Jenis konsol harus salah satu dari: PS3, PS4, PS5, atau Semua Konsol.',
            'duration_hours.required' => 'Durasi sewa (jam) wajib diisi.',
            'duration_hours.integer' => 'Durasi sewa harus berupa angka bulat positif.',
            'duration_hours.min' => 'Durasi sewa minimal adalah 1 jam.',
            'price.required' => 'Tarif sewa pokok wajib diisi.',
            'price.numeric' => 'Tarif sewa pokok harus berupa nominal angka.',
            'price.min' => 'Tarif sewa tidak boleh bernilai negatif.',
            'hourly_overdue_penalty.required' => 'Tarif denda keterlambatan per jam wajib diisi.',
            'hourly_overdue_penalty.numeric' => 'Tarif denda keterlambatan harus berupa angka.',
            'hourly_overdue_penalty.min' => 'Tarif denda tidak boleh bernilai negatif.',
            'is_active.required' => 'Status aktif paket wajib ditentukan.',
        ];
    }
}
