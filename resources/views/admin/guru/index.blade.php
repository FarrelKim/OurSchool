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
        --warning: #f59e0b;
        --warning-soft: #fffbeb;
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
        padding: 40px; 
    }
    
    .page-header {
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h1 { font-size: 1.75rem; font-weight: 700; color: var(--text-dark); letter-spacing: -0.02em; }
    
    .btn-primary {
        background: var(--primary); color: white; border: none;
        padding: 10px 20px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem; cursor: pointer;
    }
    .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }

    /* Filter Section */
    .filter-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 25px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        align-items: flex-end;
    }

    .form-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: #fcfcfd;
        font-size: 0.9rem;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-soft);
    }
    
    /* Table Section */
    .table-section {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    table { width: 100%; border-collapse: collapse; }
    
    th {
        background: #fcfcfd; padding: 14px 24px; text-align: left; 
        color: var(--text-muted); font-weight: 600; font-size: 0.75rem; 
        text-transform: uppercase; letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
    }
    
    td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; }
    
    tbody tr:hover { background-color: #f8fafc; }

    .nip-text {
        font-family: 'Monaco', monospace;
        color: var(--text-muted);
        font-size: 0.85rem;
    }
    
    /* Action Buttons */
    .action-group { display: flex; gap: 8px; justify-content: flex-end; }
    
    .btn-icon {
        width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
        border-radius: 6px; border: 1px solid var(--border-color); background: white;
        color: var(--text-muted); transition: 0.2s; text-decoration: none; cursor: pointer;
    }
    .btn-view:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }
    .btn-edit:hover { border-color: var(--warning); color: var(--warning); background: var(--warning-soft); }
    .btn-delete:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-soft); }

    .pagination-wrapper { padding: 20px; border-top: 1px solid var(--border-color); }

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
                    <h1>Data Guru</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Manajemen tenaga pendidik dan kependidikan.</p>
                </div>
                <a href="{{ route('admin.gurus.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Tambah Guru
                </a>
            </div>

            <div class="filter-card">
                <form method="GET" action="{{ route('admin.gurus.index') }}" class="filter-grid">
                    <div class="form-group">
                        <label>Cari Nama / NIP</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Masukkan nama atau NIP...">
                    </div>
                    <div class="form-group">
                        <label>Asal Sekolah</label>
                        <select name="sekolah_id" class="form-control">
                            <option value="">Semua Sekolah</option>
                            @foreach($sekolahs as $sekolah)
                                <option value="{{ $sekolah->id }}" {{ request('sekolah_id') == $sekolah->id ? 'selected' : '' }}>
                                    {{ $sekolah->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; height: 42px;">
                            <i class="fa-solid fa-magnifying-glass"></i> Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-section">
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NIP</th>
                                <th>Instansi</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gurus as $guru)
                            <tr>
                                <td style="color: var(--text-muted);">
                                    {{ ($gurus->currentPage() - 1) * $gurus->perPage() + $loop->iteration }}
                                </td>
                                <td><strong>{{ $guru->nama }}</strong></td>
                                <td><span class="nip-text">{{ $guru->nip ?? '-' }}</span></td>
                                <td>
                                    <span style="font-size: 0.85rem; color: var(--text-muted);">
                                        <i class="fa-solid fa-building-columns fa-xs"></i> 
                                        {{ $guru->sekolah->nama ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.gurus.show', $guru->id) }}" class="btn-icon btn-view" title="Lihat">
                                            <i class="fa-solid fa-eye fa-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.gurus.edit', $guru->id) }}" class="btn-icon btn-edit" title="Edit">
                                            <i class="fa-solid fa-pen-to-square fa-sm"></i>
                                        </a>
                                        <form action="{{ route('admin.gurus.destroy', $guru->id) }}" method="POST" onsubmit="return confirm('Hapus data guru ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" title="Hapus">
                                                <i class="fa-solid fa-trash fa-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                    Tidak ada data guru yang ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($gurus->hasPages())
                <div class="pagination-wrapper">
                    {{ $gurus->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection