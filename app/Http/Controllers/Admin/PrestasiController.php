<?php

namespace App\Http\Controllers\Admin;

use App\Models\Prestasi;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class PrestasiController
{
    public function create(Sekolah $sekolah)
    {
        return view('admin.prestasis.create', compact('sekolah'));
    }

    public function store(Sekolah $sekolah, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_prestasi' => 'required|in:Akademik,Non-Akademik,Olahraga,Seni',
            'tingkat' => 'required|in:Internasional,Nasional,Provinsi,Kota/Kabupaten,Sekolah',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'keterangan' => 'nullable|string',
        ]);

        $sekolah->prestasis()->create($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#prestasi')
            ->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function edit(Sekolah $sekolah, Prestasi $prestasi)
    {
        return view('admin.prestasis.edit', compact('sekolah', 'prestasi'));
    }

    public function update(Sekolah $sekolah, Prestasi $prestasi, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_prestasi' => 'required|in:Akademik,Non-Akademik,Olahraga,Seni',
            'tingkat' => 'required|in:Internasional,Nasional,Provinsi,Kota/Kabupaten,Sekolah',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'keterangan' => 'nullable|string',
        ]);

        $prestasi->update($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#prestasi')
            ->with('success', 'Prestasi berhasil diperbarui!');
    }

    public function destroy(Sekolah $sekolah, Prestasi $prestasi)
    {
        $prestasi->delete();

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#prestasi')
            ->with('success', 'Prestasi berhasil dihapus!');
    }
}
