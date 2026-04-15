<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BarangMasuk;
use App\Models\Barang;

class BarangMasukSeeder extends Seeder
{
    public function run()
    {
        $barangs = Barang::all();
        
        $data = [
            [
                'barang_id' => $barangs[0]->id,
                'tanggal_masuk' => '2026-04-01',
                'jumlah' => 5
            ],
            [
                'barang_id' => $barangs[1]->id,
                'tanggal_masuk' => '2026-04-15',
                'jumlah' => 3
            ],
            [
                'barang_id' => $barangs[2]->id,
                'tanggal_masuk' => '2026-04-20',
                'jumlah' => 2
            ],
            [
                'barang_id' => $barangs[0]->id,
                'tanggal_masuk' => '2026-04-28',
                'jumlah' => 4
            ]
        ];

        foreach ($data as $item) {
            BarangMasuk::create($item);
        }
    }
}
