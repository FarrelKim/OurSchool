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
                    <h1>Edit Sekolah</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Perbarui informasi detail sekolah</p>
                </div>
                <a href="{{ route('admin.sekolahs.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <strong>Terjadi Kesalahan:</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.sekolahs.update', $sekolah) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama" value="{{ $sekolah->nama }}" required>
                        </div>
                        <div class="form-group">
                            <label>NPSN</label>
                            <input type="text" name="npsn" value="{{ $sekolah->npsn }}" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan-select" required>
                                <option value="">Pilih Kecamatan</option>
                                @foreach($kecamatans as $k)
                                    <option value="{{ $k->id }}">{{ $k->kecamatan }}</option>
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
                        <textarea name="alamat" rows="4">{{ $sekolah->alamat }}</textarea>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" value="{{ $sekolah->kepala_sekolah ?? '' }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jenjang</label>
                            <input type="text" name="jenjang" value="{{ $sekolah->jenjang ?? '' }}" placeholder="SD, SMP, SMA, SMK">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Status Sekolah</label>
                            <select name="status">
                                <option value="negeri" {{ $sekolah->status === 'negeri' ? 'selected' : '' }}>Negeri</option>
                                <option value="swasta" {{ $sekolah->status === 'swasta' ? 'selected' : '' }}>Swasta</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>RW</label>
                            <input type="text" name="rw" value="{{ $sekolah->rw ?? '' }}" placeholder="00">
                        </div>
                        <div class="form-group">
                            <label>RT</label>
                            <input type="text" name="rt" value="{{ $sekolah->rt ?? '' }}" placeholder="00">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="tel" name="no_telp" value="{{ $sekolah->no_telp ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Nomor Fax</label>
                            <input type="text" name="no_fax" value="{{ $sekolah->no_fax ?? '' }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $sekolah->email ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Website</label>
                            <input type="url" name="website" value="{{ $sekolah->website ?? '' }}" placeholder="https://...">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="text" name="lat" value="{{ $sekolah->lat ?? '' }}" placeholder="-6.123456">
                        </div>
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="text" name="long" value="{{ $sekolah->long ?? '' }}" placeholder="106.123456">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Foto Sekolah</label>
                        @if($sekolah->image)
                            <div style="margin-bottom: 15px;">
                                <img src="{{ asset('storage/' . $sekolah->image) }}?v={{ time() }}" style="max-width: 200px; border-radius: 8px; border: 1px solid var(--border-color);">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*">
                        <small style="color: var(--text-muted);">Biarkan kosong jika tidak ingin mengubah foto</small>
                    </div>

                    <div class="form-group">
                        <label>Link PPDB</label>
                        <input type="url" name="link_ppdb" value="{{ $sekolah->link_ppdb ?? '' }}" placeholder="https://ppdb.sekolah.sch.id">
                        <small style="color: var(--text-muted);">URL untuk pendaftaran PPDB</small>
                    </div>

                    <div class="form-group">
                        <label>Akreditasi</label>
                        <select name="akreditasi">
                            <option value="">-- Pilih Akreditasi --</option>
                            <option value="A" {{ ($sekolah->akreditasi ?? null) === 'A' ? 'selected' : '' }}>A (Unggul)</option>
                            <option value="B" {{ ($sekolah->akreditasi ?? null) === 'B' ? 'selected' : '' }}>B (Baik)</option>
                            <option value="C" {{ ($sekolah->akreditasi ?? null) === 'C' ? 'selected' : '' }}>C (Cukup)</option>
                            <option value="Belum Terakreditasi" {{ ($sekolah->akreditasi ?? null) === 'Belum Terakreditasi' ? 'selected' : '' }}>Belum Terakreditasi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
    const kecSelect = document.getElementById('kecamatan-select');
    const desaSelect = document.getElementById('desa-select');
    const currentDesaId = {{ $sekolah->desa_id ?? 'null' }};

    // Saat kecamatan berubah, muat desa
    kecSelect.addEventListener('change', function() {
        fetch(`/get-desa/${this.value}`)
            .then(res => res.json())
            .then(data => {
                let opt = '<option value="">Pilih Kelurahan</option>';
                data.forEach(d => opt += `<option value="${d.id}">${d.desa}</option>`);
                desaSelect.innerHTML = opt;
                if (currentDesaId) desaSelect.value = currentDesaId;
            });
    });

    // Inisialisasi: cari kecamatan yang cocok dari desa saat halaman dimuat
    if (currentDesaId) {
        fetch(`/desa-info/${currentDesaId}`)
            .then(res => res.json())
            .then(info => {
                if (info && info.kecamatan_id) {
                    kecSelect.value = info.kecamatan_id;
                    // trigger change untuk memuat desanya
                    kecSelect.dispatchEvent(new Event('change'));
                }
            });
    }
</script>

@endsection
