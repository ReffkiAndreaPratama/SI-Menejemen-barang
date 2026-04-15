<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'min_stock',
        'max_stock'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function aset()
    {
        return $this->hasMany(Asset::class);
    }
}

