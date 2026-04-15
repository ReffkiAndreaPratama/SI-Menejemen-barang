<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BarangKeluar;
use App\Models\Barang;

class BarangKeluarSeeder extends Seeder
{
    public function run()
    {
        $barangs = Barang::all();
        
        $data = [
            [
                'barang_id' => $barangs[0]->id,
                'tanggal_keluar' => '2026-04-05',
                'jumlah' => 1
            ],
            [
                'barang_id' => $barangs[3]->id,
                'tanggal_keluar' => '2026-04-10',
                'jumlah' => 2
            ],
            [
                'barang_id' => $barangs[1]->id,
                'tanggal_keluar' => '2026-04-22',
                'jumlah' => 1
            ],
            [
                'barang_id' => $barangs[4]->id,
                'tanggal_keluar' => '2026-04-25',
                'jumlah' => 1
            ]
        ];

        foreach ($data as $item) {
            BarangKeluar::create($item);
        }
    }
}
