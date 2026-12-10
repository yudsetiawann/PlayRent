<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Relasi ke akun user jika pelanggan memiliki akun login website PlayRent.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke seluruh riwayat transaksi rental pelanggan.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Label jenis identitas dalam Bahasa Indonesia.
     */
    public function getIdentityTypeLabelAttribute(): string
    {
        return match ($this->identity_type) {
            'ktp' => 'KTP',
            'sim' => 'SIM',
            'kartu_pelajar' => 'Kartu Pelajar / Mahasiswa',
            'lainnya' => 'Lainnya',
            default => strtoupper($this->identity_type),
        };
    }

    /**
     * Tautan cepat WhatsApp pelanggan.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        // Normalisasi nomor telepon: jika awalan '08' ubah ke '628'
        $cleaned = preg_replace('/[^0-9]/', '', $this->phone);
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '62'.substr($cleaned, 1);
        }

        return 'https://wa.me/'.$cleaned;
    }

    /**
     * Otomatis membuat kode pelanggan unik (Format: CUST-YYYYMM-XXXX).
     */
    public static function generateCode(): string
    {
        $prefix = 'CUST-'.now()->format('Ym').'-';
        $latest = static::where('code', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $latest ? ((int) substr($latest->code, -4)) + 1 : 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /**
     * Scope pencarian berdasarkan nama, kode, nomor HP, atau nomor identitas.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('identity_number', 'like', "%{$term}%");
        });
    }

    /**
     * Scope filter berdasarkan tipe identitas.
     */
    public function scopeFilterIdentityType(Builder $query, ?string $type): Builder
    {
        if (! $type) {
            return $query;
        }

        return $query->where('identity_type', $type);
    }

    /**
     * Scope filter berdasarkan status akun (walk-in atau terhubung ke akun web).
     */
    public function scopeFilterAccount(Builder $query, ?string $accountType): Builder
    {
        if ($accountType === 'web') {
            return $query->whereNotNull('user_id');
        }

        if ($accountType === 'walk_in') {
            return $query->whereNull('user_id');
        }

        return $query;
    }
}
