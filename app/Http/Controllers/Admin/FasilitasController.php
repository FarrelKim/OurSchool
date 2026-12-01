<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fasilitas;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class FasilitasController
{
    public function create(Sekolah $sekolah)
    {
        return view('admin.fasilitas.create', compact('sekolah'));
    }

    public function store(Sekolah $sekolah, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:Ruang Belajar,Laboratorium,Olahraga,Perpustakaan,Kantin,Kesehatan,Lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $sekolah->fasilitas()->create($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#fasilitas')
            ->with('success', 'Fasilitas berhasil ditambahkan!');
    }

    public function edit(Sekolah $sekolah, Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.edit', compact('sekolah', 'fasilitas'));
    }

    public function update(Sekolah $sekolah, Fasilitas $fasilitas, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:Ruang Belajar,Laboratorium,Olahraga,Perpustakaan,Kantin,Kesehatan,Lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $fasilitas->update($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#fasilitas')
            ->with('success', 'Fasilitas berhasil diperbarui!');
    }

    public function destroy(Sekolah $sekolah, Fasilitas $fasilitas)
    {
        $fasilitas->delete();

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#fasilitas')
            ->with('success', 'Fasilitas berhasil dihapus!');
    }
}
