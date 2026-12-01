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
        margin-left: 300px;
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
                    <h1>Tambah Sekolah Baru</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Tambahkan data sekolah ke dalam sistem</p>
                </div>
                <a href="{{ route('admin.sekolahs.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div style="margin-bottom: 24px; padding: 16px; border: 1px solid #f87171; background: #fef2f2; color: #991b1b; border-radius: 8px;">
                        <strong>Perbaiki kesalahan berikut:</strong>
                        <ul style="margin-top: 8px; margin-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.sekolahs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama" placeholder="Contoh: SMK Negeri 1 Semarang" value="{{ old('nama') }}" required>
                        </div>
                        <div class="form-group">
                            <label>NPSN</label>
                            <input type="text" name="npsn" placeholder="Nomor Pokok Sekolah Nasional" value="{{ old('npsn') }}" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan-select" required>
                                <option value="">Pilih Kecamatan</option>
                                @foreach($kecamatans as $k)
                                    <option value="{{ $k->id }}" {{ old('kecamatan_id') == $k->id ? 'selected' : '' }}>{{ $k->kecamatan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Kelurahan/Desa</label>
                            <select name="desa_id" id="desa-select" required>
                                <option value="">Pilih Kelurahan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" rows="4" placeholder="Jl. Contoh No. 123...">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" placeholder="Nama Kepala Sekolah" value="{{ old('kepala_sekolah') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jenjang</label>
                            <input type="text" name="jenjang" placeholder="SD, SMP, SMA, SMK" value="{{ old('jenjang') }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Status Sekolah</label>
                            <select name="status">
                                <option value="" {{ old('status') == '' ? 'selected' : '' }}>-- Pilih Status --</option>
                                <option value="negeri" {{ old('status') == 'negeri' ? 'selected' : '' }}>Negeri</option>
                                <option value="swasta" {{ old('status') == 'swasta' ? 'selected' : '' }}>Swasta</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>RW</label>
                            <input type="text" name="rw" placeholder="00" value="{{ old('rw') }}">
                        </div>
                        <div class="form-group">
                            <label>RT</label>
                            <input type="text" name="rt" placeholder="00" value="{{ old('rt') }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="tel" name="no_telp" placeholder="0274-123456" value="{{ old('no_telp') }}">
                        </div>
                        <div class="form-group">
                            <label>Nomor Fax</label>
                            <input type="text" name="no_fax" placeholder="0274-123457" value="{{ old('no_fax') }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="sekolah@email.com" value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label>Website</label>
                            <input type="url" name="website" placeholder="https://sekolah.sch.id" value="{{ old('website') }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="text" name="lat" placeholder="-6.123456" value="{{ old('lat') }}">
                        </div>
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="text" name="long" placeholder="106.123456" value="{{ old('long') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Foto Sekolah</label>
                        <input type="file" name="image" accept="image/*">
                        <small style="color: var(--text-muted);">Format: JPG, PNG, GIF (Max 2MB)</small>
                    </div>

                    <div class="form-group">
                        <label>Link PPDB</label>
                        <input type="url" name="link_ppdb" placeholder="https://ppdb.sekolah.sch.id" value="{{ old('link_ppdb') }}">
                        <small style="color: var(--text-muted);">URL untuk pendaftaran PPDB</small>
                    </div>

                    <div class="form-group">
                        <label>Akreditasi</label>
                        <select name="akreditasi">
                            <option value="" {{ old('akreditasi') == '' ? 'selected' : '' }}>-- Pilih Akreditasi --</option>
                            <option value="A" {{ old('akreditasi') == 'A' ? 'selected' : '' }}>A (Unggul)</option>
                            <option value="B" {{ old('akreditasi') == 'B' ? 'selected' : '' }}>B (Baik)</option>
                            <option value="C" {{ old('akreditasi') == 'C' ? 'selected' : '' }}>C (Cukup)</option>
                            <option value="Belum Terakreditasi" {{ old('akreditasi') == 'Belum Terakreditasi' ? 'selected' : '' }}>Belum Terakreditasi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Data Sekolah</button>
                </form>
            </div>
        </div>
    </main>
</div>
<script>
    const kecamatanSelect = document.getElementById('kecamatan-select');
    const desaSelect = document.getElementById('desa-select');

    function populateDesa(kecamatanId, selectedDesaId = null) {
        if (!kecamatanId) {
            desaSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
            return;
        }

        fetch(`/get-desa/${kecamatanId}`)
            .then(res => res.json())
            .then(data => {
                let opt = '<option value="">Pilih Kelurahan</option>';
                data.forEach(d => {
                    const selected = selectedDesaId && selectedDesaId == d.id ? ' selected' : '';
                    opt += `<option value="${d.id}"${selected}>${d.desa}</option>`;
                });
                desaSelect.innerHTML = opt;
            });
    }

    kecamatanSelect.addEventListener('change', function() {
        populateDesa(this.value);
    });

    @if(old('kecamatan_id'))
        populateDesa({{ old('kecamatan_id') }}, {{ old('desa_id', 'null') }});
    @endif
</script>