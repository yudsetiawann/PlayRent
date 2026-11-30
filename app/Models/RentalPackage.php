<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalPackage extends Model
{
    use HasFactory;

    public const CONSOLE_PS3 = 'PS3';

    public const CONSOLE_PS4 = 'PS4';

    public const CONSOLE_PS5 = 'PS5';

    public const CONSOLE_ALL = 'all';

    protected $fillable = [
        'name',
        'console_type',
        'duration_hours',
        'price',
        'hourly_overdue_penalty',
        'overdue_penalty_per_hour',
        'description',
        'is_active',
    ];

    protected $casts = [
        'duration_hours' => 'integer',
        'price' => 'decimal:2',
        'hourly_overdue_penalty' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke seluruh transaksi rental yang memilih paket ini.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'package_id');
    }

    /**
     * Format harga paket dalam mata uang Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Format tarif denda per jam dalam mata uang Rupiah.
     */
    public function getFormattedPenaltyAttribute(): string
    {
        return 'Rp '.number_format((float) $this->hourly_overdue_penalty, 0, ',', '.');
    }

    /**
     * Alias getter untuk overdue_penalty_per_hour.
     */
    public function getOverduePenaltyPerHourAttribute(): float
    {
        return (float) ($this->attributes['hourly_overdue_penalty'] ?? 0);
    }

    /**
     * Alias setter untuk overdue_penalty_per_hour memetakan ke hourly_overdue_penalty.
     */
    public function setOverduePenaltyPerHourAttribute($value): void
    {
        $this->attributes['hourly_overdue_penalty'] = $value;
    }

    /**
     * Rata-rata tarif per jam dari paket sewa ini.
     */
    public function getHourlyRateAttribute(): float
    {
        if ($this->duration_hours <= 0) {
            return (float) $this->price;
        }

        return (float) ($this->price / $this->duration_hours);
    }

    /**
     * Label tipe konsol yang didukung dalam Bahasa Indonesia.
     */
    public function getConsoleTypeLabelAttribute(): string
    {
        return match ($this->console_type) {
            self::CONSOLE_PS5 => 'Khusus PS5',
            self::CONSOLE_PS4 => 'Khusus PS4',
            self::CONSOLE_PS3 => 'Khusus PS3',
            self::CONSOLE_ALL => 'Semua Konsol',
            default => ucfirst($this->console_type),
        };
    }

    /**
     * Kelas warna badge tipe konsol.
     */
    public function getConsoleTypeBadgeClassAttribute(): string
    {
        return match ($this->console_type) {
            self::CONSOLE_PS5 => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::CONSOLE_PS4 => 'bg-sky-100 text-sky-800 border-sky-200',
            self::CONSOLE_PS3 => 'bg-slate-100 text-slate-800 border-slate-200',
            self::CONSOLE_ALL => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }

    /**
     * Scope untuk paket yang berstatus aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pencarian berdasarkan nama paket atau deskripsi.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Scope filter berdasarkan tipe konsol.
     */
    public function scopeFilterType(Builder $query, ?string $type): Builder
    {
        if (! $type) {
            return $query;
        }

        return $query->where('console_type', $type);
    }

    /**
     * Scope filter status aktif/non-aktif.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if ($status === null || $status === '') {
            return $query;
        }

        return $query->where('is_active', (bool) $status);
    }
}
