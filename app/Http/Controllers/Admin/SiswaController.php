<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index(Request $request)
    {
        $query = Siswa::with('sekolah', 'jurusan');

        // Search by name or NISN
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        // Filter by school using sekolah_id
        if ($request->filled('sekolah_id')) {
            $query->where('sekolah_id', $request->sekolah_id);
        }

        $siswas = $query->paginate(15);
        $sekolahs = \App\Models\Sekolah::orderBy('nama')->get();

        session(['siswa_previous' => request()->fullUrl()]);

        return view('admin.siswas.index', compact('siswas', 'sekolahs'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(Request $request)
    {
        $sekolah_id = $request->query('sekolah_id');
        $sekolahs = \App\Models\Sekolah::orderBy('nama')->get();
        
        $jurusans = [];
        if ($sekolah_id) {
            $jurusans = \App\Models\Jurusan::with('sekolah')
                ->where('sekolah_id', $sekolah_id)
                ->orderBy('jurusan')
                ->get();
        }
        
        return view('admin.siswas.create', compact('jurusans', 'sekolahs', 'sekolah_id'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        // Get the selected school to check if it needs jurusan
        $sekolahId = $request->input('sekolah_id');
        $sekolah = \App\Models\Sekolah::find($sekolahId);
        
        // Determine jurusan validation rule based on school type
        // For SMK: jurusan is required
        // For other schools: jurusan is not needed (nullable)
        if ($sekolah && $sekolah->needsJurusan()) {
            $jurusanRule = 'required|exists:jurusans,id';
        } else {
            $jurusanRule = 'nullable';
        }
        
        $validated = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'nisn' => 'nullable|string|max:255|unique:siswas,nisn',
            'nis' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'jurusan_id' => $jurusanRule,
        ], [
            'sekolah_id.required' => 'Sekolah belum dipilih. Silakan pilih sekolah terlebih dahulu.',
            'nama.required' => 'Nama siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'jurusan_id.required' => 'Jurusan wajib diisi untuk sekolah SMK.',
            'nisn.unique' => '❌ NISN Duplikat! NISN ini sudah digunakan oleh siswa lain. Periksa kembali nomor NISN atau gunakan NISN yang berbeda.',
        ]);

        // sekolah_id sudah ada di $validated dari validation rules

        Siswa::create($validated);

        $previous = session('siswa_previous', route('admin.siswas.index'));
        return redirect()->to($previous)->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**
     * Display the specified student.
     */
    public function show(Siswa $siswa)
    {
        $siswa->load('jurusan.sekolah');
        return view('admin.siswas.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Siswa $siswa)
    {
        // Try to get sekolah_id from siswa->sekolah_id, fallback to jurusan->sekolah_id
        $sekolah_id = $siswa->sekolah_id ?? $siswa->jurusan?->sekolah_id;
        $sekolahs = \App\Models\Sekolah::orderBy('nama')->get();
        $jurusans = \App\Models\Jurusan::with('sekolah')
            ->where('sekolah_id', $sekolah_id)
            ->orderBy('jurusan')
            ->get();
        
        return view('admin.siswas.edit', compact('siswa', 'jurusans', 'sekolahs', 'sekolah_id'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        // Get the school to check if it needs jurusan
        // Use sekolah_id from request or fallback to current student's sekolah_id
        $sekolahId = $request->input('sekolah_id') ?? $siswa->sekolah_id;
        $sekolah = \App\Models\Sekolah::find($sekolahId);
        
        // Determine jurusan validation rule based on school type
        // For SMK: jurusan is required
        // For other schools: jurusan is not needed (nullable)
        if ($sekolah && $sekolah->needsJurusan()) {
            $jurusanRule = 'required|exists:jurusans,id';
        } else {
            $jurusanRule = 'nullable';
        }
        
        $validated = $request->validate([
            'nisn' => 'nullable|string|max:255|unique:siswas,nisn,' . $siswa->id,
            'nis' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'jurusan_id' => $jurusanRule,
        ], [
            'nama.required' => 'Nama siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'jurusan_id.required' => 'Jurusan wajib diisi untuk sekolah SMK.',
            'nisn.unique' => '❌ NISN Duplikat! NISN ini sudah digunakan oleh siswa lain. Periksa kembali nomor NISN atau gunakan NISN yang berbeda.',
        ]);

        // Add sekolah_id to the validated data
        $validated['sekolah_id'] = $sekolahId;

        $siswa->update($validated);

        $previous = session('siswa_previous', route('admin.siswas.index'));
        return redirect()->to($previous)->with('success', 'Data siswa berhasil diperbarui');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return back()->with('success', 'Data siswa berhasil dihapus');
    }
}

