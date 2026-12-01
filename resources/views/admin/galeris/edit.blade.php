@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #2563eb;
        --primary-soft: #eff6ff;
        --bg-body: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --white: #ffffff;
        --border-color: #e2e8f0;
    }

    * { 
        margin: 0; padding: 0; box-sizing: border-box; 
        font-family: 'Inter', sans-serif;
    }
    
    body { 
        background-color: var(--bg-body); 
        color: var(--text-dark);
        min-height: 100vh;
    }
    
    .layout-wrapper {
        display: flex;
        width: 100%;
    }

    main { 
        flex: 1;
        margin-left: 160px;
        min-height: 100vh;
        transition: all 0.3s ease;
    }
    
    .main-container { 
        width: 100%;
        max-width: 1000px; 
        margin: 0;        
        padding: 40px;    
    }
    
    .page-header {
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h1 { font-size: 1.75rem; font-weight: 700; color: var(--text-dark); letter-spacing: -0.02em; }
    
    .btn-back {
        background: var(--white); color: var(--text-muted); border: 1px solid var(--border-color);
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
    }
    .btn-back:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }

    .form-card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .form-group { margin-bottom: 24px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark); font-size: 0.9rem; }
    input, select, textarea { 
        width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; transition: 0.3s; font-size: 0.9rem;
    }
    input:focus, select:focus, textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft); }
    .btn-save { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; margin-top: 20px; transition: 0.2s; }
    .btn-save:hover { background: #1d4ed8; transform: translateY(-1px); }

    .image-preview {
        margin-top: 15px;
        max-width: 300px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .image-preview img {
        width: 100%;
        height: auto;
    }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>Edit Foto Galeri</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Perbarui foto dan informasi galeri</p>
                </div>
                <a href="{{ route('admin.sekolahs.detail', $galeri->sekolah) }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="form-card">
                <form action="{{ route('admin.galeris.update', [$galeri->sekolah, $galeri]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Foto</label>
                        <input type="text" name="judul" placeholder="Contoh: Upacara Bendera, Acara Olahraga" required value="{{ $galeri->judul }}">
                        @error('judul')<span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Penjelasan tentang foto ini...">{{ $galeri->deskripsi }}</textarea>
                        @error('deskripsi')<span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>

                    @if($galeri->image)
                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <div class="image-preview">
                            <img src="{{ asset('storage/' . $galeri->image) }}" alt="{{ $galeri->judul }}">
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label>Ganti Foto (Opsional)</label>
                        <input type="file" name="image" accept="image/*">
                        <small style="color: var(--text-muted);">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, GIF (Max 2MB)</small>
                        @error('image')<span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>
</div>

@endsection
