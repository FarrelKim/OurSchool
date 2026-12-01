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
                    <h1>{{ $siswa->nama }}</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Detail data siswa</p>
                </div>
                <div class="action-buttons" style="gap: 10px;">
                    <a href="{{ route('admin.siswas.index') }}" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('admin.siswas.edit', $siswa) }}" class="btn-edit">
                        <i class="fa-solid fa-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.siswas.destroy', $siswa) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus siswa ini?')">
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
                            <div class="info-label">Nama Siswa</div>
                            <div class="info-value">{{ $siswa->nama }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">NISN</div>
                            <div class="info-value">{{ $siswa->nisn ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">NIS</div>
                            <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Jenis Kelamin</div>
                            <div class="info-value">
                                @if($siswa->jenis_kelamin)
                                    <span class="badge">
                                        {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Tempat Lahir</div>
                            <div class="info-value">{{ $siswa->tempat_lahir ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Tanggal Lahir</div>
                            <div class="info-value">
                                {{ $siswa->tanggal_lahir ? date('d M Y', strtotime($siswa->tanggal_lahir)) : '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Pendidikan -->
                    <div class="card">
                        <div class="card-title">Pendidikan</div>
                        
                        <div class="info-group">
                            <div class="info-label">Jurusan</div>
                            <div class="info-value">{{ $siswa->jurusan->jurusan ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Sekolah</div>
                            <div class="info-value">{{ $siswa->sekolah->nama ?? $siswa->jurusan?->sekolah?->nama ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Pendidikan Terakhir</div>
                            <div class="info-value">{{ $siswa->pendidikan ?? '-' }}</div>
                        </div>
                    </div>

                    <!-- Kontak -->
                    <div class="card">
                        <div class="card-title">Informasi Kontak</div>
                        
                        <div class="info-group">
                            <div class="info-label">Alamat</div>
                            <div class="info-value">{{ $siswa->alamat ?? '-' }}</div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Nomor Telepon</div>
                            <div class="info-value">
                                @if($siswa->no_telp)
                                    <a href="tel:{{ $siswa->no_telp }}" style="color: var(--primary); text-decoration: none;">{{ $siswa->no_telp }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value">
                                @if($siswa->email)
                                    <a href="mailto:{{ $siswa->email }}" style="color: var(--primary); text-decoration: none;">{{ $siswa->email }}</a>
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
                        <div style="font-weight: 700; margin-bottom: 15px; font-size: 0.95rem;">Informasi Umum</div>
                        
                        <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Status</div>
                            <div style="font-size: 1rem; font-weight: 600; color: var(--primary);">Aktif</div>
                        </div>

                        <div>
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 5px;">Terdaftar Pada</div>
                            <div style="font-size: 0.9rem;">{{ $siswa->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
