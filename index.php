<?php
include 'config/db.php';
$query = mysqli_query($conn, "SELECT * FROM wisata_pantai");
$pantai_list = [];
while ($row = mysqli_fetch_assoc($query)) {
    $pantai_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantai GK (LBS) - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #e9ecef; 
            font-family: 'Segoe UI', sans-serif; 
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 15px 0;
        }
        
.app-wrapper {
    width: 100%;
    max-width: 480px;
    height: 880px;
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.content-area {
    flex: 1;
    overflow-y: auto; 
    padding-bottom: 16px;
}
.content-area::-webkit-scrollbar {
    width: 4px;
}
.content-area::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
        .app-header { background-color: #0D5C75; color: white; padding: 16px; }
        .gps-banner { background-color: #ffffff; border-radius: 12px; padding: 12px 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: -10px; }
        .btn-izinkan { background-color: #F6C85C; color: #1a1a1a; font-weight: 600; border-radius: 20px; border: none; padding: 5px 15px; }
        #map { height: 320px; width: 100%; border-radius: 15px; z-index: 1; }
        .card-pantai { border: none; border-radius: 14px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); overflow: hidden; }
        .card-pantai img { height: 105px; object-fit: cover; width: 100%; }
        .bottom-nav { 
            background: #ffffff; 
            border-top: 1px solid #e0e0e0; 
            width: 100%; 
        }
        .nav-item-link { text-decoration: none; color: #6c757d; font-size: 12px; display: flex; flex-direction: column; align-items: center; padding: 12px 0; }
        .nav-item-link.active { color: #0D5C75; font-weight: bold; }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="content-area">
        <!-- Header -->
        <div class="app-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">PANTAI GK (LBS)</h5>
            <div>
                <a href="filter.php" class="text-white me-3"><i class="bi bi-search fs-5"></i></a>
                <i class="bi bi-geo-alt-fill text-warning fs-5"></i>
            </div>
        </div>

        <div class="px-3">
            <!-- GPS Prompt Banner -->
            <div class="gps-banner d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-crosshair text-primary fs-4 me-2"></i>
                    <small id="gps-status-text" class="fw-semibold text-dark">Aktifkan GPS / Izinkan Lokasi (LBS)</small>
                </div>
                <button onclick="aktifkanGPS()" class="btn-izinkan btn-sm">Izinkan</button>
            </div>

            <!-- Peta Interaktif -->
            <div class="position-relative mb-3">
                <div id="map"></div>
            </div>

            <!-- Daftar Pantai Terdekat -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 text-dark">PANTAI TERDEKAT (LBS)</h6>
                <button type="button" id="btn-toggle-semua" onclick="toggleSemuaPantai()" class="btn btn-link p-0 text-decoration-none small text-primary fw-semibold">
                    Tampilkan Semua >
                </button>
            </div>

            <div id="list-pantai-terdekat" class="row g-2">
                
            </div>
        </div>
    </div>

    <!-- Bottom Navigation di Dasar Bingkai HP -->
    <div class="bottom-nav">
        <div class="row text-center m-0">
            <div class="col-4">
                <a href="index.php" class="nav-item-link active">
                    <i class="bi bi-house-door-fill fs-5"></i>
                    <span>Beranda</span>
                </a>
            </div>
            <div class="col-4">
                <a href="filter.php" class="nav-item-link">
                    <i class="bi bi-search fs-5"></i>
                    <span>Cari & Filter</span>
                </a>
            </div>
            <div class="col-4">
                <a href="hasil.php" class="nav-item-link">
                    <i class="bi bi-info-circle fs-5"></i>
                    <span>Status & Hasil</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const dataPantai = <?php echo json_encode($pantai_list); ?>;
    let userLat = -7.966886;
    let userLng = 110.602461;
    let tampilkanSemua = false;

    const map = L.map('map').setView([-8.1381, 110.5772], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let userMarker = null;
    let pantaiMarkers = [];

    function hitungHaversine(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    function toggleSemuaPantai() {
        tampilkanSemua = !tampilkanSemua;
        renderData(userLat, userLng);
    }

    function renderData(lat, lng) {
        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.circleMarker([lat, lng], {
            radius: 8, fillColor: "#007bff", color: "#fff", weight: 2, opacity: 1, fillOpacity: 0.9
        }).addTo(map).bindPopup("<b>Lokasi Anda (GPS)</b>").openPopup();

        pantaiMarkers.forEach(m => map.removeLayer(m));
        pantaiMarkers = [];

        const pantaiDenganJarak = dataPantai.map(p => {
            const jarak = hitungHaversine(lat, lng, parseFloat(p.latitude), parseFloat(p.longitude));
            return { ...p, jarak: jarak };
        });

        pantaiDenganJarak.sort((a, b) => a.jarak - b.jarak);

        pantaiDenganJarak.forEach(p => {
            const marker = L.marker([p.latitude, p.longitude]).addTo(map)
                .bindPopup(`<b>${p.nama_pantai}</b><br>Jarak: ${p.jarak.toFixed(1)} km<br><a href="detail.php?id=${p.id}&ulat=${lat}&ulng=${lng}">Lihat Detail</a>`);
            pantaiMarkers.push(marker);
        });

        const daftarTampil = tampilkanSemua ? pantaiDenganJarak : pantaiDenganJarak.slice(0, 4);

        const btnAtas = document.getElementById('btn-toggle-semua');
        if (pantaiDenganJarak.length <= 4) {
            btnAtas.style.display = 'none';
        } else {
            btnAtas.style.display = 'inline';
            btnAtas.innerText = tampilkanSemua ? 'Tampilkan Sedikit <' : 'Tampilkan Semua >';
        }

        const container = document.getElementById('list-pantai-terdekat');
        container.innerHTML = '';

        daftarTampil.forEach(p => {
            container.innerHTML += `
                <div class="col-6">
                    <div class="card card-pantai">
                        <img src="asset/image/${p.gambar}" onerror="this.src='https://placehold.co/300x200?text=${p.nama_pantai}'" alt="${p.nama_pantai}">
                        <div class="p-2">
                            <h6 class="fw-bold mb-1 text-truncate" style="font-size: 14px;">${p.nama_pantai}</h6>
                            <div class="small text-muted mb-1">${p.jarak.toFixed(1)} km • <span class="text-warning">★</span> ${p.rating}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small fw-semibold">Rp ${parseInt(p.harga_tiket).toLocaleString('id-ID')}</span>
                                <a href="detail.php?id=${p.id}&ulat=${lat}&ulng=${lng}" class="text-decoration-none small fw-bold" style="color:#0D5C75;">Detail ></a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    function aktifkanGPS() {
        const statusText = document.getElementById('gps-status-text');
        if (navigator.geolocation) {
            statusText.innerText = "Mencari koordinat GPS...";
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;
                    statusText.innerText = "GPS Aktif! Jarak diurutkan otomatis.";
                    map.setView([userLat, userLng], 11);
                    renderData(userLat, userLng);
                },
                (err) => {
                    statusText.innerText = "Izin ditolak. Menampilkan lokasi default.";
                    renderData(userLat, userLng);
                }
            );
        } else {
            alert("Browser tidak mendukung Geolocation.");
        }
    }

    renderData(userLat, userLng);
</script>
</body>
</html>