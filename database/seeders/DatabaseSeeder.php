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
        // Urutan ini SANGAT PENTING agar tidak terjadi Foreign Key Error
        $this->call([
            UserSeeder::class,          // 0. User Admin (harus pertama)
            WilayahSeeder::class,        // 1. Fondasi Wilayah (Provinsi s/d Desa)
            SekolahSeeder::class,        // 2. Data Utama Sekolah
            SekolahRelasiSeeder::class,  // 3. Relasi (Guru, Jurusan, Siswa, dll)
        ]);
    }
}