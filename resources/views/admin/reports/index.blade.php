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
        --success: #10b981;
        --danger: #ef4444;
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

    /* Header Section */
    .page-header {
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h1 { 
        font-size: 1.75rem; 
        font-weight: 700; 
        color: var(--text-dark); 
        letter-spacing: -0.02em; 
    }

    .btn-back {
        background: white;
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn-back:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-soft);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .stat-card:hover {
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.2), rgba(59, 130, 246, 0.1));
        color: var(--primary);
        flex-shrink: 0;
    }

    .stat-info h3 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .stat-info p {
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Reports Grid */
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }

    .report-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: 0.3s;
        display: flex;
        flex-direction: column;
    }

    .report-card:hover {
        border-color: var(--primary);
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);
        transform: translateY(-4px);
    }

    .report-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 16px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15), rgba(59, 130, 246, 0.08));
        color: var(--primary);
    }

    .report-card h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 12px;
    }

    .report-card p {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    /* Button Group */
    .button-group {
        display: flex;
        gap: 12px;
    }

    .btn-export {
        flex: 1;
        padding: 12px 16px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s;
        cursor: pointer;
        text-align: center;
    }

    .btn-export-excel {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
    }

    .btn-export-excel:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-export-pdf {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
    }

    .btn-export-pdf:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Info Section */
    .info-section {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 1px solid #93c5fd;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 40px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .info-section i {
        color: var(--primary);
        font-size: 1.2rem;
        margin-top: 2px;
    }

    .info-section p {
        color: #1e40af;
        font-size: 0.9rem;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
        .page-header { flex-direction: column; align-items: flex-start; }
    }

    @media (max-width: 640px) {
        .main-container { padding: 16px; }
        .page-header h1 { font-size: 1.5rem; }
        .reports-grid { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: 1fr; }
        .button-group { flex-direction: column; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <!-- Header -->
            <div class="page-header">
                <div>
                    <h1>Unduh Laporan Data</h1>
                </div>
                <a href="javascript:history.back()" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <i class="fa-solid fa-circle-info"></i>
                <p>Unduh laporan lengkap data sekolah, siswa, dan guru dalam format Excel atau PDF untuk keperluan administrasi dan pelaporan.</p>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $stats['sekolah'] }}</h3>
                        <p>Total Sekolah</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.1)); color: #10b981;">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $stats['siswa'] }}</h3>
                        <p>Total Siswa</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(147, 51, 234, 0.1)); color: #a855f7;">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $stats['guru'] }}</h3>
                        <p>Total Guru</p>
                    </div>
                </div>
            </div>

            <!-- Report Cards -->
            <div class="reports-grid">
                <!-- Data Sekolah -->
                <div class="report-card">
                    <div class="report-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h3>Data Sekolah</h3>
                    <p>Unduh laporan lengkap data sekolah termasuk informasi lokasi, kontak, dan status sekolah.</p>
                    <div class="button-group">
                        <a href="{{ route('admin.reports.sekolah-excel') }}" class="btn-export btn-export-excel">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('admin.reports.sekolah-pdf') }}" class="btn-export btn-export-pdf">
                            <i class="fa-solid fa-file-pdf"></i> PDF
                        </a>
                    </div>
                </div>

                <!-- Data Siswa -->
                <div class="report-card">
                    <div class="report-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(5, 150, 105, 0.08)); color: #10b981;">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <h3>Data Siswa</h3>
                    <p>Unduh laporan lengkap data siswa termasuk NISN, identitas pribadi, dan informasi sekolah asal.</p>
                    <div class="button-group">
                        <a href="{{ route('admin.reports.siswa-excel') }}" class="btn-export btn-export-excel">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('admin.reports.siswa-pdf') }}" class="btn-export btn-export-pdf">
                            <i class="fa-solid fa-file-pdf"></i> PDF
                        </a>
                    </div>
                </div>

                <!-- Data Guru -->
                <div class="report-card">
                    <div class="report-icon" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(147, 51, 234, 0.08)); color: #a855f7;">
                        <i class="fa-solid fa-person-chalkboard"></i>
                    </div>
                    <h3>Data Guru</h3>
                    <p>Unduh laporan lengkap data guru termasuk NIP, NUPTK, bidang studi, dan informasi sekolah tempat mengajar.</p>
                    <div class="button-group">
                        <a href="{{ route('admin.reports.guru-excel') }}" class="btn-export btn-export-excel">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('admin.reports.guru-pdf') }}" class="btn-export btn-export-pdf">
                            <i class="fa-solid fa-file-pdf"></i> PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
