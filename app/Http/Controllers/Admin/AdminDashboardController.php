<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sekolah' => DB::table('sekolahs')->count(),
            'guru' => DB::table('gurus')->count(),
            'siswa' => DB::table('siswas')->count(),
            'prestasi' => DB::table('prestasis')->count(),
            'jurusan' => DB::table('jurusans')->count(),
            'fasilitas' => DB::table('fasilitas')->count(),
            'ekstrakurikuler' => DB::table('ekstrakurikulers')->count(),
            'galeri' => DB::table('galeris')->count(),
            'siswa_laki' => DB::table('siswas')->where('jenis_kelamin', 'L')->count(),
            'siswa_perempuan' => DB::table('siswas')->where('jenis_kelamin', 'P')->count(),
            'guru_laki' => DB::table('gurus')->where('jenis_kelamin', 'L')->count(),
            'guru_perempuan' => DB::table('gurus')->where('jenis_kelamin', 'P')->count(),
        ];

        $sekolahs = Sekolah::with('desa')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'sekolahs'));
    }
}
