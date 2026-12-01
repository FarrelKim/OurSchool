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
        --danger: #ef4444;
        --danger-soft: #fef2f2;
        --success: #10b981;
        --success-soft: #ecfdf5;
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
    
    .btn-back {
        background: var(--white); color: var(--text-muted); border: 1px solid var(--border-color);
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
    }
    .btn-back:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }

    .btn-edit {
        background: var(--primary); color: white; border: none;
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
    }
    .btn-edit:hover { background: #1d4ed8; transform: translateY(-1px); }

    .btn-delete {
        background: var(--danger); color: white; border: none;
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem; cursor: pointer;
    }
    .btn-delete:hover { background: #dc2626; transform: translateY(-1px); }

    .detail-grid {
        display: grid; 
        grid-template-columns: 2fr 1fr;
        gap: 30px; 
        margin-bottom: 30px;
    }
    
    .card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .card-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }

    .info-group { margin-bottom: 20px; }
    .info-label { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 5px; }
    .info-value { font-size: 0.95rem; color: var(--text-dark); font-weight: 500; }

    .badge {
        display: inline-block;
        background: var(--primary-soft);
        color: var(--primary);
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .table-section {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border-color); }
    .table-header h3 { font-size: 1.1rem; font-weight: 700; }

    table { width: 100%; border-collapse: collapse; }

    th {
        background: #fcfcfd; padding: 14px 24px; text-align: left; 
        color: var(--text-muted); font-weight: 600; font-size: 0.75rem; 
        text-transform: uppercase; letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
    }

    td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; color: var(--text-dark); }
    tbody tr:last-child td { border-bottom: none; }

    .empty-state { text-align: center; padding: 30px; color: var(--text-muted); }
    .empty-state i { font-size: 2rem; display: block; margin-bottom: 10px; opacity: 0.5; }

    .sidebar-card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .action-buttons { display: flex; gap: 10px; flex-wrap: wrap; }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
        .detail-grid { grid-template-columns: 1fr; }
        .action-buttons { flex-direction: column; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>{{ $sekolah->nama }}</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Detail informasi lengkap sekolah</p>
                </div>
                <div class="action-buttons" style="gap: 10px;">
                    <a href="{{ route('admin.sekolahs.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('admin.sekolahs.edit', $sekolah) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-edit">
                        <i class="fa-solid fa-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.sekolahs.destroy', $sekolah) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus sekolah ini?')">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>

            <div class="detail-grid">
                <div>
                    <!-- Informasi Dasar -->
                    <div class="card">
                        <div class="card-title">Informasi Dasar</div>
                        
                        <div class="info-group">
                            <div class="info-label">Nomor Pokok Sekolah Nasional (NPSN)</div>
                            <div class="info-value">{{ $sekolah->npsn }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Nama Sekolah</div>
                            <div class="info-value">{{ $sekolah->nama }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Jenjang</div>
                            <div class="info-value">
                                @if($sekolah->jenjang)
                                    <span class="badge">{{ strtoupper($sekolah->jenjang) }}</span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Kepala Sekolah</div>
                            <div class="info-value">{{ $sekolah->kepala_sekolah }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                @if($sekolah->status)
                                    <span class="badge" style="background: {{ $sekolah->status === 'negeri' ? '#dbeafe' : '#fce7f3' }}; color: {{ $sekolah->status === 'negeri' ? '#0369a1' : '#be185d' }};">
                                        {{ ucfirst($sekolah->status) }}
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Akreditasi</div>
                            <div class="info-value">
                                @if($sekolah->akreditasi)
                                    <span class="badge">{{ $sekolah->akreditasi }}</span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Foto Sekolah -->
                    <div class="card">
                        <div class="card-title">Foto Sekolah</div>
                        
                        @if($sekolah->image)
                            <img src="{{ asset('storage/' . $sekolah->image) }}?v={{ time() }}" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                        @else
                            <div class="empty-state">
                                <i class="fa-solid fa-image"></i>
                                <p>Tidak ada foto</p>
                            </div>
                        @endif
                    </div>

                    <!-- Alamat & Lokasi -->
                    <div class="card">
                        <div class="card-title">Alamat & Lokasi</div>
                        
                        <div class="info-group">
                            <div class="info-label">Alamat Lengkap</div>
                            <div class="info-value">{{ $sekolah->alamat }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Desa</div>
                            <div class="info-value">{{ $sekolah->desa->desa ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Kecamatan</div>
                            <div class="info-value">{{ $sekolah->desa->kecamatan->kecamatan ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Kabupaten</div>
                            <div class="info-value">{{ $sekolah->desa->kecamatan->kabupaten->kabupaten ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Provinsi</div>
                            <div class="info-value">{{ $sekolah->desa->kecamatan->kabupaten->provinsi->provinsi ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">RW / RT</div>
                            <div class="info-value">
                                @if($sekolah->rw || $sekolah->rt)
                                    RW {{ $sekolah->rw ?? '-' }} / RT {{ $sekolah->rt ?? '-' }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Koordinat</div>
                            <div class="info-value">
                                @if($sekolah->lat && $sekolah->long)
                                    {{ $sekolah->lat }}, {{ $sekolah->long }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Kontak -->
                    <div class="card">
                        <div class="card-title">Informasi Kontak</div>
                        
                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value">
                                @if($sekolah->email)
                                    <a href="mailto:{{ $sekolah->email }}" style="color: var(--primary); text-decoration: none;">{{ $sekolah->email }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Nomor Telepon</div>
                            <div class="info-value">
                                @if($sekolah->no_telp)
                                    <a href="tel:{{ $sekolah->no_telp }}" style="color: var(--primary); text-decoration: none;">{{ $sekolah->no_telp }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Fax</div>
                            <div class="info-value">{{ $sekolah->no_fax ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Website</div>
                            <div class="info-value">
                                @if($sekolah->website)
                                    <a href="{{ $sekolah->website }}" target="_blank" style="color: var(--primary); text-decoration: none;">{{ $sekolah->website }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Link PPDB</div>
                            <div class="info-value">
                                @if($sekolah->link_ppdb)
                                    <a href="{{ $sekolah->link_ppdb }}" target="_blank" style="color: var(--primary); text-decoration: none;">{{ $sekolah->link_ppdb }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <div class="sidebar-card">
                        <div style="font-weight: 700; margin-bottom: 15px; font-size: 0.95rem;">Statistik</div>
                        
                        <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Jurusan</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">{{ $sekolah->jurusans ? $sekolah->jurusans->count() : 0 }}</div>
                        </div>

                        <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Guru</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">{{ $sekolah->gurus ? $sekolah->gurus->count() : 0 }}</div>
                        </div>

                        <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Siswa</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">{{ $sekolah->siswas ? $sekolah->siswas->count() : 0 }}</div>
                        </div>

                        <div>
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Fasilitas</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">{{ $sekolah->fasilitas ? $sekolah->fasilitas->count() : 0 }}</div>
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <div style="font-weight: 700; margin-bottom: 15px; font-size: 0.95rem;">Tanggal</div>
                        <div style="margin-bottom: 10px;">
                            <div style="color: var(--text-muted); font-size: 0.85rem;">Dibuat</div>
                            <div style="font-size: 0.9rem;">{{ $sekolah->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.85rem;">Diperbarui</div>
                            <div style="font-size: 0.9rem;">{{ $sekolah->updated_at->format('d M Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jurusan -->
            @if($sekolah->jurusans && $sekolah->jurusans->count() > 0)
            <div class="table-section">
                <div class="table-header">
                    <h3>Jurusan</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Jurusan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sekolah->jurusans as $jurusan)
                        <tr>
                            <td>{{ $jurusan->nama_jurusan ?? $jurusan->jurusan ?? '-' }}</td>
                            <td style="text-align: right;">
                                <span style="color: var(--text-muted); font-size: 0.85rem;">{{ $jurusan->siswas ? $jurusan->siswas->count() : 0 }} siswa</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Guru -->
            @if($sekolah->gurus && $sekolah->gurus->count() > 0)
            <div class="table-section">
                <div class="table-header">
                    <h3>Guru</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sekolah->gurus->take(10) as $guru)
                        <tr>
                            <td>{{ $guru->nama ?? '-' }}</td>
                            <td>
                                <span class="badge" style="background: var(--success-soft); color: var(--success);">
                                    Aktif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($sekolah->gurus && $sekolah->gurus->count() > 10)
                <div style="padding: 15px 24px; color: var(--text-muted); text-align: center; font-size: 0.9rem;">
                    Menampilkan 10 dari {{ $sekolah->gurus->count() }} guru
                </div>
                @endif
            </div>
            @endif

            <!-- Prestasi -->
            @if($sekolah->prestasis && $sekolah->prestasis->count() > 0)
            <div class="table-section">
                <div class="table-header">
                    <h3>Prestasi</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Prestasi</th>
                            <th>Tahun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sekolah->prestasis->take(10) as $prestasi)
                        <tr>
                            <td>{{ $prestasi->nama ?? '-' }}</td>
                            <td>{{ $prestasi->tahun ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Fasilitas -->
            @if($sekolah->fasilitas && $sekolah->fasilitas->count() > 0)
            <div class="table-section">
                <div class="table-header">
                    <h3>Fasilitas</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Fasilitas</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sekolah->fasilitas->take(10) as $fasilitas)
                        <tr>
                            <td>{{ $fasilitas->nama ?? '-' }}</td>
                            <td>{{ $fasilitas->jumlah ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Galeri -->
            @if($sekolah->galeris && $sekolah->galeris->count() > 0)
            <div class="table-section">
                <div class="table-header">
                    <h3>Galeri</h3>
                </div>
                <div style="padding: 20px 24px;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
                        @foreach($sekolah->galeris as $galeri)
                        <div style="border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; transition: 0.3s;">
                            @if($galeri->image)
                                <img src="{{ asset('storage/' . $galeri->image) }}" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                            @else
                                <div style="width: 100%; height: 180px; background: var(--primary-soft); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-image" style="font-size: 2rem; color: var(--primary); opacity: 0.5;"></i>
                                </div>
                            @endif
                            <div style="padding: 12px;">
                                <div style="font-weight: 600; font-size: 0.9rem; margin-bottom: 5px; color: var(--text-dark);">{{ $galeri->judul ?? '-' }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.4;">{{ Str::limit($galeri->deskripsi ?? '', 80) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="table-section">
                <div class="table-header">
                    <h3>Galeri</h3>
                </div>
                <div class="empty-state">
                    <i class="fa-solid fa-images"></i>
                    <p>Tidak ada galeri</p>
                </div>
            </div>
            @endif
        </div>
    </main>
</div>
@endsection
