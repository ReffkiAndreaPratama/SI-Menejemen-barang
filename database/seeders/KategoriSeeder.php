<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategoris = [
            ['nama_kategori' => 'Kamera & Video', 'keterangan' => 'Kamera, tripod, lensa untuk liputan'],
            ['nama_kategori' => 'Audio & Sound', 'keterangan' => 'Mikrofon, mixer, speaker studio'],
            ['nama_kategori' => 'Komputer Editing', 'keterangan' => 'PC editing video, laptop reporter'],
            ['nama_kategori' => 'Lighting & Studio', 'keterangan' => 'Lampu studio, backdrop, teleprompter'],
            ['nama_kategori' => 'Furniture Kantor', 'keterangan' => 'Meja newsroom, kursi studio'],
            ['nama_kategori' => 'Peralatan Kantor', 'keterangan' => 'Printer, telepon, AC'],
        ];


        foreach ($kategoris as $k) {
            Kategori::updateOrCreate(['nama_kategori' => $k['nama_kategori']], $k);
        }
    }
}
