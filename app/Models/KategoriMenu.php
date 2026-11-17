<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMenu extends Model
{
    protected $table = 'kategori_menu';

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function daftarMenu(): HasMany
    {
        return $this->hasMany(Menu::class, 'kategori_menu_id');
    }
}