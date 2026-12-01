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
        margin: 0;
        padding: 40px; 
    }
    
    /* Header Section */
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
    
    /* Filter Area */
    .filter-area {
        padding: 20px 0 30px 0;
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-label {
        color: var(--text-muted);
        font-size: 0.95rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-select {
        background: white;
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 0.9rem;
        outline: none;
        transition: 0.3s;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
    }

    .filter-select option {
        background: white;
        color: var(--text-dark);
    }

    .filter-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .filter-btn {
        background: rgba(37, 99, 235, 0.1);
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .btn-reset {
        background: transparent;
        border: 1px solid rgba(37, 99, 235, 0.3);
        color: var(--primary);
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 700;
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-reset:hover {
        background: rgba(37, 99, 235, 0.1);
    }
    
    /* Table Section */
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

    .school-name { font-weight: 600; color: var(--text-dark); }
    .address-text { color: var(--text-muted); }
    
    /* Action Buttons */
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

    /* STATUS BADGE */
    .status-badge { display: inline-block; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
    .status-negeri { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .status-swasta { background: #fce7f3; color: #831843; border: 1px solid #fbcfe8; }

    /* Responsive */
    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
    }

    @media (max-width: 768px) {
        .filter-area { gap: 10px; }
        .filter-select { min-width: auto; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>Data Sekolah</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Manajemen informasi instansi pendidikan.</p>
                </div>
                <a href="{{ route('admin.sekolahs.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Tambah Sekolah
                </a>
            </div>
            
            <div class="table-section">
                <div class="table-header">
                    <h2>Daftar Instansi</h2>
                    <!-- Filter Jenjang -->
                    <div style="margin-top: 20px; display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                        <form action="{{ route('admin.sekolahs.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; width: 100%;">
                            <div style="flex: 1; min-width: 250px;">
                                <select name="jenjang" onchange="this.form.submit()" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.9rem; cursor: pointer;">
                                    <option value="">Semua Jenjang</option>
                                    @foreach($jenjangList as $jenjang)
                                        <option value="{{ $jenjang }}" {{ request('jenjang') == $jenjang ? 'selected' : '' }}>
                                            {{ ucfirst($jenjang) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <a href="{{ route('admin.sekolahs.index') }}" style="padding: 10px 20px; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-arrow-rotate-right"></i> Reset
                            </a>
                        </form>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Sekolah</th>
                                <th>Status</th>
                                <th>Alamat / Desa</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sekolahs as $sekolah)
                            <tr>
                                <td>
                                    <div class="school-name">
                                        @if($sekolah->is_favorite)
                                            <i class="fa-solid fa-star" style="color: #fbbf24; margin-right: 5px;"></i>
                                        @endif
                                        {{ $sekolah->nama }}
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $sekolah->status }}">{{ ucfirst($sekolah->status) }}</span>
                                </td>
                                <td>
                                    <div class="address-text">
                                        <i class="fa-solid fa-location-dot fa-xs"></i> 
                                        {{ $sekolah->desa->desa ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns" style="justify-content: flex-end;">
                                        <form action="{{ route('admin.sekolahs.toggle-favorite', $sekolah) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-icon" style="color: {{ $sekolah->is_favorite ? '#fbbf24' : '#9ca3af' }}; border-color: {{ $sekolah->is_favorite ? '#fbbf24' : '#e5e7eb' }}; background: {{ $sekolah->is_favorite ? '#fffbeb' : '#f9fafb' }};" title="{{ $sekolah->is_favorite ? 'Hapus dari favorit' : 'Jadikan favorit' }}">
                                                <i class="fa-solid fa-star fa-sm"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.sekolahs.show', $sekolah) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-icon btn-view" title="Lihat">
                                            <i class="fa-solid fa-eye fa-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.sekolahs.edit', $sekolah) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-icon btn-edit" title="Edit Data Dasar">
                                            <i class="fa-solid fa-pencil fa-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.sekolahs.detail', $sekolah) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-icon" style="color: #8b5cf6; border-color: #d8b4fe; background: #faf5ff;" title="Edit Detail Sekolah">
                                            <i class="fa-solid fa-file-pen fa-sm"></i>
                                        </a>
                                        <form action="{{ route('admin.sekolahs.destroy', $sekolah) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus sekolah ini?')" title="Hapus">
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
                                    Tidak ada data sekolah ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div style="padding: 20px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: center;">
                    {{ $sekolahs->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection