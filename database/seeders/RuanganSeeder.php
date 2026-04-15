<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruangan;

class RuanganSeeder extends Seeder
{
    public function run()
    {
        $ruangans = [
            ['nama_ruangan' => 'Studio Utama RBTV'],
            ['nama_ruangan' => 'Newsroom Editing'],
            ['nama_ruangan' => 'Ruang Kamera Liputan'],
            ['nama_ruangan' => 'Ruang Audio'],
            ['nama_ruangan' => 'Gudang Peralatan'],
            ['nama_ruangan' => 'Ruang Server'],
            ['nama_ruangan' => 'Ruang Direktur'],
        ];

        foreach ($ruangans as $r) {
            Ruangan::updateOrCreate(['nama_ruangan' => $r['nama_ruangan']], $r);
        }
    }
}
