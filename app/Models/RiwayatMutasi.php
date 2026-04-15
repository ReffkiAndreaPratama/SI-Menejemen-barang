<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatMutasi extends Model
{
    protected $table = 'riwayat_mutasi';

    protected $fillable = [
        'asset_id',
        'user_id',
        'aksi',
        'tanggal',
        'no_referensi',
        'sumber',
        'tujuan',
        'keterangan',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
