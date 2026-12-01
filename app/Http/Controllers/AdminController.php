<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik Ringkas
        $stats = [
            'sekolah' => DB::table('sekolahs')->count(),
            'guru' => DB::table('gurus')->count(),
            'kecamatan' => DB::table('kecamatans')->count(),
            'prestasi' => DB::table('prestasis')->count(),
        ];

        // Ambil data sekolah terbaru untuk tabel
        $sekolahs = DB::table('sekolahs')
            ->leftJoin('desas', 'sekolahs.desa_id', '=', 'desas.id')
            ->leftJoin('kecamatans', 'desas.kecamatan_id', '=', 'kecamatans.id')
            ->select('sekolahs.*', 'kecamatans.kecamatan')
            ->orderBy('sekolahs.created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'sekolahs'));
    }

        public function create()
    {
        $kecamatans = DB::table('kecamatans')->get();
        return view('admin.sekolah_tambah', compact('kecamatans'));
    }

    public function store(Request $request)
    {
        // Validasi & Simpan Foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('sekolah', 'public');
        }

        DB::table('sekolahs')->insert([
            'nama' => $request->nama,
            'npsn' => $request->npsn,
            'desa_id' => $request->desa_id,
            'alamat' => $request->alamat,
            'kepala_sekolah' => $request->kepala_sekolah,
            'image' => $fotoPath,
            'link_ppdb' => $request->link_ppdb,
            'created_at' => now(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Sekolah berhasil ditambah!');
    }

    // Fungsi untuk Menghapus Sekolah
    public function destroy($id)
    {
        DB::table('sekolahs')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data sekolah berhasil dihapus!');
    }

    // Fungsi untuk Menampilkan Halaman Edit
    public function edit($id)
    {
        $sekolah = DB::table('sekolahs')->where('id', $id)->first();
        $kecamatans = DB::table('kecamatans')->get();
        return view('admin.sekolah_edit', compact('sekolah', 'kecamatans'));
    }

    // Fungsi untuk Menyimpan Perubahan (Update)
    public function update(Request $request, $id)
    {
        $data = [
            'nama' => $request->nama,
            'npsn' => $request->npsn,
            'alamat' => $request->alamat,
            'desa_id' => $request->desa_id,
            'kepala_sekolah' => $request->kepala_sekolah,
            'link_ppdb' => $request->link_ppdb,
            'updated_at' => now(),
        ];

        if ($request->hasFile('foto')) {
            $data['image'] = $request->file('foto')->store('sekolah', 'public');
        }

        DB::table('sekolahs')->where('id', $id)->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil diperbarui!');
    }
}