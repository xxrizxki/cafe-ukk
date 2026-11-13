<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'nama',
        'harga_jual',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'is_aktif' => 'boolean',
        ];
    }

    public function daftarResep(): HasMany
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }

    public function daftarPesanan(): HasMany
    {
        return $this->hasMany(PesananItem::class, 'menu_id');
    }
}
