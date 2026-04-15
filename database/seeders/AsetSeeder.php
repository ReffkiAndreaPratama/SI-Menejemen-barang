<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aset;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Carbon\Carbon;

class AsetSeeder extends Seeder
{
    public function run()
    {
        $barangs = Barang::all();
        $ruangans = Ruangan::all();
        $kondisis = Kondisi::all();

        $asets = [

            [
                'barang_id' => $barangs[0]->id, // Kamera Sony
                'ruangan_id' => $ruangans[0]->id, // Studio Utama
                'kondisi_id' => $kondisis[0]->id, // Baik
                'tanggal_perolehan' => Carbon::now()->subYear()->format('Y-m-d'),
                'jumlah' => 2,
                'status' => 'aktif',
                'kode_aset' => 'RBTV-KAM-001',
                'kode_barang' => 'AST-KAM001',
                'foto' => null,
            ],

            [
                'barang_id' => $barangs[1]->id, // Tripod
                'ruangan_id' => $ruangans[2]->id, // Ruang Kamera
                'kondisi_id' => $kondisis[0]->id,
                'tanggal_perolehan' => Carbon::now()->subYear(2)->format('Y-m-d'),
                'jumlah' => 5,
                'status' => 'aktif',
                'kode_aset' => 'RBTV-TRP-001',
            ],
            [
                'barang_id' => $barangs[2]->id, // Mikrofon
                'ruangan_id' => $ruangans[0]->id, // Studio
                'kondisi_id' => $kondisis[1]->id, // Cukup
                'tanggal_perolehan' => Carbon::now()->subMonths(6)->format('Y-m-d'),
                'jumlah' => 8,
                'status' => 'aktif',
                'kode_aset' => 'RBTV-MIC-001',
            ],
            [
                'barang_id' => $barangs[3]->id, // PC Editing
                'ruangan_id' => $ruangans[1]->id, // Newsroom
                'kondisi_id' => $kondisis[0]->id,
                'tanggal_perolehan' => Carbon::now()->subYear(1)->format('Y-m-d'),
                'jumlah' => 4,
                'status' => 'maintenance',
                'kode_aset' => 'RBTV-PC-001',
            ],
            [
                'barang_id' => $barangs[5]->id, // Lampu
                'ruangan_id' => $ruangans[0]->id,
                'kondisi_id' => $kondisis[2]->id, // Perlu Perbaikan
                'tanggal_perolehan' => Carbon::now()->subYears(3)->format('Y-m-d'),
                'jumlah' => 6,
                'status' => 'aktif',
                'kode_aset' => 'RBTV-LMP-001',
            ],
        ];

        foreach ($asets as $a) {
            Aset::updateOrCreate(['kode_aset' => $a['kode_aset']], $a);
        }
    }
}
