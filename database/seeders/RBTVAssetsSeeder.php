<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;
use Carbon\Carbon;

class RBTVAssetsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_barang' => 'AST-KAM001',
                'nama_barang' => 'Kamera Sony Alpha A7S III',
                'kategori' => 'Kamera Studio',
                'ruangan' => 'Studio Utama RBTV',
                'kondisi' => 'Baik',
                'jumlah' => 2,
                'tanggal_perolehan' => '2023-06-15',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-TRP002',
                'nama_barang' => 'Tripod Manfrotto 504X',
                'kategori' => 'Support Kamera',
                'ruangan' => 'Ruang Editing',
                'kondisi' => 'Baik',
                'jumlah' => 5,
                'tanggal_perolehan' => '2022-11-20',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-MIC003',
                'nama_barang' => 'Mikrofon Shure SM7B',
                'kategori' => 'Audio',
                'ruangan' => 'Booth Sound',
                'kondisi' => 'Baik',
                'jumlah' => 3,
                'tanggal_perolehan' => '2024-01-10',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-PC004',
                'nama_barang' => 'PC Workstation Dell Precision 5820',
                'kategori' => 'Komputer Editing',
                'ruangan' => 'Ruang Editing News',
                'kondisi' => 'Maintenance',
                'jumlah' => 4,
                'tanggal_perolehan' => '2021-09-05',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-LAP005',
                'nama_barang' => 'Laptop Lenovo ThinkPad P1',
                'kategori' => 'Komputer Portable',
                'ruangan' => 'Ruang Reporter',
                'kondisi' => 'Baik',
                'jumlah' => 6,
                'tanggal_perolehan' => '2023-03-12',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-LMP006',
                'nama_barang' => 'Lampu LED Aputure Amaran 200D',
                'kategori' => 'Lighting',
                'ruangan' => 'Studio',
                'kondisi' => 'Rusak Ringan',
                'jumlah' => 8,
                'tanggal_perolehan' => '2020-07-18',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-MSK007',
                'nama_barang' => 'Teleprompter Autoscript',
                'kategori' => 'Studio Equipment',
                'ruangan' => 'Studio Utama',
                'kondisi' => 'Baik',
                'jumlah' => 2,
                'tanggal_perolehan' => '2023-08-25',
                'status' => 'aktif',
            ],
            [
                'kode_barang' => 'AST-PRN008',
                'nama_barang' => 'Printer Epson L805',
                'kategori' => 'Printer',
                'ruangan' => 'Admin',
                'kondisi' => 'Baik',
                'jumlah' => 1,
                'tanggal_perolehan' => '2022-05-30',
                'status' => 'aktif',
            ],
        ];

        foreach ($data as $item) {
            Asset::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }
    }
}
