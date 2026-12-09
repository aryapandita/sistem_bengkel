<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METODE_TUNAI = 'Tunai';
    public const METODE_TRANSFER = 'Transfer';
    public const METODE_QRIS = 'QRIS';

    public const METODE_LIST = [
        self::METODE_TUNAI,
        self::METODE_TRANSFER,
        self::METODE_QRIS,
    ];

    public const STATUS_BELUM_LUNAS = 'Belum Lunas';
    public const STATUS_LUNAS = 'Lunas';

    protected $fillable = [
        'service_order_id',
        'user_id',
        'metode_bayar',
        'status',
        'total_tagihan',
        'diskon',
        'jumlah_bayar',
        'kembalian',
        'tanggal_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'total_tagihan' => 'decimal:2',
            'diskon' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
