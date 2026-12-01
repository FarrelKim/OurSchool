<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EkstraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ekstrakurikuler Sekolah
        $ekstras = [
            ['jenis' => 'olahraga', 'nama' => 'Pramuka', 'sekolah_id' => 1],
            ['jenis' => 'olahraga', 'nama' => 'Paskibra', 'sekolah_id' => 1],
            ['jenis' => 'olahraga', 'nama' => 'PMR', 'sekolah_id' => 1],
            ['jenis' => 'olahraga', 'nama' => 'Futsal', 'sekolah_id' => 1],
            ['jenis' => 'olahraga', 'nama' => 'Basket', 'sekolah_id' => 1],
            ['jenis' => 'olahraga', 'nama' => 'Volly', 'sekolah_id' => 1],
            ['jenis' => 'seni', 'nama' => 'Seni Tari', 'sekolah_id' => 1],
            ['jenis' => 'seni', 'nama' => 'Seni Musik', 'sekolah_id' => 1],
            ['jenis' => 'seni', 'nama' => 'Teater', 'sekolah_id' => 1],
            ['jenis' => 'seni', 'nama' => 'Marching Band', 'sekolah_id' => 1],
            ['jenis' => 'ilmiah', 'nama' => 'Robotik', 'sekolah_id' => 1],
            ['jenis' => 'ilmiah', 'nama' => 'KIR (Karya Ilmiah Remaja)', 'sekolah_id' => 1],
        ];

        foreach ($ekstras as $ekstra) {
            \App\Models\Ekstrakurikuler::create($ekstra);
        }
    }
}
