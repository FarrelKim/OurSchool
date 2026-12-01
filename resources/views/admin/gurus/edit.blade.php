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

    .form-card {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        padding: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .form-group { margin-bottom: 24px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark); font-size: 0.9rem; }
    input, select, textarea { 
        width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; transition: 0.3s; font-size: 0.9rem;
    }
    input:focus, select:focus, textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft); }
    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .btn-save { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; margin-top: 20px; transition: 0.2s; }
    .btn-save:hover { background: #1d4ed8; transform: translateY(-1px); }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
        .form-grid-2 { grid-template-columns: 1fr; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>Edit Data Guru</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Perbarui informasi guru</p>
                </div>
                <a href="{{ route('admin.gurus.index') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            @if ($errors->any())
                <div style="background: #fee2e2; border: 1px solid #fecaca; border-left: 4px solid #dc2626; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <strong>Terjadi kesalahan:</strong> Pastikan semua data wajib sudah terisi.
                    <ul style="margin-top: 10px; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-card">
                <!-- Info Sekolah -->
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                    <h3 style="color: var(--text-dark); font-size: 1rem; margin-bottom: 10px;"><i class="fa-solid fa-building"></i> Sekolah</h3>
                    <p style="font-weight: 600; color: var(--text-dark);">
                        {{ $sekolahs->find($sekolah_id)->nama ?? 'Sekolah Tidak Ditemukan' }}
                    </p>
                </div>

                <form action="{{ route('admin.gurus.update', $guru) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="nama">Nama Guru *</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $guru->nama) }}" required>
                            @error('nama')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('nama')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="nip">NIP</label>
                            <input type="text" id="nip" name="nip" value="{{ old('nip', $guru->nip) }}">
                            @error('nip')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('nip')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin *</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('jenis_kelamin')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}">
                            @error('tempat_lahir')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('tempat_lahir')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}">
                            @error('tanggal_lahir')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('tanggal_lahir')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="pendidikan">Pendidikan</label>
                            <input type="text" id="pendidikan" name="pendidikan" value="{{ old('pendidikan', $guru->pendidikan) }}">
                            @error('pendidikan')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('pendidikan')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jurusan">Jurusan/Spesialisasi</label>
                        <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $guru->jurusan) }}">
                        @error('jurusan')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        @error('jurusan')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $guru->alamat) }}</textarea>
                        @error('alamat')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        @error('alamat')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="no_telp">Nomor Telepon</label>
                            <input type="tel" id="no_telp" name="no_telp" value="{{ old('no_telp', $guru->no_telp) }}">
                            @error('no_telp')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('no_telp')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $guru->email) }}">
                            @error('email')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                            @error('email')<span style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; margin-top: 30px;">
                        <button type="submit" class="btn-save" style="width: auto;">
                            <i class="fa-solid fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.gurus.index', ['sekolah_id' => $sekolah_id]) }}" style="background: var(--white); color: var(--text-muted); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; transition: 0.2s; display: inline-block;">
                            <i class="fa-solid fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
