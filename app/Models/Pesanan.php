<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'nomor_meja',
        'metode_bayar',
        'status',
        'subtotal',
        'biaya_service',
        'pajak',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'nomor_meja' => 'integer',
            'subtotal' => 'decimal:2',
            'biaya_service' => 'decimal:2',
            'pajak' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function daftarItem(): HasMany
    {
        return $this->hasMany(PesananItem::class, 'pesanan_id');
    }
}
