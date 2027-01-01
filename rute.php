<?php
include 'config/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$ulat = isset($_GET['ulat']) ? floatval($_GET['ulat']) : -7.966886;
$ulng = isset($_GET['ulng']) ? floatval($_GET['ulng']) : 110.602461;

$query = mysqli_query($conn, "SELECT * FROM wisata_pantai WHERE id = $id");
$pantai = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigasi Rute - <?php echo $pantai['nama_pantai']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f9; font-family: 'Segoe UI', sans-serif; }
        #map-rute { height: 420px; width: 100%; }
        .bottom-sheet { background: white; border-radius: 20px 20px 0 0; margin-top: -20px; position: relative; z-index: 1000; padding: 20px; box-shadow: 0 -4px 12px rgba(0,0,0,0.08); }
        .btn-gmaps { background: linear-gradient(90deg, #0D5C75, #1493A5); color: white; font-weight: bold; border-radius: 25px; padding: 12px; width: 100%; display: block; text-align: center; text-decoration: none; }
        .btn-outline-rute { border: 1.5px solid #1a1a1a; color: #1a1a1a; font-weight: 600; border-radius: 25px; padding: 10px; width: 100%; background: white; }
        /* Bingkai Layar Smartphone Android dengan Tinggi Pasti & Identik */
.app-wrapper {
    width: 100%;
    max-width: 480px;
    height: 880px; /* Tinggi pasti untuk semua halaman agar sama persis */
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
    overflow-y: auto; /* Konten bisa di-scroll di dalam bingkai tanpa mengubah tinggi HP */
    padding-bottom: 16px;
}
/* Memperhalus tampilan scrollbar di dalam bingkai HP */
.content-area::-webkit-scrollbar {
    width: 4px;
}
.content-area::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
    </style>
</head>
<body>

<div class="container p-0" style="max-width: 480px; background: #fff; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-white">
        <a href="javascript:history.back()" class="text-dark"><i class="bi bi-arrow-left fs-5"></i></a>
        <h6 class="mb-0 fw-bold">NAVIGASI RUTE</h6>
        <i class="bi bi-share text-dark fs-5"></i>
    </div>

    <!-- Peta Rute -->
    <div id="map-rute"></div>

    <!-- Bottom Sheet Detail Perjalanan -->
    <div class="bottom-sheet">
        <h5 class="fw-bold mb-1">Detail Perjalanan</h5>
        <p class="fw-semibold text-dark mb-1">
            <?php echo $pantai['nama_pantai']; ?> • <span id="jarak-teks">Menghitung...</span>
        </p>
        <p class="small text-muted mb-3">Rute optimal via Jalur Selatan • Kondisi Lancar</p>

        <button onclick="zoomRute()" class="btn-outline-rute mb-2">TAMPILKAN RUTE (INTERACTIVE)</button>
        
        <a href="https://www.google.com/maps/dir/?api=1&origin=<?php echo $ulat; ?>,<?php echo $ulng; ?>&destination=<?php echo $pantai['latitude']; ?>,<?php echo $pantai['longitude']; ?>" target="_blank" class="btn-gmaps">
            BUKA DI GOOGLE MAPS <i class="bi bi-box-arrow-up-right ms-1"></i>
        </a>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const uLat = <?php echo $ulat; ?>;
    const uLng = <?php echo $ulng; ?>;
    const dLat = <?php echo $pantai['latitude']; ?>;
    const dLng = <?php echo $pantai['longitude']; ?>;
    const namaPantai = "<?php echo $pantai['nama_pantai']; ?>";

    const map = L.map('map-rute');
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Marker Lokasi User & Tujuan
    const markerUser = L.marker([uLat, uLng]).addTo(map).bindPopup("<b>Lokasi Anda</b>").openPopup();
    const markerDest = L.marker([dLat, dLng]).addTo(map).bindPopup(`<b>${namaPantai} (Tujuan)</b>`);

    // Gambar Garis Rute (Polyline)
    const latlngs = [[uLat, uLng], [dLat, dLng]];
    const polyline = L.polyline(latlngs, {color: '#0D5C75', weight: 5, dashArray: '10, 10'}).addTo(map);

    function zoomRute() {
        map.fitBounds(polyline.getBounds(), {padding: [40, 40]});
    }
    zoomRute();

    // Kalkulasi Haversine & Estimasi Waktu (Asumsi rata-rata 40 km/jam)
    const R = 6371;
    const dLatRad = (dLat - uLat) * Math.PI / 180;
    const dLonRad = (dLng - uLng) * Math.PI / 180;
    const a = Math.sin(dLatRad/2) * Math.sin(dLatRad/2) +
              Math.cos(uLat * Math.PI / 180) * Math.cos(dLat * Math.PI / 180) *
              Math.sin(dLonRad/2) * Math.sin(dLonRad/2);
    const jarakKm = R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
    const estimasiMenit = Math.round((jarakKm / 40) * 60);

    document.getElementById('jarak-teks').innerText = `${jarakKm.toFixed(1)} km (${estimasiMenit} Menit)`;
</script>
</body>
</html>