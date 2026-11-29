<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'name',
        'phone',
        'identity_number',
        'identity_type',
        'address',
        'notes',
    ];

    /**
     * Relasi ke akun user jika pelanggan terdaftar di sistem.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Otomatis membuat kode pelanggan unik (Format: CUST-YYYYMM-XXXX).
     */
    public static function generateCode(): string
    {
        $prefix = 'CUST-'.date('Ym').'-';
        $latest = static::where('code', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        if (! $latest) {
            return $prefix.'0001';
        }

        $lastNumber = (int) substr($latest->code, -4);
        $nextNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        return $prefix.$nextNumber;
    }
}
