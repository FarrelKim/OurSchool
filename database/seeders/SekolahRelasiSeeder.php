<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SekolahRelasiSeeder extends Seeder
{
    public function run()
    {
        // Gunakan ID sekolah yang sudah ada
        $sekolahId = 1;

        // Kosongkan tabel relasi dulu agar tidak duplikat saat running ulang
        // Urutan truncate harus dari yang paling bawah (anak) ke atas (induk)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('gurus')->truncate();
        DB::table('fasilitas')->truncate();
        DB::table('jurusans')->truncate();
        DB::table('siswas')->truncate();
        DB::table('prestasis')->truncate();
        DB::table('galeris')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed Tabel Guru (Gunakan 'L' atau 'P' untuk jenis_kelamin)
        DB::table('gurus')->insert([
            [
                'sekolah_id' => $sekolahId,
                'nip' => '19804304304012',
                'nama' => 'Budi Speed, S.Kom',
                'jenis_kelamin' => 'L', // Diubah jadi inisial agar aman dari ENUM error
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1986-04-22',
                'pendidikan' => 'S1 Teknik Informatika',
                'jurusan' => 'RPL',
                'alamat' => 'Jl. Keramat No. 12',
                'no_telp' => '08123455439',
                'email' => 'budi@gmail.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Seed Tabel Jurusan
        $jurusanId = DB::table('jurusans')->insertGetId([
            'sekolah_id' => $sekolahId,
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'keterangan' => 'Fokus pada pengembangan perangkat lunak dan aplikasi.',
            'tahun' => '2024',
            'kurikulum' => 'Merdeka',
            'akreditasi' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

       // 3. Seed Tabel Siswa
        DB::table('siswas')->insert([
            [
                'jurusan_id' => $jurusanId, // Relasi ke tabel jurusan
                'nisn' => '0012345566',
                'nis' => '20241200',
                'nama' => 'Wawan Setiawan',
                'jenis_kelamin' => 'L', // Mengikuti aturan ENUM
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '2008-05-29',
                'pendidikan' => 'SMP', 
                'alamat' => 'Jl. Pemuda No. 5',
                'no_telp' => '0812999933248', // Tambahkan ini sesuai error
                'email' => 'wawan@student.com', // Tambahkan juga untuk jaga-jaga
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Seed Tabel Fasilitas
        DB::table('fasilitas')->insert([
            ['sekolah_id' => $sekolahId, 'nama' => 'Bengkel', 'jenis' => 'Sarana', 'keterangan' => '2 Mobil untuk dioprek', 'created_at' => now()],
        ]);

        // 5. Seed Tabel Prestasi
        DB::table('prestasis')->insert([
            ['sekolah_id' => $sekolahId, 'nama' => 'Juara 1 Olimpiade Sains Nasional', 'jenis_prestasi' => 'Akademik', 'tingkat' => 'Nasional', 'keterangan' => 'Sains', 'created_at' => now()],
        ]);
    }
}