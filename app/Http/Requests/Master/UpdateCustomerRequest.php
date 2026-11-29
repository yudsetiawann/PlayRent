<?php

namespace App\Http\Requests\Master;

use App\Models\Customer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses customers.edit yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('customers.edit');
    }

    /**
     * Aturan validasi pembaruan data pelanggan.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $customerId = $this->route('customer') instanceof Customer ? $this->route('customer')->id : $this->route('customer');

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'phone')->ignore($customerId),
            ],
            'identity_type' => ['required', Rule::in(['ktp', 'sim', 'kartu_pelajar', 'lainnya'])],
            'identity_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap pelanggan wajib diisi.',
            'name.max' => 'Nama lengkap tidak boleh lebih dari 255 karakter.',
            'phone.required' => 'Nomor WhatsApp / telepon pelanggan wajib diisi.',
            'phone.unique' => 'Nomor telepon ini sudah terdaftar sebagai pelanggan lain.',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter.',
            'identity_type.required' => 'Jenis kartu identitas wajib dipilih.',
            'identity_type.in' => 'Jenis identitas harus salah satu dari: KTP, SIM, Kartu Pelajar, atau Lainnya.',
            'identity_number.max' => 'Nomor identitas tidak boleh lebih dari 50 karakter.',
            'address.max' => 'Alamat tidak boleh lebih dari 1000 karakter.',
            'notes.max' => 'Catatan tidak boleh lebih dari 1000 karakter.',
        ];
    }
}
