<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses roles.create yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('roles.create');
    }

    /**
     * Aturan validasi tambah role baru.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:roles,name', 'regex:/^[a-zA-Z0-9_\-]+$/'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama peran (role) wajib diisi.',
            'name.unique' => 'Nama peran ini sudah digunakan.',
            'name.regex' => 'Nama peran hanya boleh berisi huruf, angka, garis bawah (_), atau tanda hubung (-).',
            'permissions.array' => 'Format hak akses harus berupa daftar pilihan.',
            'permissions.*.exists' => 'Salah satu hak akses yang dipilih tidak terdaftar di sistem.',
        ];
    }
}
