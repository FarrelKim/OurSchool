<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kontak - Our School Kota Semarang</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informasi-page.css') }}">
</head>
</head>
<body>

    <div class="bg-glow"></div>

    {{-- <header>
        <a href="/" class="logo">
            <div class="logo-icon-box">
                <i data-lucide="graduation-cap" stroke-width="2.5" size="24" color="white"></i>
            </div>
            <span>OUR<b>SCHOOL</b></span>
        </a>
        <nav>
            <a href="/">Beranda</a>
            <a href="/sekolah">Daftar Sekolah</a>
            <a href="/peta">Peta</a>
            <a href="/informasi" class="active">Informasi Kontak</a>
        </nav>
        <a href="/admin/dashboard"><button class="btn-top">Panel Admin</button></a>
    </header> --}}

    @include('public.partials.navbar')

    <main class="contact-container">
        <div class="content-wrapper">
            <div class="visual-side">
                <img src="{{ asset('storage/guru.jpg') }}?v={{ time() }}" alt="Kontak" style="width: 100%; height: 100%; object-fit: cover; border-radius: 200px 200px 30px 30px; z-index: 0;">
            </div>

            <div class="info-side">
                {{-- <span class="page-badge">GET IN TOUCH</span> --}}
                <h1>Informasi & Bantuan Layanan Pendidikan</h1>
                <p class="description">
                    Website ini dikembangkan sebagai pusat data informasi pendidikan transparan untuk masyarakat Kota Semarang. Silakan hubungi kami untuk informasi lebih lanjut.
                </p>

             <div class="contact-grid">
                    <a href="https://www.google.com/maps/search/?api=1&query=JL.+Rowosari+II+No.3+Kota+Semarang" target="_blank" class="contact-item">
                        <div class="icon-circle"><i data-lucide="map-pin" size="20"></i></div>
                        <h4>Alamat Kantor</h4>
                        <p>JL. Rowosari II No.3, Kota Semarang</p>
                    </a>

                    <a href="mailto:muhammadfarrelhakim5@gmail.com" class="contact-item">
                        <div class="icon-circle"><i data-lucide="mail" size="20"></i></div>
                        <h4>Email Resmi</h4>
                        <p>muhammadfarrelhakim5@gmail.com</p>
                    </a>

                    <a href="https://wa.me/6289673189872" target="_blank" class="contact-item">
                        <div class="icon-circle"><i data-lucide="phone" size="20"></i></div>
                        <h4>Telepon / WA</h4>
                        <p>+62 896-7318-9872</p>
                    </a>

                    <a href="https://instagram.com/farrelhakim5" target="_blank" class="contact-item">
                        <div class="icon-circle"><i data-lucide="instagram" size="20"></i></div>
                        <h4>Instagram</h4>
                        <p>@farrelhakim5</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h2 class="map-title">Lokasi Kantor Kami</h2>
            <div id="map"></div>
        </div>
    </main>
    @include('public/partials/footer')

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Initialize Map
        const map = L.map('map').setView([-6.97414, 110.29429], 20);
        
        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Add marker dengan custom styling
        const marker = L.circleMarker([-6.97414, 110.29429], {
            radius: 12,
            fillColor: "#22d3ee",
            color: "#3b82f6",
            weight: 3,
            opacity: 0.9,
            fillOpacity: 0.8
        }).addTo(map);

        // Add popup dengan informasi
        marker.bindPopup(`
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; padding: 10px; min-width: 200px;">
                <h3 style="color: #22d3ee; margin: 0 0 10px 0; font-weight: 800;">Kantor OurSchool</h3>
                <p style="margin: 8px 0; color: #333;"><strong>Alamat:</strong><br>JL. Rowosari II No.3, Kota Semarang</p>
                <p style="margin: 8px 0; color: #333;"><strong>Telepon:</strong><br>+62 896-7318-9872</p>
                <p style="margin: 8px 0; color: #333;"><strong>Email:</strong><br>muhammadfarrelhakim5@gmail.com</p>
            </div>
        `, {
            maxWidth: 300
        });

        // Open popup on load
        marker.openPopup();
    </script>



</body>
</html>