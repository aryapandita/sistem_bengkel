<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    public const KATEGORI_LIST = [
        'Ganti Oli',
        'Servis Ringan',
        'Servis Berat',
        'Kelistrikan',
        'Ban & Kaki-kaki',
        'Lainnya',
    ];

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'harga_standar',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga_standar' => 'decimal:2',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }
}
