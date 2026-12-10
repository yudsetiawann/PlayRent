<?php

namespace App\Http\Requests\Rental;

use App\Models\Rental;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CancelRentalRequest extends FormRequest
{
    /**
     * Otorisasi: Kasir hanya boleh membatalkan booking (booked); sesi in_progress hanya Admin (K5).
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->can('rentals.cancel')) {
            return false;
        }

        $rental = $this->route('rental');
        if ($rental instanceof Rental && $rental->status === Rental::STATUS_IN_PROGRESS && ! $user->hasRole('admin')) {
            return false;
        }

        return true;
    }

    /**
     * Aturan validasi pembatalan transaksi rental.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rental = $this->route('rental');
        $minLength = ($rental instanceof Rental && $rental->status === Rental::STATUS_IN_PROGRESS) ? 10 : 5;

        return [
            'cancellation_reason' => ['required', 'string', "min:{$minLength}", 'max:500'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        $rental = $this->route('rental');
        $minLength = ($rental instanceof Rental && $rental->status === Rental::STATUS_IN_PROGRESS) ? 10 : 5;

        return [
            'cancellation_reason.required' => 'Alasan pembatalan transaksi sewa wajib diisi.',
            'cancellation_reason.min' => "Alasan pembatalan minimal harus {$minLength} karakter.",
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ];
    }
}
