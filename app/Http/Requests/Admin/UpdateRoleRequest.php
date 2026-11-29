<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UpdateRoleRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses roles.edit yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('roles.edit');
    }

    /**
     * Aturan validasi update role & permission.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $roleId = $this->route('role') instanceof Role ? $this->route('role')->id : $this->route('role');

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($roleId),
                'regex:/^[a-zA-Z0-9_\-]+$/',
            ],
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
            'name.unique' => 'Nama peran ini sudah digunakan oleh peran lain.',
            'name.regex' => 'Nama peran hanya boleh berisi huruf, angka, garis bawah (_), atau tanda hubung (-).',
            'permissions.array' => 'Format hak akses harus berupa daftar pilihan.',
            'permissions.*.exists' => 'Salah satu hak akses yang dipilih tidak terdaftar di sistem.',
        ];
    }
}
