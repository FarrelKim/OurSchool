<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('desas')->truncate();
        DB::table('kecamatans')->truncate();
        DB::table('kabupatens')->truncate();
        DB::table('provinsis')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Tambah Provinsi
        DB::table('provinsis')->insert([
            'id' => 1,
            'kode' => '33',
            'provinsi' => 'JAWA TENGAH',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Tambah Kabupaten (Kota Semarang)
        DB::table('kabupatens')->insert([
            'id' => 1,
            'provinsi_id' => 1,
            'kode' => '3374',
            'kabupaten' => 'KOTA SEMARANG',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Tambah 16 Kecamatan Semarang
        $kecamatans = [
            ['id' => 1, 'kode' => '337401', 'kecamatan' => 'SEMARANG BARAT'],
            ['id' => 2, 'kode' => '337402', 'kecamatan' => 'SEMARANG TIMUR'],
            ['id' => 3, 'kode' => '337403', 'kecamatan' => 'SEMARANG UTARA'],
            ['id' => 4, 'kode' => '337404', 'kecamatan' => 'SEMARANG TENGAH'],
            ['id' => 5, 'kode' => '337405', 'kecamatan' => 'SEMARANG SELATAN'],
            ['id' => 6, 'kode' => '337406', 'kecamatan' => 'GAJAHMUNGKUR'],
            ['id' => 7, 'kode' => '337407', 'kecamatan' => 'GAYAMSARI'],
            ['id' => 8, 'kode' => '337408', 'kecamatan' => 'GENUK'],
            ['id' => 9, 'kode' => '337409', 'kecamatan' => 'PEDURUNGAN'],
            ['id' => 10, 'kode' => '337410', 'kecamatan' => 'TEMBALANG'],
            ['id' => 11, 'kode' => '337411', 'kecamatan' => 'BANYUMANIK'],
            ['id' => 12, 'kode' => '337412', 'kecamatan' => 'GUNUNGPATI'],
            ['id' => 13, 'kode' => '337413', 'kecamatan' => 'MIJEN'],
            ['id' => 14, 'kode' => '337414', 'kecamatan' => 'NGALIYAN'],
            ['id' => 15, 'kode' => '337415', 'kecamatan' => 'TUGU'],
            ['id' => 16, 'kode' => '337416', 'kecamatan' => 'CANDISARI'],
        ];

        foreach ($kecamatans as $kecamatan) {
            DB::table('kecamatans')->insert([
                'id' => $kecamatan['id'],
                'kabupaten_id' => 1,
                'kode' => $kecamatan['kode'],
                'kecamatan' => $kecamatan['kecamatan'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Jalankan KelurahanSemarangSeeder untuk mengisi semua kelurahan
        $this->call(KelurahanSemarangSeeder::class);
    }
}