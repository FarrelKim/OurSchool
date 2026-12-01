<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekolah - Our School Kota Semarang</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sekolah-page.css') }}">
</head>
<body>

    <div class="bg-glow"></div>

    @include('public.partials.navbar')

    <div class="page-header">
        <span class="badge-page">DATABASE SEKOLAH</span>
        <h1>Eksplorasi Instansi Pendidikan</h1>
        <p>Menampilkan data sekolah di wilayah Kota Semarang.</p>
    </div>

    <div class="search-area">
        <form action="{{ url('/sekolah') }}" method="GET" class="search-bar-inline">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-gray);">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" name="cari" placeholder="Cari nama sekolah, NPSN, jenis, atau alamat" value="{{ request('cari') }}" style="font-size: 0.95rem;">
            <button type="submit" class="btn-search">Cari</button>
        </form>
    </div>

    <div class="filter-area">
        <span class="filter-label">Filter:</span>
        <form action="{{ url('/sekolah') }}" method="GET" style="display: flex; gap: 15px; align-items: center; flex: 1;">
            <select name="jenis" class="filter-select" onchange="this.form.submit()">
                <option value="">Pilih Bentuk Pendidikan</option>
                <option value="sd" @if(request('jenis') == 'sd') selected @endif>SD</option>
                <option value="smp" @if(request('jenis') == 'smp') selected @endif>SMP</option>
                <option value="sma" @if(request('jenis') == 'sma') selected @endif>SMA</option>
                <option value="smk" @if(request('jenis') == 'smk') selected @endif>SMK</option>
            </select>

            <div style="display: flex; gap: 10px;">
                <a href="{{ url('/sekolah' . (request('cari') ? '?cari=' . request('cari') : '')) }}" class="filter-btn @if(!request('status') && !request('jenis')) active @endif">Semua</a>
                <a href="{{ url('/sekolah?status=negeri' . (request('jenis') ? '&jenis=' . request('jenis') : '') . (request('cari') ? '&cari=' . request('cari') : '')) }}" class="filter-btn @if(request('status') == 'negeri') active @endif">Negeri</a>
                <a href="{{ url('/sekolah?status=swasta' . (request('jenis') ? '&jenis=' . request('jenis') : '') . (request('cari') ? '&cari=' . request('cari') : '')) }}" class="filter-btn @if(request('status') == 'swasta') active @endif">Swasta</a>
            </div>

            <a href="{{ url('/sekolah') }}" class="btn-reset" style="margin-left: auto;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                    <path d="M21 3v5h-5"></path>
                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                    <path d="M3 21v-5h5"></path>
                </svg>
                Reset
            </a>
        </form>
    </div>

    <div class="container">
        @if(!empty($infoMessage))
            <div class="alert-info" style="margin-bottom: 20px; padding: 12px 16px; border: 1px solid #facc15; background: #fef3c7; color: #92400e; border-radius: 8px;">
                {{ $infoMessage }}
            </div>
        @endif

        <div class="school-grid">
            @if(count($sekolahs) > 0)
                @foreach($sekolahs as $item)
                    <div class="school-card">
                        <div class="image-placeholder">
                            @if($item->is_favorite)
                                <span class="star-badge" title="Sekolah Favorit">
                                    <i class="fa-solid fa-star"></i>
                                </span>
                            @endif
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}?v={{ time() }}" alt="{{ $item->nama }}" class="school-photo">
                            @else
                                <img src="https://img.icons8.com/ios/100/ffffff/school.png" width="50" style="opacity: 0.2;">
                            @endif
                        </div>
                        <div class="card-content">
                            <div class="status-label" style="margin-bottom: 12px;">
                                @if($item->status === 'negeri')
                                    <span class="status-text status-negeri">Negeri</span>
                                @elseif($item->status === 'swasta')
                                    <span class="status-text status-swasta">Swasta</span>
                                @endif
                            </div>
                            <h3>{{ $item->nama }}</h3>
                            <p><b>NPSN:</b> {{ $item->npsn }}<br><b>Alamat:</b> {{ Str::limit($item->alamat, 60) }}</p>
                            <a href="{{ route('sekolah.detail', $item->id) }}" class="btn-detail">Lihat</a>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="grid-column: 1/-1; text-align: center; padding: 100px 0;">
                    <h3 style="color: var(--text-gray);">Sekolah Tidak Ditemukan</h3>
                    <p style="color: var(--text-gray); margin-top: 12px;">Coba hapus filter atau gunakan kata kunci umum seperti "SMK" / "SMA" / "SD".</p>
                    <a href="{{ route('public.sekolah') }}" class="btn-search" style="margin-top: 12px;">Tampilkan Semua Sekolah</a>
                </div>
            @endif
        </div>

        @if($sekolahs->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Menampilkan <b>{{ $sekolahs->firstItem() }}</b> – <b>{{ $sekolahs->lastItem() }}</b> dari <b>{{ $sekolahs->total() }}</b> hasil
            </div>
            <div class="pagination-container">
                {{ $sekolahs->appends(request()->except('page'))->links() }}
            </div>
        </div>
        @endif
    </div>

    @include('public/partials/footer')



</body>
</html>