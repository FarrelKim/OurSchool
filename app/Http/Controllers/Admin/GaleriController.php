<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController
{
    public function create(Sekolah $sekolah)
    {
        return view('admin.galeris.create', compact('sekolah'));
    }

    public function store(Sekolah $sekolah, Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('galeri', 'public');
            $validated['image'] = $path;
        }

        $sekolah->galeris()->create($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#galeri')
            ->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function edit(Sekolah $sekolah, Galeri $galeri)
    {
        return view('admin.galeris.edit', compact('sekolah', 'galeri'));
    }

    public function update(Sekolah $sekolah, Galeri $galeri, Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($galeri->image) {
                Storage::disk('public')->delete($galeri->image);
            }
            // Store new image
            $path = $request->file('image')->store('galeri', 'public');
            $validated['image'] = $path;
        }

        $galeri->update($validated);

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#galeri')
            ->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroy(Sekolah $sekolah, Galeri $galeri)
    {
        // Delete image if exists
        if ($galeri->image) {
            Storage::disk('public')->delete($galeri->image);
        }

        $galeri->delete();

        return redirect(route('admin.sekolahs.detail', $sekolah) . '#galeri')
            ->with('success', 'Galeri berhasil dihapus!');
    }
}
