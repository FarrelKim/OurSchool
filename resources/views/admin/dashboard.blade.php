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
        --warning: #f59e0b;
        --sidebar-width: 280px;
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
        margin-bottom: 40px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h1 { font-size: 2rem; font-weight: 700; color: var(--text-dark); letter-spacing: -0.02em; }
    .page-header p { color: var(--text-muted); font-size: 1rem; margin-top: 5px; }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary), #1d4ed8); 
        color: white; border: none;
        padding: 12px 24px; border-radius: 8px; font-weight: 600; 
        transition: 0.3s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    .btn-primary:hover { 
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px; 
        margin-bottom: 40px;
    }
    
    .stat-card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 28px; 
        display: flex; 
        align-items: center; 
        gap: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), #1d4ed8);
    }

    .stat-card:nth-child(2)::before {
        background: linear-gradient(90deg, #f093fb, #f5576c);
    }

    .stat-card:nth-child(3)::before {
        background: linear-gradient(90deg, #667eea, #764ba2);
    }

    .stat-card:nth-child(4)::before {
        background: linear-gradient(90deg, #fa709a, #fee140);
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        border-color: var(--primary);
    }
    
    .stat-icon {
        width: 56px; 
        height: 56px; 
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-soft), rgba(37, 99, 235, 0.1));
        color: var(--primary);
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .stat-card:nth-child(2) .stat-icon {
        background: linear-gradient(135deg, rgba(240, 147, 251, 0.2), rgba(245, 87, 108, 0.1));
        color: #f5576c;
    }

    .stat-card:nth-child(3) .stat-icon {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.1));
        color: #667eea;
    }

    .stat-card:nth-child(4) .stat-icon {
        background: linear-gradient(135deg, rgba(250, 112, 154, 0.2), rgba(254, 225, 64, 0.1));
        color: #fa709a;
    }
    
    .stat-info h3 { 
        font-size: 1.75rem; 
        font-weight: 700; 
        color: var(--text-dark);
        line-height: 1;
    }

    .stat-info p { 
        color: var(--text-muted); 
        font-size: 0.85rem; 
        font-weight: 500;
        margin-top: 5px;
    }

    /* Quick Menu */
    .quick-menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }

    .quick-menu-card {
        background: var(--white);
        border: 2px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        text-decoration: none;
        color: inherit;
        transition: 0.3s;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .quick-menu-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), #1d4ed8);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s;
    }

    .quick-menu-card:nth-child(2)::before {
        background: linear-gradient(90deg, #f093fb, #f5576c);
    }

    .quick-menu-card:nth-child(3)::before {
        background: linear-gradient(90deg, #667eea, #764ba2);
    }

    .quick-menu-card:hover::before {
        transform: scaleX(1);
    }

    .quick-menu-card:hover {
        border-color: var(--primary);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
        transform: translateY(-4px);
    }

    .quick-menu-icon {
        font-size: 2.5rem;
        margin-bottom: 16px;
        display: block;
    }

    .quick-menu-card:nth-child(2) .quick-menu-icon {
        color: #f5576c;
    }

    .quick-menu-card:nth-child(3) .quick-menu-icon {
        color: #667eea;
    }

    .quick-menu-card h3 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--text-dark);
    }

    .quick-menu-card p {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin: 0;
    }
    
    /* Table Section */
    .table-section {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .table-header { 
        padding: 24px; 
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .table-header h2 { 
        font-size: 1.2rem; 
        font-weight: 700;
        color: var(--text-dark);
    }

    .table-header-right {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .table-filter {
        padding: 8px 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.9rem;
        color: var(--text-muted);
        cursor: pointer;
        transition: 0.2s;
    }

    .table-filter:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    
    table { 
        width: 100%; 
        border-collapse: collapse; 
    }
    
    th {
        background: #fcfcfd; 
        padding: 14px 24px; 
        text-align: left; 
        color: var(--text-muted); 
        font-weight: 600; 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
    }
    
    td { 
        padding: 16px 24px; 
        border-bottom: 1px solid var(--border-color); 
        font-size: 0.9rem; 
        color: var(--text-dark); 
    }
    
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { 
        background-color: #f8fafc;
    }

    .npsn-text { 
        font-family: 'Monaco', monospace; 
        font-weight: 600; 
        color: var(--primary);
        font-size: 0.85rem;
    }

    .school-name {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .action-btns { 
        display: flex; 
        gap: 8px; 
        justify-content: flex-end;
    }
    
    .btn-icon {
        width: 36px; 
        height: 36px; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        border-radius: 8px; 
        border: 1px solid var(--border-color); 
        background: white;
        color: var(--text-muted); 
        transition: 0.2s; 
        cursor: pointer; 
        text-decoration: none;
    }

    .btn-icon:hover {
        transform: translateY(-2px);
    }

    .btn-edit:hover { 
        border-color: var(--primary); 
        color: var(--primary); 
        background: var(--primary-soft); 
    }

    .btn-delete:hover { 
        border-color: var(--danger); 
        color: var(--danger); 
        background: var(--danger-soft); 
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 40px;
        color: var(--text-muted);
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .empty-state p {
        margin: 0;
        font-size: 0.95rem;
    }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
        .page-header h1 { font-size: 1.5rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .table-header { flex-direction: column; align-items: flex-start; }
    }

    /* STATUS BADGE */
    .status-badge { display: inline-block; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
    .status-negeri { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .status-swasta { background: #fce7f3; color: #831843; border: 1px solid #fbcfe8; }

    .address-text { color: var(--text-muted); }

    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
        .quick-menu-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <!-- Header -->
            <div class="page-header">
                <div>
                    <h1>Dashboard Admin</h1>
                    <p>Kelola data sekolah, guru, siswa, dan statistik pendidikan</p>
                </div>
                {{-- <a href="{{ route('admin.sekolahs.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Tambah Sekolah
                </a> --}}
            </div>

            <!-- Statistics Cards -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid"></i> Statistik Siswa & Guru
                </h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
                        <div class="stat-info">
                            <p>Total Siswa</p>
                            <h3>{{ $stats['siswa'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(37, 99, 235, 0.1)); color: #3b82f6;">
                            <i class="fa-solid fa-person"></i>
                        </div>
                        <div class="stat-info">
                            <p>Siswa Laki-laki</p>
                            <h3>{{ $stats['siswa_laki'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(244, 63, 94, 0.1)); color: #ec4899;">
                            <i class="fa-solid fa-person"></i>
                        </div>
                        <div class="stat-info">
                            <p>Siswa Perempuan</p>
                            <h3>{{ $stats['siswa_perempuan'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                        <div class="stat-info">
                            <p>Total Guru</p>
                            <h3>{{ $stats['guru'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(37, 99, 235, 0.1)); color: #3b82f6;">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div class="stat-info">
                            <p>Guru Laki-laki</p>
                            <h3>{{ $stats['guru_laki'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(244, 63, 94, 0.1)); color: #ec4899;">
                            <i class="fa-solid fa-person-dress"></i>
                        </div>
                        <div class="stat-info">
                            <p>Guru Perempuan</p>
                            <h3>{{ $stats['guru_perempuan'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- School Statistics -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid"></i> Statistik Sekolah Semarang
                </h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-school"></i></div>
                        <div class="stat-info">
                            <p>Total Sekolah</p>
                            <h3>{{ $stats['sekolah'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1)); color: #6366f1;">
                            <i class="fa-solid fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <p>Total Program/Jurusan</p>
                            <h3>{{ $stats['jurusan'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(16, 185, 129, 0.1)); color: #22c55e;">
                            <i class="fa-solid fa-hammer"></i>
                        </div>
                        <div class="stat-info">
                            <p>Total Fasilitas</p>
                            <h3>{{ $stats['fasilitas'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(234, 179, 8, 0.2), rgba(217, 119, 6, 0.1)); color: #eab308;">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <p>Total Ekstrakurikuler</p>
                            <h3>{{ $stats['ekstrakurikuler'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(168, 85, 247, 0.1)); color: #ec4899;">
                            <i class="fa-solid fa-image"></i>
                        </div>
                        <div class="stat-info">
                            <p>Total Galeri</p>
                            <h3>{{ $stats['galeri'] }}</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.1)); color: #f59e0b;">
                            <i class="fa-solid fa-trophy"></i>
                        </div>
                        <div class="stat-info">
                            <p>Total Prestasi</p>
                            <h3>{{ $stats['prestasi'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Menu -->
            <div>
                <h2 style="font-size: 1.1rem; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-lightning"></i> Akses Cepat
                </h2>
                <div class="quick-menu-grid">
                    <a href="{{ route('admin.siswas.index') }}" class="quick-menu-card">
                        <i class="fa-solid fa-user-graduate quick-menu-icon"></i>
                        <h3>Data Siswa</h3>
                        <p>Kelola data siswa</p>
                    </a>
                    <a href="{{ route('admin.gurus.index') }}" class="quick-menu-card">
                        <i class="fa-solid fa-chalkboard-user quick-menu-icon"></i>
                        <h3>Data Guru</h3>
                        <p>Kelola data guru</p>
                    </a>
                    <a href="{{ route('admin.sekolahs.index') }}" class="quick-menu-card">
                        <i class="fa-solid fa-school quick-menu-icon"></i>
                        <h3>Data Sekolah</h3>
                        <p>Kelola data sekolah</p>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="quick-menu-card">
                        <i class="fa-solid fa-file-download quick-menu-icon"></i>
                        <h3>Unduh Laporan</h3>
                        <p>Export PDF & Excel</p>
                    </a>
                </div>
            </div>

            <!-- Latest Schools Table -->
            <div class="table-section" style="margin-top: 40px;">
                <div class="table-header">
                    <h2>Daftar Sekolah Terbaru</h2>
                    <div class="table-header-right">
                        <a href="{{ route('admin.sekolahs.index') }}" style="color: var(--primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    @if($sekolahs->count() > 0)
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
                                        <div class="school-name">{{ $sekolah->nama }}</div>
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
                                            <a href="{{ route('admin.sekolahs.show', $sekolah) }}" class="btn-icon btn-view" title="Lihat">
                                                <i class="fa-solid fa-eye fa-sm"></i>
                                            </a>
                                            <a href="{{ route('admin.sekolahs.edit', $sekolah) }}" class="btn-icon btn-edit" title="Edit Data Dasar">
                                                <i class="fa-solid fa-pencil fa-sm"></i>
                                            </a>
                                            <a href="{{ route('admin.sekolahs.detail', $sekolah) }}" class="btn-icon" style="color: #8b5cf6; border-color: #d8b4fe; background: #faf5ff;" title="Edit Detail Sekolah">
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
                    @else
                        <div class="empty-state">
                            <i class="fa-solid fa-inbox empty-state-icon"></i>
                            <h3>Belum Ada Data Sekolah</h3>
                            <p>Mulai dengan menambahkan sekolah baru</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection