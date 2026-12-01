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
    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; color: var(--accent-cyan); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 10px; }
    input, select, textarea { background: rgba(15, 23, 42, 0.8); color: white; border: 1px solid rgba(255, 255, 255, 0.1); padding: 12px 15px; border-radius: 10px; width: 100%; outline: none; transition: 0.3s; font-family: inherit; }
    input:focus, select:focus, textarea:focus { border-color: var(--accent-cyan); background: rgba(15, 23, 42, 0.95); }
    textarea { resize: vertical; min-height: 100px; }
    .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .form-actions { display: flex; gap: 15px; margin-top: 30px; }
    .btn { padding: 12px 25px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; }
    .btn-primary { background: var(--bright-blue); color: white; }
    .btn-primary:hover { background: var(--navy-blue); transform: translateY(-2px); }
    .btn-secondary { background: rgba(255, 255, 255, 0.1); color: var(--text-gray); border: 1px solid rgba(255, 255, 255, 0.2); }
    .btn-secondary:hover { background: rgba(255, 255, 255, 0.15); color: white; }
    .error-message { color: #ef4444; font-size: 0.85rem; margin-top: 5px; }
    .form-group.error input, .form-group.error select, .form-group.error textarea { border-color: #ef4444; }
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
        <h1>Tambah Data Siswa</h1>
        <p style="color: var(--text-gray);">Tambahkan informasi siswa baru ke sistem</p>
    </div>

    <div class="card">
        <form action="{{ route('admin.siswas.store') }}" method="POST">
            @csrf
            
            <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--accent-cyan); margin-bottom: 20px;">Informasi Pribadi</h2>
            
            <div class="form-row">
                <div class="form-group @error('nisn') error @enderror">
                    <label for="nisn">NISN</label>
                    <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}">
                    @error('nisn')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group @error('nis') error @enderror">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis') }}">
                    @error('nis')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group @error('nama') error @enderror">
                    <label for="nama">Nama Lengkap <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group @error('jenis_kelamin') error @enderror">
                    <label for="jenis_kelamin">Jenis Kelamin <span style="color: #ef4444;">*</span></label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group @error('tempat_lahir') error @enderror">
                    <label for="tempat_lahir">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}">
                    @error('tempat_lahir')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group @error('tanggal_lahir') error @enderror">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                    @error('tanggal_lahir')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group @error('pendidikan') error @enderror">
                    <label for="pendidikan">Tingkat Pendidikan</label>
                    <input type="text" id="pendidikan" name="pendidikan" value="{{ old('pendidikan') }}" placeholder="Contoh: SMP, SMA">
                    @error('pendidikan')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group @error('jurusan_id') error @enderror">
                    <label for="jurusan_id">Jurusan <span style="color: #ef4444;">*</span></label>
                    <select id="jurusan_id" name="jurusan_id" required>
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->jurusan }} - {{ $jurusan->sekolah->nama }}</option>
                        @endforeach
                    </select>
                    @error('jurusan_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--accent-cyan); margin: 30px 0 20px 0;">Informasi Kontak</h2>
            
            <div class="form-row">
                <div class="form-group @error('email') error @enderror">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}">
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group @error('no_telp') error @enderror">
                    <label for="no_telp">No. Telepon</label>
                    <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp') }}">
                    @error('no_telp')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="form-group @error('alamat') error @enderror">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Simpan Data Siswa
                </button>
                <a href="{{ route('admin.siswas.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
</main>
@endsection
