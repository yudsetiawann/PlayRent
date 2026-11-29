<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses users.create yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('users.create');
    }

    /**
     * Aturan validasi tambah user baru.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'string', 'exists:roles,name'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada sistem.',
            'role.required' => 'Pilihan peran / role wajib ditentukan.',
            'role.exists' => 'Peran yang dipilih tidak valid dalam sistem.',
            'password.required' => 'Kata sandi akun wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'is_active.required' => 'Status aktif akun wajib ditentukan.',
        ];
    }
}
