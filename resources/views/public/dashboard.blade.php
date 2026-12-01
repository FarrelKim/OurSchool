<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Our School Kota Semarang</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-page.css') }}">

</head>
<body>

    <div class="bg-glow"></div>

    @include('public.partials.navbar')

    <section class="hero">
        <span class="badge-welcome">✨ Explore Sekolah di Semarang</span>
        <h1>Temukan Sekolah Impian Kamu di Kota Semarang</h1>
        <p>Akses profil lengkap dan fasilitas seluruh instansi pendidikan dalam satu platform digital.</p>
    </section>

    <section class="search-box">
        <div class="full-width">
            <div>
                <label class="filter-label">Cari Nama Sekolah</label>
                <input type="text" id="search-name" class="custom-input" placeholder="Misal : SMK Texmaco Semarang" style="background: #0f172a; color: white; border: 1px solid rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 12px; width: 100%; outline: none; font-family: inherit; font-size: 1rem; box-sizing: border-box; min-height: 56px;" onfocus="this.style.borderColor='rgba(59, 130, 246, 0.8)'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.12)';" onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)'; this.style.boxShadow='none';" />
            </div>
        </div><br>
        <div class="input-row two-cols">
            <div>
                <label class="filter-label">Wilayah Kecamatan</label>
                <select id="kecamatan-select">
                    <option selected disabled>Pilih Kecamatan</option>
                    @foreach($kecamatans as $k)
                        <option value="{{ $k->id }}">{{ $k->kecamatan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="filter-label">Wilayah Kelurahan</label>
                <select id="desa-select">
                    <option selected disabled>Pilih Kelurahan</option>
                </select>
            </div>
        </div>
        
        <div class="filter-row">
            <div>
                <label class="filter-label">Pilih Jenjang Pendidikan</label>
                <div class="jenjang-pills">
                    <button class="active">Semua</button>
                    <button>SD</button>
                    <button>SMP</button>
                    <button>SMA</button>
                    <button>SMK</button>
                </div>
            </div>
            <button class="btn-submit">Cari Sekolah</button>
        </div>
    </section>

    <section class="info-section">
        <div class="info-visual">
             <img src="/storage/photo.jpg" alt="Data Sekolah Semarang" style="width: 100%; height: 100%; object-fit: cover; border-radius: 200px 200px 30px 30px;">
        </div>
        <div class="info-content">
            <span class="info-label">APA ITU Our School</span>
            <h2>Media informasi dan komunikasi kita dengan sekolah di seluruh Kota Semarang!</h2>
            <p class="info-description">
                Dari sekolah lah kehidupan bangsa cerdaskan, dan dari tempat ini pulalah kita bisa menjadi seperti sekarang. Karena itu, mari bersama peduli dan membuat sekolah kita lebih baik untuk menyiapkan anak kita menjadi generasi pemenang di masa depan.
            </p>
            <p class="badges-label">Yang perlu kamu tahu sebelum memilih sekolah</p>
            <div class="badges-grid">
                <span class="badge">Guru</span>
                <span class="badge">Fasilitas</span>
                <span class="badge">Lokasi</span>
                <span class="badge">Ruang Kelas</span>
                <span class="badge">Kurikulum</span>
                <span class="badge">Kepala Sekolah</span>
                <span class="badge">Akreditasi</span>
            </div>
        </div>
    </section>

    <!-- Fitur Utama Section -->
    <section style="padding: 100px 8%; background: linear-gradient(180deg, rgba(15, 23, 42, 0.5) 0%, var(--dark-navy) 100%); border-top: 1px solid rgba(255, 255, 255, 0.05);">
        <div style="max-width: 1200px; margin: 0 auto;">
            <!-- Section Title -->
            <div style="text-align: center; margin-bottom: 80px;">
                <p style="color: var(--accent-cyan); font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 15px;">FITUR UTAMA</p>
                <h2 style="font-size: 3.2rem; font-weight: 800; margin-bottom: 20px;">Fitur Utama OURSCHOOL</h2>
                <p style="color: var(--text-gray); max-width: 700px; margin: 0 auto; font-size: 1rem; line-height: 1.6;">
                    Jelajahi data pendidikan Indonesia dengan mudah. Temukan informasi lengkap dan terpercaya untuk mendukung keputusan Anda dalam memilih sekolah.
                </p>
            </div>

            <!-- Features Grid -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; max-width: 900px; margin: 0 auto;">
                <!-- Feature 1: Daftar Sekolah -->
                <a href="{{ route('public.sekolah') }}" style="text-decoration: none; color: inherit;">
                    <div style="background: rgba(30, 41, 59, 0.5); border: 1.5px solid rgba(255, 255, 255, 0.1); border-radius: 25px; padding: 50px 40px; transition: all 0.3s ease; cursor: pointer; height: 100%; display: flex; flex-direction: column; align-items: center; text-align: center;" 
                         onmouseover="this.style.borderColor='rgba(59, 130, 246, 0.6)'; this.style.boxShadow='0 20px 60px rgba(59, 130, 246, 0.2)'; this.style.transform='translateY(-8px)';" 
                         onmouseout="this.style.borderColor='rgba(255, 255, 255, 0.1)'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <div style="width: 100px; height: 100px; margin-bottom: 30px; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 100 100" style="width: 100%; height: 100%;">
                                <!-- Building icon -->
                                <defs>
                                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#f59e0b;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <!-- Main building -->
                                <rect x="25" y="35" width="50" height="55" fill="url(#grad1)" rx="3"/>
                                <!-- Windows -->
                                <rect x="32" y="42" width="8" height="8" fill="#fef3c7"/>
                                <rect x="45" y="42" width="8" height="8" fill="#fef3c7"/>
                                <rect x="58" y="42" width="8" height="8" fill="#fef3c7"/>
                                <rect x="32" y="57" width="8" height="8" fill="#fef3c7"/>
                                <rect x="45" y="57" width="8" height="8" fill="#fef3c7"/>
                                <rect x="58" y="57" width="8" height="8" fill="#fef3c7"/>
                                <rect x="32" y="72" width="8" height="8" fill="#fef3c7"/>
                                <rect x="45" y="72" width="8" height="8" fill="#fef3c7"/>
                                <rect x="58" y="72" width="8" height="8" fill="#fef3c7"/>
                                <!-- Flag on top -->
                                <rect x="48" y="25" width="4" height="12" fill="#3b82f6"/>
                                <polygon points="52,25 52,32 62,28" fill="#ef4444"/>
                                <!-- Sun -->
                                <circle cx="80" cy="20" r="6" fill="#f59e0b"/>
                                <line x1="80" y1="8" x2="80" y2="2" stroke="#f59e0b" stroke-width="2"/>
                                <line x1="92" y1="20" x2="98" y2="20" stroke="#f59e0b" stroke-width="2"/>
                            </svg>
                        </div>
                        <h3 style="font-size: 1.35rem; font-weight: 800; margin-bottom: 15px; color: var(--white);">Daftar Sekolah</h3>
                        <p style="color: var(--text-gray); line-height: 1.6; font-size: 0.95rem;">
                            Lihat daftar lengkap seluruh sekolah di Kota Semarang dengan informasi detail.
                        </p>
                    </div>
                </a>

                <!-- Feature 2: Peta Interaktif -->
                <a href="/peta" style="text-decoration: none; color: inherit;">
                    <div style="background: rgba(30, 41, 59, 0.5); border: 1.5px solid rgba(255, 255, 255, 0.1); border-radius: 25px; padding: 50px 40px; transition: all 0.3s ease; cursor: pointer; height: 100%; display: flex; flex-direction: column; align-items: center; text-align: center;" 
                         onmouseover="this.style.borderColor='rgba(34, 211, 238, 0.6)'; this.style.boxShadow='0 20px 60px rgba(34, 211, 238, 0.2)'; this.style.transform='translateY(-8px)';" 
                         onmouseout="this.style.borderColor='rgba(255, 255, 255, 0.1)'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <div style="width: 100px; height: 100px; margin-bottom: 30px; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 100 100" style="width: 100%; height: 100%;">
                                <!-- Map icon -->
                                <defs>
                                    <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#22d3ee;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <!-- Map shape -->
                                <path d="M 20 30 L 35 40 L 50 25 L 65 45 L 80 35 L 80 70 Q 50 85 20 70 Z" fill="url(#grad2)" opacity="0.8"/>
                                <!-- Location pins -->
                                <circle cx="35" cy="40" r="5" fill="#fbbf24"/>
                                <polygon points="35,47 31,40 39,40" fill="#fbbf24"/>
                                <circle cx="65" cy="45" r="5" fill="#f97316"/>
                                <polygon points="65,52 61,45 69,45" fill="#f97316"/>
                                <!-- Grid lines -->
                                <line x1="20" y1="30" x2="80" y2="35" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
                                <line x1="30" y1="25" x2="70" y2="50" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
                            </svg>
                        </div>
                        <h3 style="font-size: 1.35rem; font-weight: 800; margin-bottom: 15px; color: var(--white);">Cari Sekolah di Sekitarmu</h3>
                        <p style="color: var(--text-gray); line-height: 1.6; font-size: 0.95rem;">
                            Gunakan peta interaktif untuk melihat sebaran sekolah dan temukan yang terdekat.
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    @include('public/partials/footer')

    <script>
        let selectedJenjang = 'semua';

        // Handle kecamatan dropdown
        document.getElementById('kecamatan-select').addEventListener('change', function() {
            const kecamatanId = this.value;
            const desaSelect = document.getElementById('desa-select');

            desaSelect.innerHTML = '<option selected disabled>Memuat Kelurahan...</option>';

            fetch(`/get-desa/${kecamatanId}`)
                .then(response => response.json())
                .then(data => {
                    desaSelect.innerHTML = '<option selected disabled>Pilih Kelurahan</option>';
                    data.forEach(desa => {
                        const option = document.createElement('option');
                        option.value = desa.id;
                        option.textContent = desa.desa;
                        desaSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    desaSelect.innerHTML = '<option selected disabled>Gagal memuat data</option>';
                });
        });

        // Handle jenjang buttons
        document.querySelectorAll('.jenjang-pills button').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.jenjang-pills button').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                selectedJenjang = this.textContent.toLowerCase().trim();
                console.log('Selected Jenjang:', selectedJenjang);
            });
        });

        // Handle search button
        document.querySelector('.btn-submit').addEventListener('click', function(e) {
            e.preventDefault();
            
            const desaSelect = document.getElementById('desa-select');
            const desaId = desaSelect.value;
            const searchNameInput = document.getElementById('search-name');
            const cari = searchNameInput ? searchNameInput.value.trim() : '';
            
            console.log('Current selectedJenjang:', selectedJenjang);
            console.log('Current desaId:', desaId);
            console.log('Current cari:', cari);
            
            // Redirect ke halaman sekolah dengan parameter filter
            const params = new URLSearchParams();
            
            // Jika ada desa yang dipilih dan bukan placeholder text, tambahkan ke params
            if (desaId && desaId !== 'Pilih Kelurahan') {
                params.append('desa_id', desaId);
            }
            
            if (cari) {
                params.append('cari', cari);
            }
            
            // Selalu tambahkan jenjang ke params
            params.append('jenjang', selectedJenjang);
            
            console.log('URL:', `/sekolah?${params.toString()}`);
            
            // Redirect ke halaman sekolah dengan filter
            const url = `/sekolah?${params.toString()}`;
            window.location.href = url;
        });
    </script>



</body>
</html>