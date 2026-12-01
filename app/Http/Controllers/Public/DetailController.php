<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Kecamatan; // Ditambahkan jika ingin menampilkan filter di halaman daftar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DetailController extends Controller
{
    /**
     * Menampilkan daftar semua sekolah dengan filter dinamis
     */
    public function index(Request $request)
    {
        $query = Sekolah::query();

        // Debugging: Mencatat parameter yang masuk ke log Laravel
        Log::info('Sekolah Filter Request', [
            'desa_id' => $request->desa_id,
            'jenjang' => $request->jenjang,
            'jenis' => $request->jenis,
            'status' => $request->status,
            'cari'    => $request->cari,
        ]);

        // 1. Filter Berdasarkan Wilayah/Desa (Biasanya dari Dashboard)
        // Hanya filter jika desa_id adalah numerik (bukan text placeholder)
        if ($request->filled('desa_id') && is_numeric($request->desa_id)) {
            $query->where('desa_id', $request->desa_id);
            Log::info('Filtering by desa_id: ' . $request->desa_id);
        }

        // 2. Filter Berdasarkan Jenjang (Dari Dashboard atau Link Footer)
        if ($request->filled('jenjang') && $request->jenjang !== 'semua') {
            $jenjang = $request->jenjang;
            
            $query->where(function($q) use ($jenjang) {
                // Mencari di kolom 'jenjang' secara spesifik
                $q->where('jenjang', 'LIKE', '%' . $jenjang . '%')
                  // Sebagai cadangan, mencari kata jenjang di dalam Nama Sekolah
                  ->orWhere('nama', 'LIKE', '%' . $jenjang . '%');
            });
            Log::info('Filtering by jenjang: ' . $jenjang);
        }

        // 3. Filter Berdasarkan Jenis Sekolah (SD, SMP, SMA, SMK)
        if ($request->filled('jenis')) {
            $jenis = strtoupper($request->jenis);
            $query->where('jenjang', 'LIKE', '%' . $jenis . '%');
            Log::info('Filtering by jenis: ' . $jenis);
        }

        // 4. Filter Berdasarkan Status (Negeri/Swasta)
        if ($request->filled('status')) {
            $status = ucfirst(strtolower($request->status));
            $query->where('status', $status);
            Log::info('Filtering by status: ' . $status);
        }

        // 5. Filter Berdasarkan Pencarian Nama, NPSN, Jenis, atau Alamat
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $cariUpper = strtoupper($cari);
            
            // Cek apakah ada jenis sekolah (SD, SMP, SMA, SMK) di dalam search term
            $jenisList = ['SD', 'SMP', 'SMA', 'SMK'];
            $foundJenis = null;
            
            foreach ($jenisList as $jenis) {
                if (strpos($cariUpper, $jenis) !== false) {
                    $foundJenis = $jenis;
                    break;
                }
            }
            
            if ($foundJenis) {
                // Jika ada jenis sekolah, split search term menjadi jenis dan kata kunci lainnya
                $parts = array_filter(array_map('trim', explode($foundJenis, $cari)));
                $additionalKeyword = trim(implode(' ', $parts));
                
                // Hapus duplikat jenis dalam additional keyword
                $additionalKeyword = trim(str_ireplace($foundJenis, '', $additionalKeyword));
                

                $query->where(function($q) use ($foundJenis, $additionalKeyword) {
                    // Harus jenis sekolah yang cocok
                    $q->where('jenjang', 'LIKE', '%' . $foundJenis . '%');
                    
                    // Jika ada keyword tambahan, filter nama juga
                    if (!empty($additionalKeyword)) {
                        $q->where('nama', 'LIKE', '%' . $additionalKeyword . '%');
                    }
                });
                Log::info('Filtering by school type search: ' . $cari . ' (Jenis: ' . $foundJenis . ', Keyword: ' . $additionalKeyword . ')');
            } else {
                // Jika tidak ada jenis sekolah, cari nama, NPSN, atau alamat
                $query->where(function($q) use ($cari) {
                    $q->where('nama', 'LIKE', '%' . $cari . '%')
                      ->orWhere('npsn', 'LIKE', '%' . $cari . '%')
                      ->orWhere('alamat', 'LIKE', '%' . $cari . '%');
                });
                Log::info('Filtering by search: ' . $cari);
            }
        }

        // 6. Filter Berdasarkan Alamat
        if ($request->filled('alamat')) {
            $alamat = $request->alamat;
            $query->where('alamat', 'LIKE', '%' . $alamat . '%');
            Log::info('Filtering by alamat: ' . $alamat);
        }

        // Eksekusi Query dengan Pagination (9 per halaman)
        // Urutkan: Favorit di depan, lalu SMK Texmaco, lalu yang lain berdasarkan ID
        $sekolahs = $query->orderByRaw("is_favorite DESC, CASE WHEN nama LIKE '%Texmaco%' THEN 0 ELSE 1 END, id ASC")->paginate(9);

        $infoMessage = null;

        // Jika query kosong akibat filter, kembalikan semua sekolah + pesan saran
        if ($sekolahs->total() === 0 && ($request->filled('cari') || $request->filled('jenis') || $request->filled('status') || $request->filled('desa_id') || $request->filled('alamat'))) {
            $infoMessage = 'Tidak ditemukan sekolah dengan filter ini. Menampilkan semua sekolah.';
            $sekolahs = Sekolah::orderByRaw("is_favorite DESC, CASE WHEN nama LIKE '%Texmaco%' THEN 0 ELSE 1 END, id ASC")->paginate(9);
        } elseif ($sekolahs->total() === 0) {
            // Jika benar-benar tidak ada data sekolah
            $infoMessage = 'Data sekolah belum tersedia. Silakan isi dengan data sekolah di admin.';
        }

        // Opsional: Mengambil data kecamatan jika halaman /sekolah punya dropdown filter sendiri
        $kecamatans = Kecamatan::all();

        Log::info('Total results: ' . $sekolahs->total());

        // Mengirim data ke view public/sekolah.blade.php
        return view('public.sekolah', compact('sekolahs', 'kecamatans', 'infoMessage'));
    }

    /**
     * Menampilkan detail lengkap satu sekolah berdasarkan ID
     */
    public function show($id)
    {
        // Menggunakan Eager Loading (with) agar tidak berat saat query relasi banyak
        $sekolah = Sekolah::with([
            'desa.kecamatan.kabupaten.provinsi',
            'gurus',
            'siswas', 
            'jurusans',
            'fasilitas',
            'prestasis',
            'galeris',
            'ekstrakurikulers'
        ])->findOrFail($id);

        return view('public.detail', compact('sekolah'));
    }

    /**
     * Menampilkan halaman peta sekolah
     */
    public function map()
    {
        return view('public.map');
    }

    /**
     * API endpoint untuk mendapatkan data lokasi sekolah dalam format JSON
     */
    public function getSchoolLocations()
    {
        $sekolahs = Sekolah::select('id', 'nama', 'alamat', 'lat', 'long', 'status', 'jenjang', 'npsn', 'akreditasi')
                           ->whereNotNull('lat')
                           ->whereNotNull('long')
                           ->get();

        return response()->json($sekolahs);
    }
}