<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Unit extends Model
{
    use HasFactory;

    public const TYPE_PS3 = 'PS3';

    public const TYPE_PS4 = 'PS4';

    public const TYPE_PS5 = 'PS5';

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_IN_USE = 'in_use';

    public const STATUS_BOOKED = 'booked';

    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'code',
        'name',
        'type',
        'serial_number',
        'status',
        'photo',
        'description',
    ];

    /**
     * Relasi ke transaksi rental yang menggunakan unit konsol ini.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Label teks status dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Tersedia',
            self::STATUS_IN_USE => 'Sedang Digunakan',
            self::STATUS_BOOKED => 'Dipesan',
            self::STATUS_MAINTENANCE => 'Dalam Perawatan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Kelas warna badge status untuk antarmuka Tailwind CSS.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::STATUS_IN_USE => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_BOOKED => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_MAINTENANCE => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }

    /**
     * Kelas warna badge tipe konsol.
     */
    public function getTypeBadgeClassAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_PS5 => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::TYPE_PS4 => 'bg-sky-100 text-sky-800 border-sky-200',
            self::TYPE_PS3 => 'bg-slate-100 text-slate-800 border-slate-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }

    /**
     * URL foto unit konsol (menggunakan asset upload atau placeholder).
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . ltrim($this->photo, '/'));
        }

        return null;
    }

    /**
     * Scope untuk pencarian berdasarkan kode, nama, atau serial number.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('code', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")
                ->orWhere('serial_number', 'like', "%{$term}%");
        });
    }

    /**
     * Scope untuk filter berdasarkan tipe konsol.
     */
    public function scopeFilterType(Builder $query, ?string $type): Builder
    {
        if (! $type) {
            return $query;
        }

        return $query->where('type', $type);
    }

    /**
     * Scope untuk filter berdasarkan status ketersediaan.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (! $status) {
            return $query;
        }

        return $query->where('status', $status);
    }
}
