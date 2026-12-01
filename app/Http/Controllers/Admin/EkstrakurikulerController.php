<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ekstrakurikuler;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class EkstrakurikulerController
{
    public function create(Sekolah $sekolah)
    {
        return view('admin.ekstrakurikulers.create', compact('sekolah'));
    }

    public function store(Sekolah $sekolah, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:Olahraga,Seni,Akademik,Kepramukaan,Sosial,Budaya,Lainnya',
        ]);

        $sekolah->ekstrakurikulers()->create($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#ekstrakurikuler')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan!');
    }

    public function edit(Sekolah $sekolah, Ekstrakurikuler $ekstrakurikuler)
    {
        return view('admin.ekstrakurikulers.edit', compact('sekolah', 'ekstrakurikuler'));
    }

    public function update(Sekolah $sekolah, Ekstrakurikuler $ekstrakurikuler, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:Olahraga,Seni,Akademik,Kepramukaan,Sosial,Budaya,Lainnya',
        ]);

        $ekstrakurikuler->update($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#ekstrakurikuler')
            ->with('success', 'Ekstrakurikuler berhasil diperbarui!');
    }

    public function destroy(Sekolah $sekolah, Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#ekstrakurikuler')
            ->with('success', 'Ekstrakurikuler berhasil dihapus!');
    }
}
