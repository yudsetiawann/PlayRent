<?php

namespace App\Http\Requests\Rental;

use App\Models\RentalPackage;
use App\Models\Unit;
use App\Services\RentalScheduleService;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreWalkInRentalRequest extends FormRequest
{
    /**
     * Otorisasi: Hanya user dengan hak akses rentals.create yang diizinkan.
     */
    public function authorize(): bool
    {
        return $this->user()->can('rentals.create');
    }

    /**
     * Aturan validasi pembuatan transaksi sewa walk-in.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'package_id' => ['required', 'exists:rental_packages,id'],
            'start_immediately' => ['required', 'boolean'],
            'start_time' => ['nullable', 'date', 'required_if:start_immediately,0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Pilih data pelanggan yang akan menyewa.',
            'customer_id.exists' => 'Data pelanggan yang dipilih tidak ditemukan pada sistem.',
            'unit_id.required' => 'Pilih unit konsol PlayStation yang akan disewa.',
            'unit_id.exists' => 'Unit konsol PlayStation yang dipilih tidak valid.',
            'package_id.required' => 'Pilih paket tarif sewa yang diinginkan.',
            'package_id.exists' => 'Paket tarif yang dipilih tidak ditemukan.',
            'start_immediately.required' => 'Pilih opsi mulai sekarang atau jadwalkan jam sewa.',
            'start_time.required_if' => 'Waktu mulai sewa wajib ditentukan jika tidak memilih opsi langsung mulai.',
            'start_time.date' => 'Format waktu mulai sewa tidak valid.',
            'discount.numeric' => 'Potongan harga diskon harus berupa nominal angka.',
            'discount.min' => 'Diskon tidak boleh bernilai negatif.',
            'notes.max' => 'Catatan sewa maksimal 1000 karakter.',
        ];
    }

    /**
     * Validasi lanjutan: kecocokan konsol, status unit, dan pencegahan bentrok jadwal.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $unit = Unit::find($this->unit_id);
            $package = RentalPackage::find($this->package_id);

            if (! $unit || ! $package) {
                return;
            }

            // 1. Cek apakah unit konsol sedang dalam masa perawatan (maintenance)
            if ($unit->status === Unit::STATUS_MAINTENANCE) {
                $v->errors()->add('unit_id', "Unit konsol '{$unit->name}' sedang dalam masa perawatan (maintenance) dan tidak dapat disewa.");

                return;
            }

            // 1.5. Cek apakah paket tarif masih aktif
            if (! $package->is_active) {
                $v->errors()->add('package_id', "Paket sewa '{$package->name}' sedang dinonaktifkan dan tidak dapat dipilih.");

                return;
            }

            // 2. Cek kompatibilitas tipe konsol PlayStation antara paket dan unit fisik
            if ($package->console_type !== RentalPackage::CONSOLE_ALL && $package->console_type !== $unit->type) {
                $v->errors()->add('package_id', "Paket sewa '{$package->name}' hanya berlaku untuk konsol {$package->console_type}, sedangkan unit yang dipilih adalah tipe {$unit->type}.");

                return;
            }

            // 3. Tentukan waktu mulai dan waktu selesai yang direncanakan
            $startImmediately = filter_var($this->start_immediately, FILTER_VALIDATE_BOOLEAN);
            $startTime = $startImmediately ? now() : Carbon::parse($this->start_time);
            $plannedEndTime = (clone $startTime)->addHours($package->duration_hours);

            // Validasi: Waktu booking tidak boleh di masa lalu (dengan toleransi 5 menit)
            if (! $startImmediately && $startTime->lt(now()->subMinutes(5))) {
                $v->errors()->add('start_time', 'Waktu mulai sewa yang dijadwalkan tidak boleh di masa lampau.');

                return;
            }

            // 4. Validasi Pencegahan Bentrok Jadwal menggunakan RentalScheduleService
            $scheduleService = app(RentalScheduleService::class);
            $conflict = $scheduleService->findConflictingRental($unit->id, $startTime, $plannedEndTime);

            if ($conflict) {
                $conflictStart = $conflict->start_time->translatedFormat('d M Y, H:i');
                $conflictEnd = $conflict->planned_end_time->translatedFormat('H:i');
                $conflictCustomer = $conflict->customer->name ?? 'Pelanggan lain';

                $v->errors()->add('unit_id', "Bentrok Jadwal! Unit '{$unit->name}' sudah memiliki jadwal sewa oleh {$conflictCustomer} pada rentang waktu {$conflictStart} s/d {$conflictEnd} WIB.");
            }
        });
    }
}
