<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kondisi;

class KondisiSeeder extends Seeder
{
    public function run()
    {
        $kondisis = [
            ['nama_kondisi' => 'Baik'],
            ['nama_kondisi' => 'Cukup'],
            ['nama_kondisi' => 'Perlu Perbaikan'],
        ];

        foreach ($kondisis as $k) {
            Kondisi::updateOrCreate(['nama_kondisi' => $k['nama_kondisi']], $k);
        }
    }
}
