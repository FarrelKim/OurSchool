<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SekolahController extends Controller
{
    public function index(Request $request)
    {
        $query = Sekolah::with('desa');
        
        // Filter berdasarkan jenjang jika ada parameter
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }
        
        $sekolahs = $query->orderBy('is_favorite', 'desc')->latest()->paginate(10);
        
        // Store filters and current page in session to preserve them across redirects
        $filters = $request->only('jenjang', 'page');
        session([
            'sekolah_filters' => $filters,
            'sekolah_previous' => request()->fullUrl(),
        ]);
        
        // Ambil semua jenjang yang ada untuk dropdown filter
        $jenjangList = Sekolah::select('jenjang')->distinct()->orderBy('jenjang')->pluck('jenjang');
        
        return view('admin.sekolahs.index', compact('sekolahs', 'jenjangList'));
    }

    public function create()
    {
        // 1. Ambil semua data kecamatan untuk dropdown pertama
        $kecamatans = Kecamatan::orderBy('kecamatan', 'asc')->get();

        // 2. Kirim variabel $kecamatans ke view
        return view('admin.sekolahs.create', compact('kecamatans'));
    }

    // Tambahkan juga fungsi ini untuk melayani AJAX (Fetch Desa)
    public function getDesa($kecamatan_id)
    {
        $desas = Desa::where('kecamatan_id', $kecamatan_id)->get();
        return response()->json($desas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'npsn' => 'required|unique:sekolahs',
            'nama' => 'required',
            'alamat' => 'required',
            'kecamatan_id' => 'required|exists:kecamatans,id',
            'desa_id' => 'required|exists:desas,id',
            'kepala_sekolah' => 'required',
            'jenjang' => 'nullable|string',
            'status' => 'nullable|in:negeri,swasta',
            'rw' => 'nullable|string',
            'rt' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'no_fax' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'lat' => 'nullable|numeric',
            'long' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_ppdb' => 'nullable|url',
            'akreditasi' => 'nullable|string',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sekolahs', 'public');
        }

        Sekolah::create($data);

        // Preserve filter parameters from session
        $filters = session('sekolah_filters', []);
        $prevUrl = session('sekolah_previous', route('admin.sekolahs.index', $filters));

        return redirect()->to($prevUrl)
            ->with('success', 'Sekolah berhasil ditambahkan');
    }

    public function edit(Sekolah $sekolah)
    {
        $kecamatans = Kecamatan::orderBy('kecamatan', 'asc')->get();
        $desas = Desa::all();
        return view('admin.sekolahs.edit', compact('sekolah', 'kecamatans', 'desas'));
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        $request->validate([
            'npsn' => 'required|unique:sekolahs,npsn,' . $sekolah->id,
            'nama' => 'required',
            'alamat' => 'required',
            'desa_id' => 'required',
            'kepala_sekolah' => 'required',
            'jenjang' => 'nullable|string',
            'status' => 'nullable|in:negeri,swasta',
            'rw' => 'nullable|string',
            'rt' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'no_fax' => 'nullable|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'lat' => 'nullable|numeric',
            'long' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_ppdb' => 'nullable|url',
            'akreditasi' => 'nullable|string',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($sekolah->image && Storage::disk('public')->exists($sekolah->image)) {
                Storage::disk('public')->delete($sekolah->image);
            }
            $data['image'] = $request->file('image')->store('sekolahs', 'public');
        }

        $sekolah->update($data);

        // Preserve filter parameters from session
        $filters = session('sekolah_filters', []);
        $prevUrl = session('sekolah_previous', route('admin.sekolahs.index', $filters));

        return redirect()->to($prevUrl)
            ->with('success', 'Sekolah berhasil diperbarui');
    }

    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();
        
        // Preserve filter parameters from session
        $filters = session('sekolah_filters', []);
        $prevUrl = session('sekolah_previous', route('admin.sekolahs.index', $filters));

        return redirect()->to($prevUrl)
            ->with('success', 'Sekolah berhasil dihapus');
    }

    public function detailEdit(Sekolah $sekolah)
    {
        // Mengambil data sekolah beserta semua tabel yang berelasi untuk diedit
        $sekolah = Sekolah::with([
            'jurusans.siswas',
            'prestasis',
            'galeris',
            'fasilitas',
            'ekstrakurikulers',
            'gurus',
            'siswas'
        ])->findOrFail($sekolah->id);

        // Mengarah ke halaman edit detail sekolah
        return view('admin.sekolahs.detail-edit', compact('sekolah'));
    }

//public
    public function show($id)
{
    // Mengambil data sekolah beserta semua tabel yang berelasi
    $sekolah = Sekolah::with([
        'jurusans.siswas',
        'prestasis',
        'galeris',
        'fasilitas',
        'ekstrakurikulers',
        'gurus',
        'siswas'
    ])->findOrFail($id);

    // Mengarah ke resources/views/admin/sekolahs/show.blade.php
    return view('admin.sekolahs.show', compact('sekolah'));
}

    public function toggleFavorite(Sekolah $sekolah)
    {
        $sekolah->update([
            'is_favorite' => !$sekolah->is_favorite
        ]);

        return redirect()->back()
            ->with('success', $sekolah->is_favorite ? 'Sekolah ditambahkan ke favorit' : 'Sekolah dihapus dari favorit');
    }
}
