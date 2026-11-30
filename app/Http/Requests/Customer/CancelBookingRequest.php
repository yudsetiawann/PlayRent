<?php

namespace App\Http\Requests\Customer;

use App\Models\Rental;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CancelBookingRequest extends FormRequest
{
    /**
     * Otorisasi: Pengguna harus login dan merupakan pemilik sah dari pesanan booking tersebut.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $rental = $this->route('rental');
        if ($rental instanceof Rental) {
            return $rental->customer && $rental->customer->user_id === $user->id;
        }

        return true;
    }

    /**
     * Aturan validasi pembatalan booking mandiri oleh pelanggan.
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
            'cancellation_reason.required' => 'Mohon berikan alasan pembatalan booking Anda.',
            'cancellation_reason.min' => 'Alasan pembatalan minimal 5 karakter.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ];
    }
}
