<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METHOD_CASH = 'cash';

    public const METHOD_TRANSFER = 'transfer';

    public const METHOD_QRIS = 'qris';

    public const TYPE_PAYMENT = 'payment';

    public const TYPE_REFUND = 'refund';

    protected $fillable = [
        'payment_code',
        'type',
        'rental_id',
        'cashier_id',
        'amount',
        'cash_tendered',
        'cash_change',
        'payment_method',
        'payment_date',
        'reference_number',
        'notes',
        'refund_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'cash_tendered' => 'decimal:2',
            'cash_change' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    /**
     * Relasi ke transaksi rental yang dibayar.
     */
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    /**
     * Relasi ke staf kasir yang menerima pembayaran.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Label metode pembayaran dalam Bahasa Indonesia.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            self::METHOD_CASH => 'Tunai (Cash)',
            self::METHOD_TRANSFER => 'Transfer Bank',
            self::METHOD_QRIS => 'QRIS (Gopay/OVO/Dana/BCA)',
            default => strtoupper($this->payment_method),
        };
    }

    /**
     * Format Rupiah untuk nominal pembayaran.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format((float) $this->amount, 0, ',', '.');
    }

    /**
     * Format Rupiah untuk uang diterima dari pelanggan (tunai).
     */
    public function getFormattedCashTenderedAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->cash_tendered ?? $this->amount), 0, ',', '.');
    }

    /**
     * Format Rupiah untuk uang kembalian.
     */
    public function getFormattedCashChangeAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->cash_change ?? 0), 0, ',', '.');
    }

    /**
     * Generator kode unik pembayaran (Format: PAY-YYYYMMDD-XXXX).
     */
    public static function generateCode(): string
    {
        $prefix = 'PAY-'.now()->format('Ymd').'-';
        $latest = static::where('payment_code', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $latest ? ((int) substr($latest->payment_code, -4)) + 1 : 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (static::where('payment_code', $code)->exists());

        return $code;
    }
}
