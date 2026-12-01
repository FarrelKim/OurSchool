<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Tampilkan daftar guru dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        $query = Guru::with('sekolah');

        // Search berdasarkan nama atau NIP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nip', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan sekolah
        if ($request->filled('sekolah_id')) {
            $query->where('sekolah_id', $request->sekolah_id);
        }

        $gurus = $query->paginate(15);
        $sekolahs = Sekolah::orderBy('nama')->get();

        session(['guru_previous' => request()->fullUrl()]);

        return view('admin.gurus.index', compact('gurus', 'sekolahs'));
    }

    /**
     * Form tambah guru.
     */
    public function create(Request $request)
    {
        $sekolah_id = $request->query('sekolah_id');
        $sekolahs = Sekolah::orderBy('nama')->get();
        
        return view('admin.gurus.create', compact('sekolahs', 'sekolah_id'));
    }

    /**
     * Simpan data guru baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'           => 'nullable|string|max:255|unique:gurus,nip',
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'pendidikan'    => 'nullable|string|max:255',
            'jurusan'       => 'nullable|string|max:255',
            'alamat'        => 'nullable|string',
            'no_telp'       => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'sekolah_id'    => 'required|exists:sekolahs,id',
        ]);

        Guru::create($validated);

        $previous = session('guru_previous', route('admin.gurus.index'));
        return redirect()->to($previous)->with('success', 'Data guru berhasil ditambahkan');
    }

    /**
     * Detail guru.
     */
    public function show(Guru $guru)
    {
        $guru->load('sekolah');
        return view('admin.gurus.show', compact('guru'));
    }

    /**
     * Form edit guru.
     */
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $sekolah_id = $guru->sekolah_id;
        $sekolahs = Sekolah::orderBy('nama')->get();
        return view('admin.gurus.edit', compact('guru', 'sekolahs', 'sekolah_id'));
    }

    /**
     * Update data guru.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip'           => 'nullable|string|max:255|unique:gurus,nip,'.$id,
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'pendidikan'    => 'nullable|string|max:255',
            'jurusan'       => 'nullable|string|max:255',
            'alamat'        => 'nullable|string',
            'no_telp'       => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'sekolah_id'    => 'required|exists:sekolahs,id',
        ]);

        $guru = Guru::findOrFail($id);
        $guru->update($validated);

        $previous = session('guru_previous', route('admin.gurus.index'));
        return redirect()->to($previous)->with('success', 'Data guru berhasil diperbarui!');
    }

    /**
     * Hapus data guru.
     */
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();
        
        $previous = session('guru_previous', route('admin.gurus.index'));
        return redirect()->to($previous)->with('success', 'Data guru berhasil dihapus!');
    }
}