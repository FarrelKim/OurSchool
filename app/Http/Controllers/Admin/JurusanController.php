<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jurusan;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class JurusanController
{
    public function create(Sekolah $sekolah)
    {
        // Only SMK schools can have jurusan
        if (!$sekolah->needsJurusan()) {
            abort(403, 'Sekolah ini tidak memerlukan jurusan.');
        }

        return view('admin.jurusans.create', compact('sekolah'));
    }

    public function store(Sekolah $sekolah, Request $request)
    {
        // Only SMK schools can have jurusan
        if (!$sekolah->needsJurusan()) {
            abort(403, 'Sekolah ini tidak memerlukan jurusan.');
        }

        $validated = $request->validate([
            'jurusan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kurikulum' => 'nullable|string|max:255',
            'tahun' => 'nullable|integer|min:1900|max:'.date('Y'),
            'akreditasi' => 'nullable|in:A,B,C,Belum Terakreditasi',
        ]);

        $sekolah->jurusans()->create($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#jurusan')
            ->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Sekolah $sekolah, Jurusan $jurusan)
    {
        // Only SMK schools can have jurusan
        if (!$sekolah->needsJurusan()) {
            abort(403, 'Sekolah ini tidak memerlukan jurusan.');
        }

        return view('admin.jurusans.edit', compact('sekolah', 'jurusan'));
    }

    public function update(Sekolah $sekolah, Jurusan $jurusan, Request $request)
    {
        // Only SMK schools can have jurusan
        if (!$sekolah->needsJurusan()) {
            abort(403, 'Sekolah ini tidak memerlukan jurusan.');
        }

        $validated = $request->validate([
            'jurusan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kurikulum' => 'nullable|string|max:255',
            'tahun' => 'nullable|integer|min:1900|max:'.date('Y'),
            'akreditasi' => 'nullable|in:A,B,C,Belum Terakreditasi',
        ]);

        $jurusan->update($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#jurusan')
            ->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Sekolah $sekolah, Jurusan $jurusan)
    {
        // Only SMK schools can have jurusan
        if (!$sekolah->needsJurusan()) {
            abort(403, 'Sekolah ini tidak memerlukan jurusan.');
        }

        $jurusan->delete();

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#jurusan')
            ->with('success', 'Jurusan berhasil dihapus!');
    }
}
