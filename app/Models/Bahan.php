<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahan extends Model
{
    protected $table = 'bahan';

    protected $fillable = [
        'kode',
        'nama',
        'satuan_dasar',
        'stok',
        'batas_minimum',
        'harga_per_satuan_dasar',
        'harga_diperbarui_pada',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:3',
            'batas_minimum' => 'decimal:3',
            'harga_per_satuan_dasar' => 'decimal:4',
            'harga_diperbarui_pada' => 'datetime',
        ];
    }

    public function daftarResep(): HasMany
    {
        return $this->hasMany(Resep::class, 'bahan_id');
    }

    public function riwayatStokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'bahan_id');
    }
}
