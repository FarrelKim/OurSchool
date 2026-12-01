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
    }
    
    .layout-wrapper { display: flex; width: 100%; }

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
    
    .btn-primary {
        background: var(--primary); color: white; border: none;
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
    }
    .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
    
    .table-section {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border-color); }
    .table-header h2 { font-size: 1.1rem; font-weight: 700; }
    
    table { width: 100%; border-collapse: collapse; }
    
    th {
        background: #fcfcfd; padding: 14px 24px; text-align: left; 
        color: var(--text-muted); font-weight: 600; font-size: 0.75rem; 
        text-transform: uppercase; letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
    }
    
    td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; color: var(--text-dark); }
    
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background-color: #f8fafc; }

    .name-text { font-weight: 600; color: var(--text-dark); }
    .info-text { color: var(--text-muted); }
    
    .action-btns { display: flex; gap: 8px; }
    
    .btn-icon {
        width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
        border-radius: 6px; border: 1px solid var(--border-color); background: white;
        color: var(--text-muted); transition: 0.2s; cursor: pointer; text-decoration: none;
    }
    .btn-edit:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }
    .btn-view:hover { border-color: #10b981; color: #10b981; background: #ecfdf5; }
    .btn-delete:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-soft); }
    
    .empty-state { text-align: center; padding: 40px; color: var(--text-muted); }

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
                    <h1>Data Siswa</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Manajemen data siswa sekolah.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.siswas.create') }}" class="btn-primary">
                        <i class="fa-solid fa-plus"></i> Tambah Siswa
                    </a>
                </div>
            </div>
            
            <div class="table-section">
                <div class="table-header">
                    <h2>Daftar Siswa</h2>
                    <!-- Filter Sekolah -->
                    <div style="margin-top: 20px; display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                        <form action="{{ route('admin.siswas.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; width: 100%;">
                            <div style="flex: 1; min-width: 250px;">
                                <select name="sekolah_id" onchange="this.form.submit()" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.9rem; cursor: pointer;">
                                    <option value="">Semua Sekolah</option>
                                    @foreach($sekolahs as $sekolah)
                                        <option value="{{ $sekolah->id }}" {{ request('sekolah_id') == $sekolah->id ? 'selected' : '' }}>
                                            {{ $sekolah->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="flex: 1; min-width: 250px;">
                                <input type="text" name="search" placeholder="Cari nama atau NISN..." value="{{ request('search') }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.9rem;">
                            </div>
                            <button type="submit" style="padding: 10px 20px; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Cari</button>
                        </form>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Jurusan / Sekolah</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $siswa)
                            <tr>
                                <td>
                                    <div class="name-text">{{ $siswa->nama }}</div>
                                </td>
                                <td>
                                    <div class="info-text">{{ $siswa->nisn ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="info-text">
                                        {{ $siswa->jurusan->jurusan ?? '-' }} / {{ $siswa->sekolah->nama ?? $siswa->jurusan?->sekolah?->nama ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns" style="justify-content: flex-end;">
                                        <a href="{{ route('admin.siswas.show', $siswa) }}" class="btn-icon btn-view" title="Lihat">
                                            <i class="fa-solid fa-eye fa-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.siswas.edit', $siswa) }}" class="btn-icon btn-edit" title="Edit">
                                            <i class="fa-solid fa-pencil fa-sm"></i>
                                        </a>
                                        <form action="{{ route('admin.siswas.destroy', $siswa) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus siswa ini?')" title="Hapus">
                                                <i class="fa-solid fa-trash-can fa-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="empty-state">
                                    <i class="fa-solid fa-folder-open fa-2x" style="display:block; margin-bottom:10px; opacity:0.5;"></i>
                                    Tidak ada data siswa ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
