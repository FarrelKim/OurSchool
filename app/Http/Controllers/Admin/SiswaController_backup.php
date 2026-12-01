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
    public function index()
    {
        $siswas = Siswa::paginate(15);
        return view('admin.siswas.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('admin.siswas.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'nullable|string|max:255',
            'nis' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'jurusan_id' => 'nullable|exists:jurusans,id',
        ]);

        Siswa::create($validated);

        return redirect()->route('admin.siswas.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**
     * Display the specified student.
     */
    public function show(Siswa $siswa)
    {
        return view('admin.siswas.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Siswa $siswa)
    {
        return view('admin.siswas.edit', compact('siswa'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn' => 'nullable|string|max:255',
            'nis' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'pendidikan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'jurusan_id' => 'nullable|exists:jurusans,id',
        ]);

        $siswa->update($validated);

        return redirect()->route('admin.siswas.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('admin.siswas.index')->with('success', 'Data siswa berhasil dihapus');
    }
}
