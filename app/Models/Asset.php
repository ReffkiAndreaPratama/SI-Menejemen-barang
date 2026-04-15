<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'ruangan',
        'kondisi',
        'jumlah',
        'tanggal_perolehan',
        'keterangan',
        'status',
        'foto',
        'total_masuk',
        'total_keluar',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'total_masuk' => 'integer',
        'total_keluar' => 'integer',
    ];

    public function getStokSaatIniAttribute()
    {
        return ($this->total_masuk ?? 0) - ($this->total_keluar ?? 0);
    }

    public function riwayatMutasi()
    {
        return $this->hasMany(RiwayatMutasi::class, 'asset_id')->orderBy('created_at', 'desc');
    }

}
