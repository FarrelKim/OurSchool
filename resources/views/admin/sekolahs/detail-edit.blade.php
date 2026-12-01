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
        max-width: 1400px; 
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
    .page-header p { color: var(--text-muted); font-size: 0.9rem; }
    
    .btn-back {
        background: var(--white); color: var(--text-muted); border: 1px solid var(--border-color);
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
    }
    .btn-back:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }

    .detail-card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .detail-header {
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--primary);
    }

    .detail-header h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .detail-header p {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-top: 4px;
    }

    .items-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }

    .item-box {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.2s;
    }

    .item-box:hover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .item-info h3 {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .item-info p {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .item-actions {
        display: flex;
        gap: 6px;
    }

    .btn-icon-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: white;
        color: var(--text-muted);
        transition: 0.2s;
        cursor: pointer;
        text-decoration: none;
        font-size: 0.8rem;
    }

    .btn-icon-sm:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-soft);
    }

    .btn-add {
        background: var(--primary);
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        text-decoration: none;
        margin-top: 16px;
    }

    .btn-add:hover {
        background: #1d4ed8;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 2.5rem;
        opacity: 0.3;
        margin-bottom: 12px;
        display: block;
    }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
        .items-list { grid-template-columns: 1fr; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>Edit Detail Sekolah</h1>
                    <p>Kelola data detail sekolah: jurusan, prestasi, fasilitas, dll.</p>
                </div>
                <a href="{{ route('admin.sekolahs.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- School Info Header -->
            <div class="detail-card">
                <h2 style="font-size: 1.5rem; margin: 0;">{{ $sekolah->nama }}</h2>
                <p style="color: var(--text-muted); margin: 8px 0 0 0;">{{ $sekolah->desa->desa ?? '-' }}, {{ $sekolah->desa->kecamatan->kecamatan ?? '-' }}</p>
            </div>

            <!-- Jurusan Section -->
            @if($sekolah->needsJurusan())
            <div class="detail-card" id="jurusan">
                <div class="detail-header">
                    <h2><i class="fa-solid fa-book"></i> Kompetensi Keahlian (Jurusan)</h2>
                    <p>Kelola program studi atau kompetensi keahlian yang ditawarkan sekolah</p>
                </div>
                @if($sekolah->jurusans->count() > 0)
                    <div class="items-list">
                        @foreach($sekolah->jurusans as $jurusan)
                        <div class="item-box">
                            <div class="item-info">
                                <h3>{{ $jurusan->jurusan }}</h3>
                                <p>{{ Str::limit($jurusan->keterangan, 50) }}</p>
                            </div>
                            <div class="item-actions">
                                <a href="{{ route('admin.jurusans.edit', [$sekolah, $jurusan]) }}" class="btn-icon-sm" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('admin.jurusans.destroy', [$sekolah, $jurusan]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon-sm" title="Hapus" onclick="return confirm('Hapus jurusan ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-book"></i>
                        <p>Belum ada jurusan ditambahkan</p>
                    </div>
                @endif
                <a href="{{ route('admin.jurusans.create', $sekolah) }}" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Jurusan</a>
            </div>
            @endif

            <!-- Prestasi Section -->
            <div class="detail-card" id="prestasi">
                <div class="detail-header">
                    <h2><i class="fa-solid fa-trophy"></i> Prestasi Sekolah</h2>
                    <p>Catat prestasi dan penghargaan yang diraih sekolah</p>
                </div>
                @if($sekolah->prestasis->count() > 0)
                    <div class="items-list">
                        @foreach($sekolah->prestasis as $prestasi)
                        <div class="item-box">
                            <div class="item-info">
                                <h3>{{ $prestasi->nama }}</h3>
                                <p>Tahun: {{ $prestasi->tahun }}</p>
                            </div>
                            <div class="item-actions">
                                <a href="{{ route('admin.prestasis.edit', [$sekolah, $prestasi]) }}" class="btn-icon-sm" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('admin.prestasis.destroy', [$sekolah, $prestasi]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon-sm" title="Hapus" onclick="return confirm('Hapus prestasi ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-trophy"></i>
                        <p>Belum ada prestasi ditambahkan</p>
                    </div>
                @endif
                <a href="{{ route('admin.prestasis.create', $sekolah) }}" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Prestasi</a>
            </div>

            <!-- Fasilitas Section -->
            <div class="detail-card" id="fasilitas">
                <div class="detail-header">
                    <h2><i class="fa-solid fa-building"></i> Fasilitas Sekolah</h2>
                    <p>Daftar fasilitas dan sarana yang tersedia di sekolah</p>
                </div>
                @if($sekolah->fasilitas->count() > 0)
                    <div class="items-list">
                        @foreach($sekolah->fasilitas as $fasilitas)
                        <div class="item-box">
                            <div class="item-info">
                                <h3>{{ $fasilitas->nama }}</h3>
                                <p>{{ $fasilitas->jenis }}</p>
                            </div>
                            <div class="item-actions">
                                <a href="{{ route('admin.fasilitas.edit', [$sekolah, $fasilitas]) }}" class="btn-icon-sm" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('admin.fasilitas.destroy', [$sekolah, $fasilitas]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon-sm" title="Hapus" onclick="return confirm('Hapus fasilitas ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-building"></i>
                        <p>Belum ada fasilitas ditambahkan</p>
                    </div>
                @endif
                <a href="{{ route('admin.fasilitas.create', $sekolah) }}" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Fasilitas</a>
            </div>

            <!-- Ekstrakurikuler Section -->
            <div class="detail-card" id="ekstrakurikuler">
                <div class="detail-header">
                    <h2><i class="fa-solid fa-star"></i> Ekstrakurikuler</h2>
                    <p>Program kegiatan ekstrakurikuler yang ditawarkan sekolah</p>
                </div>
                @if($sekolah->ekstrakurikulers->count() > 0)
                    <div class="items-list">
                        @foreach($sekolah->ekstrakurikulers as $ekskul)
                        <div class="item-box">
                            <div class="item-info">
                                <h3>{{ $ekskul->nama }}</h3>
                                <p>{{ $ekskul->jenis }}</p>
                            </div>
                            <div class="item-actions">
                                <a href="{{ route('admin.ekstrakurikulers.edit', [$sekolah, $ekskul]) }}" class="btn-icon-sm" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('admin.ekstrakurikulers.destroy', [$sekolah, $ekskul]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon-sm" title="Hapus" onclick="return confirm('Hapus ekstrakurikuler ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-star"></i>
                        <p>Belum ada ekstrakurikuler ditambahkan</p>
                    </div>
                @endif
                <a href="{{ route('admin.ekstrakurikulers.create', $sekolah) }}" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Ekstrakurikuler</a>
            </div>

            <!-- Galeri Section -->
            <div class="detail-card" id="galeri">
                <div class="detail-header">
                    <h2><i class="fa-solid fa-images"></i> Galeri Foto</h2>
                    <p>Koleksi foto kegiatan dan fasilitas sekolah</p>
                </div>
                @if($sekolah->galeris->count() > 0)
                    <div class="items-list">
                        @foreach($sekolah->galeris as $galeri)
                        <div class="item-box">
                            <div class="item-info">
                                <h3>{{ $galeri->judul }}</h3>
                                <p>{{ Str::limit($galeri->keterangan, 50) }}</p>
                            </div>
                            <div class="item-actions">
                                <a href="{{ route('admin.galeris.edit', [$sekolah, $galeri]) }}" class="btn-icon-sm" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('admin.galeris.destroy', [$sekolah, $galeri]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon-sm" title="Hapus" onclick="return confirm('Hapus foto galeri ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-images"></i>
                        <p>Belum ada foto galeri ditambahkan</p>
                    </div>
                @endif
                <a href="{{ route('admin.galeris.create', $sekolah) }}" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Foto</a>
            </div>



        </div>
    </main>
</div>

@endsection
