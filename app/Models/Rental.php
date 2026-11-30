<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    use HasFactory;

    // Status Transaksi Rental
    public const STATUS_BOOKED = 'booked';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    // Status Pembayaran
    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PARTIALLY_PAID = 'partially_paid';

    public const PAYMENT_PAID = 'paid';

    // Jenis Rental
    public const TYPE_WALK_IN = 'walk_in';

    public const TYPE_BOOKING = 'booking';

    protected $fillable = [
        'rental_code',
        'customer_id',
        'unit_id',
        'package_id',
        'cashier_id',
        'rental_type',
        'start_time',
        'planned_end_time',
        'actual_end_time',
        'package_price',
        'additional_hours',
        'additional_fee',
        'overdue_minutes',
        'penalty_fee',
        'penalty_amount',
        'discount',
        'total_amount',
        'status',
        'payment_status',
        'cancellation_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'planned_end_time' => 'datetime',
            'actual_end_time' => 'datetime',
            'package_price' => 'decimal:2',
            'additional_hours' => 'integer',
            'additional_fee' => 'decimal:2',
            'overdue_minutes' => 'integer',
            'penalty_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke data pelanggan yang menyewa.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi ke unit konsol PlayStation yang disewa.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Relasi ke paket tarif yang dipilih.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(RentalPackage::class, 'package_id');
    }

    /**
     * Relasi ke staf kasir yang melayani transaksi.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Relasi ke seluruh riwayat pembayaran transaksi sewa ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Total nominal pembayaran yang telah diterima.
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * Sisa tagihan pembayaran yang belum dilunasi.
     */
    public function getRemainingBalanceAttribute(): float
    {
        return max(0, (float) $this->total_amount - $this->total_paid);
    }

    /**
     * Format Rupiah untuk total nominal yang sudah dibayar.
     */
    public function getFormattedTotalPaidAttribute(): string
    {
        return 'Rp '.number_format($this->total_paid, 0, ',', '.');
    }

    /**
     * Format Rupiah untuk sisa tagihan yang belum lunas.
     */
    public function getFormattedRemainingBalanceAttribute(): string
    {
        return 'Rp '.number_format($this->remaining_balance, 0, ',', '.');
    }

    /**
     * Mengetahui apakah tagihan rental telah lunas sepenuhnya.
     */
    public function getIsPaidAttribute(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    /**
     * Label status rental dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED => 'Dipesan (Booking)',
            self::STATUS_IN_PROGRESS => 'Sedang Bermain',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Badge CSS Tailwind untuk status rental.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_IN_PROGRESS => 'bg-indigo-100 text-indigo-800 border-indigo-200 animate-pulse',
            self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }

    /**
     * Label status pembayaran dalam Bahasa Indonesia.
     */
    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_UNPAID => 'Belum Lunas',
            self::PAYMENT_PARTIALLY_PAID => 'Sebagian',
            self::PAYMENT_PAID => 'Lunas',
            default => ucfirst($this->payment_status),
        };
    }

    /**
     * Badge CSS Tailwind untuk status pembayaran.
     */
    public function getPaymentStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_UNPAID => 'bg-rose-50 text-rose-700 border-rose-200',
            self::PAYMENT_PARTIALLY_PAID => 'bg-amber-50 text-amber-700 border-amber-200',
            self::PAYMENT_PAID => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }

    /**
     * Label jenis rental (walk-in vs online booking).
     */
    public function getRentalTypeLabelAttribute(): string
    {
        return match ($this->rental_type) {
            self::TYPE_WALK_IN => 'Walk-in (Kasir)',
            self::TYPE_BOOKING => 'Booking Online',
            default => ucfirst($this->rental_type),
        };
    }

    /**
     * Format mata uang Rupiah untuk total tagihan sewa.
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_amount, 0, ',', '.');
    }

    /**
     * Format mata uang Rupiah untuk harga paket pokok.
     */
    public function getFormattedPackagePriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->package_price, 0, ',', '.');
    }

    /**
     * Format mata uang Rupiah untuk biaya jam tambahan.
     */
    public function getFormattedAdditionalFeeAttribute(): string
    {
        return 'Rp '.number_format((float) $this->additional_fee, 0, ',', '.');
    }

    /**
     * Format mata uang Rupiah untuk denda keterlambatan.
     */
    public function getFormattedPenaltyFeeAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->attributes['penalty_fee'] ?? 0), 0, ',', '.');
    }

    /**
     * Alias getter untuk penalty_amount.
     */
    public function getPenaltyAmountAttribute(): float
    {
        return (float) ($this->attributes['penalty_fee'] ?? 0);
    }

    /**
     * Alias setter untuk penalty_amount memetakan ke penalty_fee.
     */
    public function setPenaltyAmountAttribute($value): void
    {
        $this->attributes['penalty_fee'] = $value;
    }

    /**
     * Alias getter untuk formatted_penalty.
     */
    public function getFormattedPenaltyAttribute(): string
    {
        return $this->formatted_penalty_fee;
    }

    /**
     * Waktu mulai aktual sesi bermain.
     */
    public function getActualStartTimeAttribute()
    {
        return $this->status === self::STATUS_BOOKED ? null : $this->start_time;
    }

    /**
     * Format mata uang Rupiah untuk potongan harga.
     */
    public function getFormattedDiscountAttribute(): string
    {
        return 'Rp '.number_format((float) $this->discount, 0, ',', '.');
    }

    /**
     * Menghitung total durasi sewa yang direncanakan dalam jam.
     */
    public function getPlannedDurationHoursAttribute(): float
    {
        if (! $this->start_time || ! $this->planned_end_time) {
            return 0;
        }

        return round($this->start_time->diffInMinutes($this->planned_end_time) / 60, 1);
    }

    /**
     * Generator kode unik transaksi rental (Format: TRX-YYYYMMDD-XXXX).
     */
    public static function generateCode(): string
    {
        $prefix = 'TRX-'.date('Ymd').'-';
        $latest = static::where('rental_code', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        if (! $latest) {
            return $prefix.'0001';
        }

        $lastNumber = (int) substr($latest->rental_code, -4);
        $nextNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        return $prefix.$nextNumber;
    }

    /**
     * Scope pencarian berdasarkan kode sewa, nama/nomor pelanggan, atau kode/nama unit.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('rental_code', 'like', "%{$term}%")
                ->orWhereHas('customer', function (Builder $cq) use ($term) {
                    $cq->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                })
                ->orWhereHas('unit', function (Builder $uq) use ($term) {
                    $uq->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
        });
    }

    /**
     * Scope filter berdasarkan status transaksi rental.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (! $status) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Scope filter berdasarkan status pembayaran.
     */
    public function scopeFilterPaymentStatus(Builder $query, ?string $paymentStatus): Builder
    {
        if (! $paymentStatus) {
            return $query;
        }

        return $query->where('payment_status', $paymentStatus);
    }

    /**
     * Scope filter berdasarkan rentang tanggal mulai sewa.
     */
    public function scopeFilterDate(Builder $query, ?string $startDate, ?string $endDate = null): Builder
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('start_time', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        if ($startDate) {
            return $query->whereDate('start_time', Carbon::parse($startDate));
        }

        return $query;
    }
}
