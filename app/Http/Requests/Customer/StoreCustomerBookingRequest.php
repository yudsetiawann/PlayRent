<?php

namespace App\Http\Requests\Customer;

use App\Models\RentalPackage;
use App\Models\Unit;
use App\Services\RentalScheduleService;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCustomerBookingRequest extends FormRequest
{
    /**
     * Otorisasi: Pelanggan yang login diizinkan membuat booking sewa mandiri.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi pembuatan booking online pelanggan.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'unit_id' => ['required', 'exists:units,id'],
            'package_id' => ['required', 'exists:rental_packages,id'],
            'start_time' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'unit_id.required' => 'Silakan pilih unit konsol PlayStation yang ingin Anda sewa.',
            'unit_id.exists' => 'Unit konsol yang dipilih tidak valid.',
            'package_id.required' => 'Silakan pilih paket durasi sewa.',
            'package_id.exists' => 'Paket sewa yang dipilih tidak ditemukan.',
            'start_time.required' => 'Tentukan tanggal dan jam rencana mulai bermain.',
            'start_time.date' => 'Format waktu mulai sewa tidak valid.',
            'notes.max' => 'Catatan pesanan maksimal 1000 karakter.',
        ];
    }

    /**
     * Validasi lanjutan: status unit, kecocokan tipe konsol, waktu masa depan, dan bentrok jadwal.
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

            // 1. Unit tidak boleh dalam status perbaikan (maintenance)
            if ($unit->status === Unit::STATUS_MAINTENANCE) {
                $v->errors()->add('unit_id', "Unit konsol '{$unit->name}' saat ini sedang dalam masa perawatan dan belum dapat dipesan.");

                return;
            }

            // 1.5. Cek apakah paket tarif masih aktif
            if (! $package->is_active) {
                $v->errors()->add('package_id', "Paket sewa '{$package->name}' sedang dinonaktifkan dan tidak dapat dipilih.");

                return;
            }

            // 2. Tipe konsol paket harus cocok dengan unit fisik
            if ($package->console_type !== RentalPackage::CONSOLE_ALL && $package->console_type !== $unit->type) {
                $v->errors()->add('package_id', "Paket sewa '{$package->name}' hanya berlaku untuk konsol {$package->console_type}, sedangkan unit yang Anda pilih adalah tipe {$unit->type}.");

                return;
            }

            // 3. Waktu mulai booking harus di masa depan (minimal 5 menit dari waktu sekarang)
            $startTime = Carbon::parse($this->start_time);
            if ($startTime->lt(now()->addMinutes(5))) {
                $v->errors()->add('start_time', 'Waktu mulai sewa booking minimal 5 menit dari waktu saat ini.');

                return;
            }

            // 4. Hitung rencana waktu selesai dan validasi jam operasional outlet
            $plannedEndTime = (clone $startTime)->addHours($package->duration_hours);

            $openStr = (string) config('playrent.opening_time', '08:00');
            $closeStr = (string) config('playrent.closing_time', '23:00');
            $openAt = $startTime->copy()->setTimeFromTimeString($openStr);
            $closeAt = $startTime->copy()->setTimeFromTimeString($closeStr);

            if ($startTime->toDateString() !== $plannedEndTime->toDateString() || $startTime->lt($openAt) || $plannedEndTime->gt($closeAt)) {
                $v->errors()->add('start_time', "Booking online hanya tersedia pada jam operasional outlet ({$openStr} - {$closeStr} WIB) di hari yang sama.");

                return;
            }

            // 5. Validasi bentrok jadwal
            $scheduleService = app(RentalScheduleService::class);
            $conflict = $scheduleService->findConflictingRental($unit->id, $startTime, $plannedEndTime);

            if ($conflict) {
                $conflictStart = $conflict->start_time->translatedFormat('d M Y, H:i');
                $conflictEnd = $conflict->planned_end_time->translatedFormat('H:i');

                $v->errors()->add('start_time', "Bentrok Jadwal! Unit '{$unit->name}' telah terisi pesanan sewa pada rentang waktu {$conflictStart} s/d {$conflictEnd} WIB. Silakan pilih jam lain atau gunakan konsol yang lain.");
            }
        });
    }
}
