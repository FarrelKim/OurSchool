@extends('layouts.app')

@section('content')
<style>
    :root {
        --navy-blue: #0A2D81; 
        --dark-navy: #0f172a; 
        --bright-blue: #3b82f6; 
        --text-gray: #94a3b8;
        --accent-cyan: #22d3ee;
    }
    
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: linear-gradient(135deg, var(--dark-navy) 0%, #0a0f1f 100%); color: white; display: flex; }
    
    /* Sidebar */
    .sidebar {
        width: 280px; height: 100vh; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(15px);
        border-right: 1px solid rgba(255, 255, 255, 0.08); position: fixed; left: 0; top: 0;
        padding: 30px 0; overflow-y: auto; z-index: 999;
    }
    
    .sidebar-brand {
        padding: 0 25px 40px 25px; font-size: 1.4rem; font-weight: 800;
        color: white; display: flex; align-items: center; gap: 8px; text-decoration: none;
    }
    
    .sidebar-brand span { color: var(--accent-cyan); }
    .sidebar-menu { list-style: none; }
    .sidebar-item { margin-bottom: 8px; }
    .sidebar-link {
        display: flex; align-items: center; gap: 12px; padding: 12px 25px;
        color: var(--text-gray); text-decoration: none; transition: 0.3s;
        font-weight: 600; font-size: 0.9rem;
    }
    
    .sidebar-link:hover { background: rgba(34, 211, 238, 0.1); color: white; }
    .sidebar-link.active { background: rgba(34, 211, 238, 0.2); color: var(--accent-cyan); border-left: 3px solid var(--accent-cyan); padding-left: 22px; }
    .sidebar-divider { height: 1px; background: rgba(255, 255, 255, 0.08); margin: 20px 0; }
    .sidebar-user { padding: 20px 25px; border-top: 1px solid rgba(255, 255, 255, 0.08); }
    .sidebar-user-name { display: block; font-weight: 600; margin-bottom: 10px; }
    .sidebar-logout { width: 100%; text-align: left; background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444;
        padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 0.8rem; cursor: pointer; transition: 0.3s; }
    .sidebar-logout:hover { background: #ef4444; color: white; }
    
    main { margin-left: 280px; width: calc(100% - 280px); padding: 0 !important; min-height: 100vh; }
    .main-container { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }
    .back-link { display: inline-block; margin-bottom: 25px; color: var(--accent-cyan); text-decoration: none; font-weight: 600; transition: 0.3s; }
    .back-link:hover { color: white; }
    .page-header h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 10px; }
    .card { background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; padding: 30px; margin-bottom: 25px; }
    .card h2 { font-size: 1.5rem; font-weight: 700; color: var(--accent-cyan); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
    .info-item label { display: block; color: var(--accent-cyan); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 8px; }
    .info-item p { color: #e2e8f0; font-size: 1rem; line-height: 1.6; }
</style>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">OUR<span>SCHOOL</span></a>
    
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                <i class="fa-solid fa-gauge" style="width: 20px;"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.sekolahs.index') }}" class="sidebar-link">
                <i class="fa-solid fa-school" style="width: 20px;"></i> Data Sekolah
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.siswas.index') }}" class="sidebar-link active">
                <i class="fa-solid fa-users" style="width: 20px;"></i> Data Siswa
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.gurus.index') }}" class="sidebar-link">
                <i class="fa-solid fa-chalkboard-user" style="width: 20px;"></i> Data Guru
            </a>
        </li>
    </ul>
    
    <div class="sidebar-divider"></div>
    
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="/" class="sidebar-link">
                <i class="fa-solid fa-eye" style="width: 20px;"></i> Lihat Web
            </a>
        </li>
    </ul>
    
    <div class="sidebar-user">
        <span class="sidebar-user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout">Logout</button>
        </form>
    </div>
</aside>

<main>
<div class="main-container">
    <a href="{{ route('admin.siswas.index') }}" class="back-link">← Kembali ke Data Siswa</a>
    
    <div class="page-header">
        <h1>{{ $siswa->nama }}</h1>
        <p style="color: var(--text-gray);">Detail Informasi Siswa</p>
    </div>

    <div class="card">
        <h2>Informasi Pribadi</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>Nama Lengkap</label>
                <p>{{ $siswa->nama }}</p>
            </div>
            <div class="info-item">
                <label>NISN</label>
                <p>{{ $siswa->nisn ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>NIS</label>
                <p>{{ $siswa->nis ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Jenis Kelamin</label>
                <p>{{ ucfirst($siswa->jenis_kelamin ?? '-') }}</p>
            </div>
            <div class="info-item">
                <label>Tempat Lahir</label>
                <p>{{ $siswa->tempat_lahir ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Tanggal Lahir</label>
                <p>{{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d M Y') : '-' }}</p>
            </div>
            <div class="info-item">
                <label>Pendidikan</label>
                <p>{{ $siswa->pendidikan ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Email</label>
                <p>{{ $siswa->email ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>No. Telepon</label>
                <p>{{ $siswa->no_telp ?? '-' }}</p>
            </div>
            <div class="info-item" style="grid-column: span 2;">
                <label>Alamat</label>
                <p>{{ $siswa->alamat ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Sekolah</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>Sekolah</label>
                <p>{{ $siswa->jurusan->sekolah->nama ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Jurusan</label>
                <p>{{ $siswa->jurusan->nama ?? '-' }}</p>
            </div>
            <div class="info-item" style="grid-column: span 2;">
                <label>Alamat Sekolah</label>
                <p>{{ $siswa->jurusan->sekolah->alamat ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>No. Telepon Sekolah</label>
                <p>{{ $siswa->jurusan->sekolah->no_telp ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Website</label>
                <p><a href="{{ $siswa->jurusan->sekolah->website ?? '#' }}" target="_blank" style="color: var(--accent-cyan); text-decoration: none;">{{ $siswa->jurusan->sekolah->website ?? '-' }}</a></p>
            </div>
        </div>
    </div>
</div>
</main>
@endsection
