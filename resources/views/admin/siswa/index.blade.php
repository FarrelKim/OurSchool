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
        --accent-cyan: #06b6d4;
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

    /* Main Content Area */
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
    
    /* Header Section */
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
        font-size: 0.9rem;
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
        transition: 0.2s;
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

    .nisn-badge {
        background: var(--primary-soft);
        color: var(--primary);
        padding: 4px 8px;
        border-radius: 6px;
        font-family: 'Monaco', monospace;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .btn-icon {
        width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
        border-radius: 6px; border: 1px solid var(--border-color); background: white;
        color: var(--text-muted); transition: 0.2s; text-decoration: none;
    }
    .btn-icon:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }

    /* Pagination Styling */
    .pagination-wrapper {
        padding: 20px;
        border-top: 1px solid var(--border-color);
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
                    <h1>Data Siswa</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola data peserta didik dari seluruh sekolah.</p>
                </div>
                <a href="{{ route('admin.siswas.create') }}" class="btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Tambah Siswa
                </a>
            </div>

            <div class="filter-card">
                <form method="GET" action="{{ route('admin.siswas.index') }}" class="filter-grid">
                    <div class="form-group">
                        <label>Cari Nama / NISN</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Contoh: Budi atau 008123...">
                    </div>
                    <div class="form-group">
                        <label>Filter Sekolah</label>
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
                            <i class="fa-solid fa-magnifying-glass"></i> Cari Data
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
                                <th>NISN</th>
                                <th>Sekolah Asal</th>
                                <th style="text-align: right;">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $siswa)
                            <tr>
                                <td style="color: var(--text-muted);">
                                    {{ ($siswas->currentPage() - 1) * $siswas->perPage() + $loop->iteration }}
                                </td>
                                <td><strong>{{ $siswa->nama }}</strong></td>
                                <td><span class="nisn-badge">{{ $siswa->nisn ?? '-' }}</span></td>
                                <td>
                                    <span style="font-size: 0.85rem; color: var(--text-muted);">
                                        <i class="fa-solid fa-school-flag fa-xs"></i> 
                                        {{ $siswa->jurusan->sekolah->nama ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: flex-end;">
                                        <a href="{{ route('admin.siswas.show', $siswa->id) }}" class="btn-icon" title="Lihat Detail">
                                            <i class="fa-solid fa-arrow-right-to-bracket fa-sm"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                    <i class="fa-solid fa-user-slash fa-2x" style="display:block; margin-bottom:10px; opacity: 0.3;"></i>
                                    Data siswa tidak ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($siswas->hasPages())
                <div class="pagination-wrapper">
                    {{ $siswas->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection