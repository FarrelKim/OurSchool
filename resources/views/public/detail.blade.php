<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $sekolah->nama }} - Our School</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail-page.css') }}">
</head>
</head>
<body>

    @include('public.partials.navbar')

    <div class="school-hero" style="background-image: linear-gradient(to bottom, rgba(11,17,32,0.35), rgba(11,17,32,0.6)), url('{{ $sekolah->image ? asset('storage/' . $sekolah->image) : 'https://via.placeholder.com/1400x600' }}');">
        <a href="javascript:history.back()" class="back-btn-hero">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>

        <div class="hero-content">
            <h1 class="hero-title">{{ $sekolah->nama }}</h1>
            <p class="hero-sub"> {{ $sekolah->alamat }}</p>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><h3>{{ $sekolah->gurus->count() }}</h3><p>Guru & Staf</p></div>
            <div class="stat-item"><h3>{{ $sekolah->siswas->count() }}</h3><p>Siswa</p></div>
            <div class="stat-item"><h3>{{ $sekolah->fasilitas->count() }}</h3><p>Fasilitas</p></div>
        </div>

        <div class="main-layout">
            <div class="content-left">
                <div class="content-card">
                    <h3 class="section-title">Identitas Sekolah</h3>
                    <table class="data-table">
                        <tr><td class="label">NPSN</td><td class="value">{{ $sekolah->npsn }}</td></tr>
                        <tr><td class="label">Kepala Sekolah</td><td class="value">{{ $sekolah->kepala_sekolah }}</td></tr>
                        <tr><td class="label">Status</td><td class="value"><span class="status-badge status-{{ $sekolah->status }}">{{ ucfirst($sekolah->status) }}</span></td></tr>
                        <tr><td class="label">Akreditasi</td><td class="value">{{ $sekolah->akreditasi ?? 'Belum ada' }}</td></tr>
                        <tr><td class="label">Email</td><td class="value">{{ $sekolah->email }}</td></tr>
                    </table>
                </div>

                <div class="content-card">
                    <h3 class="section-title">Lokasi & Kontak</h3>
                    <table class="data-table">
                        <tr><td class="label">Alamat</td><td class="value">{{ $sekolah->alamat }}</td></tr>
                        <tr><td class="label">Kelurahan</td><td class="value">{{ $sekolah->desa->desa ?? '-' }}</td></tr>
                        <tr><td class="label">Kecamatan</td><td class="value">{{ $sekolah->desa->kecamatan->kecamatan ?? '-' }}</td></tr>
                        <tr><td class="label">Kabupaten/Kota</td><td class="value">{{ $sekolah->desa->kecamatan->kabupaten->kabupaten ?? '-' }}</td></tr>
                        <tr><td class="label">Provinsi</td><td class="value">{{ $sekolah->desa->kecamatan->kabupaten->provinsi->provinsi ?? '-' }}</td></tr>
                        @if($sekolah->no_telp)
                            <tr><td class="label">Telepon</td><td class="value">{{ $sekolah->no_telp }}</td></tr>
                        @endif
                        @if($sekolah->website)
                            <tr><td class="label">Website</td><td class="value"><a href="{{ $sekolah->website }}" target="_blank" style="color: var(--bright-blue);">{{ $sekolah->website }}</a></td></tr>
                        @endif
                        @if($sekolah->link_ppdb)
                            <tr><td class="label">Link PPDB</td><td class="value"><a href="{{ $sekolah->link_ppdb }}" target="_blank" style="color: var(--bright-blue);">Link Pendaftaran</a></td></tr>
                        @endif
                    </table>
                </div>

                @if($sekolah->needsJurusan())
                <div class="content-card">
                    <h3 class="section-title">Kompetensi Keahlian</h3>
                    @forelse($sekolah->jurusans as $j)
                        <div class="list-item">
                            <strong>{{ $j->jurusan }}</strong>
                            <p style="font-size: 0.85rem; color: var(--text-gray);">{{ $j->keterangan }}</p>
                        </div>
                    @empty
                        <p style="color: var(--text-gray);">Belum ada data jurusan.</p>
                    @endforelse
                </div>
                @endif

                <div class="content-card">
                    <h3 class="section-title">Prestasi Sekolah</h3>
                    @forelse($sekolah->prestasis as $p)
                        <div class="list-item prestasi-item">
                            <strong>{{ $p->nama }}</strong>
                            <p style="font-size: 0.85rem; color: var(--text-gray);">Tahun: {{ $p->tahun }}</p>
                        </div>
                    @empty
                        <p style="color: var(--text-gray);">Belum ada data prestasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="content-right">
                <div class="content-card">
                    <h3 class="section-title">Lokasi</h3>
                    <p style="font-size: 0.9rem;">{{ $sekolah->alamat }}</p>
                    <div style="margin-top: 15px; padding: 10px; background: #0B1120; border-radius: 8px; font-size: 0.8rem;">
                        <code>Lat: {{ $sekolah->lat }} <br> Long: {{ $sekolah->long }}</code>
                    </div>
                    <a href="https://www.google.com/maps/place/SMK+Texmaco+Semarang/@-6.971399,110.2906666,17z/data=!3m1!4b1!4m6!3m5!1s0x2e705fe9c70586e9:0x76accfa1f41ef8ca!8m2!3d-6.9714043!4d110.2932415!16s%2Fg%2F1tf1395x?entry=ttu&g_ep=EgoyMDI2MDEwNy4wIKXMDSoASAFQAw%3D%3D{{ $sekolah->latitude }},{{ $sekolah->longitude }}" target="_blank">
                        <button class="btn-map">Buka Google Maps</button>
                    </a>
                </div>

                <div class="content-card">
                    <h3 class="section-title">Fasilitas</h3>
                    <div class="tag-box">
                        @foreach($sekolah->fasilitas as $f)
                            <span class="tag">{{ $f->nama }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="section-title">Ekstrakurikuler</h3>
                    <div class="tag-box">
                        @foreach($sekolah->ekstrakurikulers as $e)
                            <span class="tag">{{ $e->nama }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h3 class="section-title">Galeri Sekolah</h3>
            <div class="gallery-grid">
                @forelse($sekolah->galeris as $g)
                    <div class="gallery-item" onclick="openModal({{ $g->id }}, '{{ asset('storage/' . $g->image) }}', '{{ addslashes($g->judul) }}', '{{ addslashes($g->deskripsi ?? '') }}')">
                        <img src="{{ asset('storage/' . $g->image) }}" alt="{{ $g->judul }}" class="gallery-img">
                        <span class="gallery-badge">{{ $loop->index + 1 }}</span>
                        <div class="gallery-overlay">
                            <h4 class="gallery-title">{{ $g->judul }}</h4>
                            @if($g->deskripsi)
                                <p class="gallery-desc">{{ Str::limit($g->deskripsi, 80) }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="color: #94a3b8; grid-column: 1/-1; text-align: center; padding: 40px;">Belum ada galeri untuk sekolah ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- LIGHTBOX MODAL -->
    <div class="modal" id="galleryModal">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <div class="modal-content">
            <div class="modal-img-container">
                <img id="modalImg" src="" alt="" class="modal-img">
            </div>
            <div class="modal-info">
                <div class="modal-title" id="modalTitle"></div>
                <div class="modal-desc" id="modalDesc"></div>
            </div>
            <button class="modal-nav modal-prev" onclick="prevImage()">&lt;</button>
            <button class="modal-nav modal-next" onclick="nextImage()">&gt;</button>
        </div>
    </div>

    <script>
        let currentImageIndex = 0;
        let allGalleryImages = [];

        // Initialize gallery images on page load
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            galleryItems.forEach((item) => {
                const img = item.querySelector('.gallery-img');
                const title = item.querySelector('.gallery-title');
                const desc = item.querySelector('.gallery-desc');
                
                allGalleryImages.push({
                    src: img.src,
                    title: title.textContent,
                    desc: desc ? desc.textContent : ''
                });
            });
        });

        function openModal(galleryId, imgSrc, title, desc) {
            const modal = document.getElementById('galleryModal');
            currentImageIndex = allGalleryImages.findIndex(img => img.src === imgSrc);
            if (currentImageIndex === -1) {
                currentImageIndex = 0;
            }
            loadImage(currentImageIndex, title, desc);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('galleryModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function loadImage(index, title = null, desc = null) {
            if (allGalleryImages.length === 0) return;

            if (index < 0) {
                currentImageIndex = allGalleryImages.length - 1;
            } else if (index >= allGalleryImages.length) {
                currentImageIndex = 0;
            }

            const image = allGalleryImages[currentImageIndex];
            document.getElementById('modalImg').src = image.src;

            // Use provided title/desc or fall back to array data
            const displayTitle = title !== null ? title : image.title;
            const displayDesc = desc !== null ? desc : image.desc;

            document.getElementById('modalTitle').textContent = displayTitle;
            document.getElementById('modalDesc').textContent = displayDesc;
        }

        function nextImage() {
            currentImageIndex++;
            if (currentImageIndex >= allGalleryImages.length) {
                currentImageIndex = 0;
            }
            loadImage(currentImageIndex);
        }

        function prevImage() {
            currentImageIndex--;
            if (currentImageIndex < 0) {
                currentImageIndex = allGalleryImages.length - 1;
            }
            loadImage(currentImageIndex);
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('galleryModal');
            if (!modal.classList.contains('active')) return;

            if (e.key === 'ArrowRight') nextImage();
            if (e.key === 'ArrowLeft') prevImage();
            if (e.key === 'Escape') closeModal();
        });

        // Close modal when clicking outside
        document.getElementById('galleryModal').addEventListener('click', (e) => {
            if (e.target.id === 'galleryModal') {
                closeModal();
            }
        });
    </script>



</body>
</html>