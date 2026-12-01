<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KecamatanSemarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Matikan pengecekan foreign key agar bisa mengosongkan tabel
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // 2. Kosongkan tabel kecamatans (mereset ID kembali ke 1)
        DB::table('kecamatans')->truncate();
        
        // 3. Nyalakan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 4. Data 16 Kecamatan di Kota Semarang
        $kecamatans = [
            ['id' => 1,  'kode' => '337401', 'kecamatan' => 'SEMARANG BARAT'],
            ['id' => 2,  'kode' => '337402', 'kecamatan' => 'SEMARANG TIMUR'],
            ['id' => 3,  'kode' => '337403', 'kecamatan' => 'SEMARANG UTARA'],
            ['id' => 4,  'kode' => '337404', 'kecamatan' => 'SEMARANG TENGAH'],
            ['id' => 5,  'kode' => '337405', 'kecamatan' => 'SEMARANG SELATAN'],
            ['id' => 6,  'kode' => '337406', 'kecamatan' => 'GAJAHMUNGKUR'],
            ['id' => 7,  'kode' => '337407', 'kecamatan' => 'GAYAMSARI'],
            ['id' => 8,  'kode' => '337408', 'kecamatan' => 'GENUK'],
            ['id' => 9,  'kode' => '337409', 'kecamatan' => 'PEDURUNGAN'],
            ['id' => 10, 'kode' => '337410', 'kecamatan' => 'TEMBALANG'],
            ['id' => 11, 'kode' => '337411', 'kecamatan' => 'BANYUMANIK'],
            ['id' => 12, 'kode' => '337412', 'kecamatan' => 'GUNUNGPATI'],
            ['id' => 13, 'kode' => '337413', 'kecamatan' => 'MIJEN'],
            ['id' => 14, 'kode' => '337414', 'kecamatan' => 'NGALIYAN'],
            ['id' => 15, 'kode' => '337415', 'kecamatan' => 'TUGU'],
            ['id' => 16, 'kode' => '337416', 'kecamatan' => 'CANDISARI'],
        ];

        // 5. Proses Insert data ke database
        foreach ($kecamatans as $kec) {
            DB::table('kecamatans')->insert([
                'id'           => $kec['id'],
                'kabupaten_id' => 1, // Pastikan ID 1 (Kota Semarang) sudah ada di tabel kabupatens
                'kode'         => $kec['kode'],
                'kecamatan'    => $kec['kecamatan'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }
    }
}