<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'plat_nomor',
        'merek',
        'tipe',
        'tahun',
        'nomor_rangka',
        'warna',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Mengambil tanggal servis terakhir yang memiliki jasa berkategori "Ganti Oli".
     */
    public function lastOilChangeDate(): ?\Illuminate\Support\Carbon
    {
        $lastOrder = $this->serviceOrders()
            ->where('status', '!=', ServiceOrder::STATUS_DIBATALKAN)
            ->whereHas('items', function ($query) {
                $query->where('item_type', ServiceOrderItem::TYPE_SERVICE)
                    ->whereHas('service', function ($serviceQuery) {
                        $serviceQuery->where('kategori', 'Ganti Oli');
                    });
            })
            ->latest('tanggal_masuk')
            ->first();

        return $lastOrder?->tanggal_masuk;
    }

    public function hasActiveOrder(): bool
    {
        return $this->serviceOrders()
            ->whereIn('status', [
                ServiceOrder::STATUS_ANTRE,
                ServiceOrder::STATUS_DIKERJAKAN,
                ServiceOrder::STATUS_SELESAI,
            ])
            ->exists();
    }
}
