<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Kategori;

class BarangSeeder extends Seeder
{
    public function run()
    {
        $kategoris = Kategori::all();

$barangs = [
            ['kode_barang' => 'KAM-001', 'nama_barang' => 'Kamera Sony Alpha A7 III', 'kategori_id' => $kategoris[0]->id ?? 1, 'min_stock' => 1, 'max_stock' => 5],
            ['kode_barang' => 'TRP-001', 'nama_barang' => 'Tripod Manfrotto MVH500AH', 'kategori_id' => $kategoris[0]->id ?? 1, 'min_stock' => 1, 'max_stock' => 10],
            ['kode_barang' => 'MIC-001', 'nama_barang' => 'Mikrofon Shure SM58', 'kategori_id' => $kategoris[1]->id ?? 2, 'min_stock' => 2, 'max_stock' => 15],
            ['kode_barang' => 'PC-001', 'nama_barang' => 'PC Editing Adobe Premiere Dell Precision', 'kategori_id' => $kategoris[2]->id ?? 3, 'min_stock' => 2, 'max_stock' => 8],
            ['kode_barang' => 'LAP-001', 'nama_barang' => 'Laptop Reporter Lenovo Thinkpad X1 Carbon', 'kategori_id' => $kategoris[2]->id ?? 3, 'min_stock' => 3, 'max_stock' => 12],
            ['kode_barang' => 'LMP-001', 'nama_barang' => 'Lampu Studio LED Godox SL-60W', 'kategori_id' => $kategoris[3]->id ?? 4, 'min_stock' => 4, 'max_stock' => 20],
            ['kode_barang' => 'TPR-001', 'nama_barang' => 'Teleprompter Studio', 'kategori_id' => $kategoris[3]->id ?? 4, 'min_stock' => 1, 'max_stock' => 3],
            ['kode_barang' => 'MSK-001', 'nama_barang' => 'Meja Newsroom', 'kategori_id' => $kategoris[4]->id ?? 5, 'min_stock' => 5, 'max_stock' => 25],
            ['kode_barang' => 'KRS-001', 'nama_barang' => 'Kursi Studio Presenter', 'kategori_id' => $kategoris[4]->id ?? 5, 'min_stock' => 4, 'max_stock' => 20],
            ['kode_barang' => 'PRT-001', 'nama_barang' => 'Printer HP LaserJet Pro', 'kategori_id' => $kategoris[5]->id ?? 6, 'min_stock' => 1, 'max_stock' => 4],
        ];


        foreach ($barangs as $b) {
            Barang::updateOrCreate(['kode_barang' => $b['kode_barang']], $b);
        }
    }
}
