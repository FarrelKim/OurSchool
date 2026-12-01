<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya mengambil data kecamatan untuk kebutuhan dropdown search
        $kecamatans = DB::table('kecamatans')->get();

        // Mengirim data ke view dashboard
        return view('dashboard', compact('kecamatans'));
    }
}