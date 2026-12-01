<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Sekolah - Our School Kota Semarang</title>
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/map-page.css') }}">
    <style>
        :root {
            --navy-blue: #0A2D81; 
            --dark-navy: #0f172a; 
            --bright-blue: #3b82f6; 
            --card-dark: #1e293b; 
            --text-gray: #94a3b8;
            --accent-cyan: #22d3ee;
            --accent-lime: #84cc16;
            --white: #ffffff;
            --negeri-blue: #0ea5e9;
            --swasta-orange: #f97316;
        }
    </style>

</head>
<body>

    <div class="bg-glow"></div>
    <div class="bg-glow-bottom"></div>

    @include('public.partials.navbar')

    <div class="page-header">
        {{-- <span class="badge-page">🗺️ PETA INTERAKTIF</span> --}}
        <h1>Jelajahi Sekolah di Sekitar</h1>
        <p>Temukan lokasi semua sekolah di Kota Semarang dengan mudah. Aktifkan lokasi Anda untuk pengalaman yang lebih baik.</p>
    </div>

    <div class="map-container">
        <div id="map"></div>
        
        <div class="sidebar">
            <div class="search-filter-container">
                <h3 style="margin-bottom: 15px;"><i class="fa-solid fa-map"></i> Peta Sekolah</h3>
                
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="searchSchool" placeholder="Cari Sekolah">
                    <button id="searchBtn"><i class="fa-solid fa-arrow-right"></i></button>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; display: block; margin-bottom: 8px;">Filter</label>
                    <div class="filter-bar">
                        <div class="filter-item">
                            <label style="font-size: 0.75rem; color: var(--text-gray); display: block; margin-bottom: 4px;">Jenjang</label>
                            <select id="filterJenjang">
                                <option value="all">Semua</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="SMK">SMK</option>
                            </select>
                            <button onclick="clearFilter('jenjang')" style="display: none;">✕</button>
                        </div>
                        <div class="filter-item">
                            <label style="font-size: 0.75rem; color: var(--text-gray); display: block; margin-bottom: 4px;">Status</label>
                            <select id="filterStatus">
                                <option value="all">Semua</option>
                                <option value="negeri">Negeri</option>
                                <option value="swasta">Swasta</option>
                            </select>
                            <button onclick="clearFilter('status')" style="display: none;">✕</button>
                        </div>
                    </div>
                </div>
            </div>

            <h3 style="padding: 0 20px; margin-bottom: 15px;"><i class="fa-solid fa-school"></i> Daftar Sekolah</h3>
            <div id="schoolList" class="school-list">
                <div class="loading"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data sekolah...</div>
            </div>
        </div>
    </div>

    @include('public/partials/footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        // Initialize map centered on Kota Semarang
        const map = L.map('map').setView([-7.2575, 110.4227], 12);

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        let userMarker = null;
        let schoolMarkers = [];
        let allSchools = [];
        let selectedJenjang = 'all';
        let selectedStatus = 'all';
        let searchTerm = '';

        // Function to get and display user location
        function getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        
                        // Create custom user location marker - circular like school markers
                        const userIconSvg = `
                            <svg width="32" height="32" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="20" cy="20" r="20" fill="#22c55e" opacity="0.9" stroke="#16a34a" stroke-width="2"/>
                                <circle cx="20" cy="20" r="18" fill="#22c55e" stroke="#16a34a" stroke-width="1.5"/>
                                <g transform="translate(20, 20)">
                                    <!-- Profile icon (person) -->
                                    <!-- Head -->
                                    <circle cx="0" cy="-5" r="4" fill="white"/>
                                    <!-- Body -->
                                    <path d="M -6 0 Q -6 4 -2 5 L 2 5 Q 6 4 6 0 L 6 4 Q 6 6 4 6 L -4 6 Q -6 6 -6 4 Z" fill="white"/>
                                </g>
                            </svg>
                        `;
                        
                        const userIcon = L.icon({
                            iconUrl: 'data:image/svg+xml;base64,' + btoa(userIconSvg),
                            iconSize: [32, 32],
                            iconAnchor: [16, 32],
                            popupAnchor: [0, -32],
                            className: 'user-location-icon'
                        });
                        
                        if (userMarker) {
                            map.removeLayer(userMarker);
                        }
                        
                        userMarker = L.marker([userLat, userLng], { icon: userIcon })
                            .bindPopup('<strong>📍 Lokasi Anda</strong><p>Koordinat: ' + userLat.toFixed(5) + ', ' + userLng.toFixed(5) + '</p>')
                            .addTo(map);
                        
                        // Center map on user location
                        map.setView([userLat, userLng], 13);
                        
                        console.log('User location:', userLat, userLng);
                    },
                    function(error) {
                        console.log('Geolocation error:', error);
                        // Fallback: center on Semarang if user denies location access
                        map.setView([-7.2575, 110.4227], 12);
                    }
                );
            } else {
                console.log('Geolocation is not supported by this browser.');
                map.setView([-7.2575, 110.4227], 12);
            }
        }

        // Get user location on page load
        getUserLocation();

        // Custom icons dengan Font Awesome
        function createCustomIcon(isNegeri) {
            const color = isNegeri ? '#3b82f6' : '#f97316';
            const darkColor = isNegeri ? '#1e40af' : '#b45309';
            const svgIcon = `
                <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="20" cy="20" r="20" fill="${color}" opacity="0.9" stroke="${darkColor}" stroke-width="2"/>
                    <circle cx="20" cy="20" r="18" fill="${color}" stroke="${darkColor}" stroke-width="1.5"/>
                    <g transform="translate(20, 20)">
                        <!-- Building/School icon -->
                        <path d="M -6 -2 L -6 6 L 6 6 L 6 -2 Z" stroke="white" stroke-width="1" fill="none" stroke-linejoin="round"/>
                        <!-- Door -->
                        <rect x="-1" y="2" width="2" height="4" fill="white" stroke="white" stroke-width="0.5"/>
                        <!-- Windows -->
                        <circle cx="-4" cy="-1" r="0.8" fill="white"/>
                        <circle cx="0" cy="-1" r="0.8" fill="white"/>
                        <circle cx="4" cy="-1" r="0.8" fill="white"/>
                        <circle cx="-4" cy="2" r="0.8" fill="white"/>
                        <circle cx="4" cy="2" r="0.8" fill="white"/>
                        <!-- Roof -->
                        <path d="M -8 -2 L 0 -6 L 8 -2" stroke="white" stroke-width="1.5" fill="none" stroke-linejoin="round"/>
                    </g>
                </svg>
            `;
            
            return L.icon({
                iconUrl: 'data:image/svg+xml;base64,' + btoa(svgIcon),
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40],
                className: 'custom-school-icon'
            });
        }

        const schoolIconNegeri = createCustomIcon(true);
        const schoolIconSwasta = createCustomIcon(false);

        // Load school locations
        fetch('{{ route("api.sekolah.locations") }}')
            .then(response => response.json())
            .then(schools => {
                allSchools = schools;
                
                // Get unique jenjang values for filter
                const jenjangList = [...new Set(schools.map(s => s.jenjang))].filter(j => j).sort();
                
                // Populate Jenjang filter dropdown
                const filterJenjangSelect = document.getElementById('filterJenjang');
                if (filterJenjangSelect) {
                    const existingJenjangOptions = new Set(Array.from(filterJenjangSelect.options).map(option => option.value));
                    jenjangList.forEach(jenjang => {
                        if (!existingJenjangOptions.has(jenjang)) {
                            const option = document.createElement('option');
                            option.value = jenjang;
                            option.textContent = jenjang;
                            filterJenjangSelect.appendChild(option);
                        }
                    });
                    
                    filterJenjangSelect.addEventListener('change', function() {
                        selectedJenjang = this.value === 'all' ? 'all' : this.value;
                        applyFilters();
                    });
                }
                
                // Populate Status filter dropdown
                const filterStatusSelect = document.getElementById('filterStatus');
                if (filterStatusSelect) {
                    filterStatusSelect.addEventListener('change', function() {
                        selectedStatus = this.value === 'all' ? 'all' : this.value;
                        applyFilters();
                    });
                }
                
                // Search input listener
                const searchInput = document.getElementById('searchSchool');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        searchTerm = this.value.toLowerCase();
                        applyFilters();
                    });
                }
                
                // Display all schools initially
                displaySchools(schools);
            })
            .catch(error => {
                console.error('Error loading schools:', error);
                document.getElementById('schoolList').innerHTML = '<p style="color: red;">Gagal memuat data sekolah</p>';
            });

        // Apply filters and search
        function applyFilters() {
            let filtered = allSchools;
            
            // Filter by jenjang
            if (selectedJenjang !== 'all') {
                filtered = filtered.filter(s => s.jenjang === selectedJenjang);
            }
            
            // Filter by status
            if (selectedStatus !== 'all') {
                filtered = filtered.filter(s => s.status === selectedStatus);
            }
            
            // Filter by search term
            if (searchTerm) {
                filtered = filtered.filter(s => 
                    s.nama.toLowerCase().includes(searchTerm) || 
                    (s.npsn && s.npsn.toString().includes(searchTerm))
                );
            }
            
            displaySchools(filtered);
        }

        // Display schools function
        function displaySchools(schools) {
            let schoolListHTML = '';
            schoolMarkers.forEach(marker => map.removeLayer(marker));
            schoolMarkers = [];

            schools.forEach(school => {
                const icon = school.status === 'negeri' ? schoolIconNegeri : schoolIconSwasta;
                const badgeClass = school.status === 'negeri' ? 'negeri' : 'swasta';
                const badgeLetter = school.status === 'negeri' ? 'N' : 'S';
                
                // Add marker to map
                const marker = L.marker([parseFloat(school.lat), parseFloat(school.long)], { icon: icon })
                    .bindPopup(`
                        <div class="popup-content">
                            <h3>🏫 ${school.nama}</h3>
                            <p><strong>NPSN:</strong> ${school.npsn || '-'}</p>
                            <p><strong>Jenjang:</strong> ${school.jenjang || '-'}</p>
                            <p><strong>Status:</strong> <span style="color: ${school.status === 'negeri' ? '#0ea5e9' : '#f97316'}; font-weight: 600;">${school.status === 'negeri' ? '🏛️ Negeri' : '🏢 Swasta'}</span></p>
                            <p><strong>Akreditasi:</strong> ${school.akreditasi || '-'}</p>
                            <p><strong>📍 Alamat:</strong> ${school.alamat}</p>
                            <a href="{{ url('/detail') }}/${school.id}" style="color: #3b82f6; text-decoration: none; display: inline-block; margin-top: 8px;">→ Lihat Detail</a>
                        </div>
                    `)
                    .addTo(map);
                
                schoolMarkers.push(marker);

                // Add to list with new school-item format
                schoolListHTML += `
                    <div class="school-item" onclick="goToSchool(${parseFloat(school.lat)}, ${parseFloat(school.long)}, ${school.id})">
                        <div class="school-item-icon ${badgeClass}">${badgeLetter}</div>
                        <div class="school-item-content">
                            <h4>${school.nama}</h4>
                            <div class="school-item-meta">
                                <span class="meta-item">NPSN: ${school.npsn || '-'}</span>
                                <span class="meta-item">Jenjang: ${school.jenjang || '-'}</span>
                                <span class="meta-item">Akreditasi: ${school.akreditasi || '-'}</span>
                            </div>
                            <p class="school-item-address">${school.alamat}</p>
                        </div>
                    </div>
                `;
            });

            document.getElementById('schoolList').innerHTML = schoolListHTML || '<p style="color: var(--text-gray); padding: 10px;">Tidak ada sekolah dengan filter yang dipilih</p>';
        }

        // Function to go to school location
        function goToSchool(lat, lng, id) {
            map.setView([lat, lng], 15);
            schoolMarkers.forEach(marker => {
                if (marker.getLatLng().lat == lat && marker.getLatLng().lng == lng) {
                    marker.openPopup();
                }
            });
        }
    </script>



</body>
</html>
