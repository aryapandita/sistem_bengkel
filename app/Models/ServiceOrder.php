<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceOrder extends Model
{
    use HasFactory;

    public const STATUS_ANTRE = 'Antre';
    public const STATUS_DIKERJAKAN = 'Dikerjakan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIAMBIL = 'Diambil';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const STATUS_LIST = [
        self::STATUS_ANTRE,
        self::STATUS_DIKERJAKAN,
        self::STATUS_SELESAI,
        self::STATUS_DIAMBIL,
        self::STATUS_DIBATALKAN,
    ];

    protected $fillable = [
        'nomor_order',
        'customer_id',
        'vehicle_id',
        'mechanic_id',
        'user_id',
        'keluhan',
        'catatan_mekanik',
        'status',
        'tanggal_masuk',
        'tanggal_selesai',
        'total_jasa',
        'total_sparepart',
        'diskon',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'total_jasa' => 'decimal:2',
            'total_sparepart' => 'decimal:2',
            'diskon' => 'decimal:2',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class)->withTrashed();
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->payment?->status === Payment::STATUS_LUNAS;
    }

    public function recalculateTotals(): void
    {
        $totalJasa = $this->items()
            ->where('item_type', ServiceOrderItem::TYPE_SERVICE)
            ->sum('subtotal');

        $totalSparepart = $this->items()
            ->where('item_type', ServiceOrderItem::TYPE_SPARE_PART)
            ->sum('subtotal');

        $totalBayar = max(0, ($totalJasa + $totalSparepart) - (float) $this->diskon);

        $this->update([
            'total_jasa' => $totalJasa,
            'total_sparepart' => $totalSparepart,
            'total_bayar' => $totalBayar,
        ]);

        if ($this->payment) {
            $this->payment->update([
                'total_tagihan' => $totalBayar,
                'diskon' => $this->diskon,
            ]);
        }
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $lastOrder = self::where('nomor_order', 'like', $prefix . '%')
            ->orderByDesc('nomor_order')
            ->first();

        $nextNumber = $lastOrder
            ? ((int) substr($lastOrder->nomor_order, -4)) + 1
            : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
