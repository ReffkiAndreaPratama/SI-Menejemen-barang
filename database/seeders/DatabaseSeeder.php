<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            StaffSeeder::class,

            // PimpinanSeeder::class, // Skip missing
            KategoriSeeder::class,
            RuanganSeeder::class,
            KondisiSeeder::class,
            BarangSeeder::class,
            AsetSeeder::class,
            RBTVAssetsSeeder::class,
            BarangMasukSeeder::class,
            BarangKeluarSeeder::class
        ]);
    }
}
