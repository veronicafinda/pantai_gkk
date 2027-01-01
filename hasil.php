<?php
include 'config/db.php';

$where = ["1=1"];
if (!empty($_GET['keyword'])) {
    $kw = mysqli_real_escape_string($conn, $_GET['keyword']);
    $where[] = "nama_pantai LIKE '%$kw%'";
}
if (!empty($_GET['camping'])) $where[] = "camping = 1";
if (!empty($_GET['toilet'])) $where[] = "toilet = 1";
if (!empty($_GET['warung'])) $where[] = "warung = 1";
if (!empty($_GET['parkir'])) $where[] = "parkir = 1";
if (!empty($_GET['akses_jalan'])) $where[] = "akses_jalan = 1";
if (!empty($_GET['spot_foto'])) $where[] = "spot_foto = 1";

$sql = "SELECT * FROM wisata_pantai WHERE " . implode(" AND ", $where);
$query = mysqli_query($conn, $sql);
$hasil_pantai = [];
while ($row = mysqli_fetch_assoc($query)) {
    $hasil_pantai[] = $row;
}
$max_radius = isset($_GET['radius']) ? floatval($_GET['radius']) : 100;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - Pantai GK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        /* Bingkai Layar Smartphone Android Seragam */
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
        .top-bar { background-color: #0D5C75; color: white; padding: 16px; }
        .status-card { background-color: #FFF4D8; border: 1px solid #F6C85C; border-radius: 12px; padding: 12px 15px; }
        .result-card { border: 1px solid #eaeaea; border-radius: 14px; padding: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.04); text-decoration: none; color: inherit; display: block; }
        .result-card img { width: 85px; height: 85px; object-fit: cover; border-radius: 10px; }
        .badge-fasilitas { background-color: #eef2f5; color: #333; font-weight: 500; font-size: 11px; border-radius: 12px; padding: 3px 8px; }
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
        <div class="top-bar d-flex justify-content-between align-items-center">
            <a href="index.php" class="text-white"><i class="bi bi-arrow-left fs-5"></i></a>
            <h6 class="mb-0 fw-bold">HASIL PENCARIAN</h6>
            <a href="filter.php" class="text-white"><i class="bi bi-sliders fs-5"></i></a>
        </div>

        <div class="p-3">
            <!-- Box Status GPS -->
            <div class="status-card mb-3">
                <div class="d-flex align-items-center mb-1">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                    <strong class="small text-dark">STATUS AKSES GPS</strong>
                </div>
                <p class="small mb-1 text-dark" id="pesan-gps">Mendeteksi lokasi perangkat untuk kalkulasi Haversine...</p>
                <a href="index.php" class="small text-decoration-underline text-dark fw-semibold">Atur ulang titik GPS di Beranda</a>
            </div>

            <!-- Header Daftar Hasil -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 text-dark">DAFTAR DESTINASI</h6>
                <button type="button" id="btn-toggle-hasil" onclick="toggleSemuaHasil()" class="btn btn-link p-0 text-decoration-none small text-primary fw-semibold">
                    Tampilkan Semua >
                </button>
            </div>

            <!-- List Hasil -->
            <div id="container-hasil" class="d-flex flex-column gap-2"></div>
        </div>
    </div>

    <!-- Bottom Navigation di Dasar Bingkai HP -->
    <div class="bottom-nav">
        <div class="row text-center m-0">
            <div class="col-4">
                <a href="index.php" class="nav-item-link">
                    <i class="bi bi-house-door fs-5"></i>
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
                <a href="hasil.php" class="nav-item-link active">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <span>Status & Hasil</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    const listData = <?php echo json_encode($hasil_pantai); ?>;
    const maxRadius = <?php echo $max_radius; ?>;
    let uLat = -7.966886;
    let uLng = 110.602461;
    let tampilkanSemua = false;

    function hitungHaversine(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
    }

    function toggleSemuaHasil() {
        tampilkanSemua = !tampilkanSemua;
        tampilkanHasil(uLat, uLng);
    }

    function tampilkanHasil(lat, lng) {
        const container = document.getElementById('container-hasil');
        const btnToggle = document.getElementById('btn-toggle-hasil');
        container.innerHTML = '';

        const filtered = listData.map(p => {
            const jarak = hitungHaversine(lat, lng, parseFloat(p.latitude), parseFloat(p.longitude));
            return { ...p, jarak: jarak };
        }).filter(p => p.jarak <= maxRadius)
          .sort((a, b) => a.jarak - b.jarak);

        if (filtered.length === 0) {
            btnToggle.style.display = 'none';
            container.innerHTML = `<div class="text-center text-muted py-4 small">Tidak ada pantai yang sesuai dengan filter atau radius (${maxRadius} km).</div>`;
            return;
        }

        if (filtered.length <= 4) {
            btnToggle.style.display = 'none';
        } else {
            btnToggle.style.display = 'inline';
            btnToggle.innerText = tampilkanSemua ? 'Tampilkan Sedikit <' : 'Tampilkan Semua >';
        }

        const daftarTampil = tampilkanSemua ? filtered : filtered.slice(0, 4);

        daftarTampil.forEach(p => {
            let badges = '';
            if (p.camping == 1) badges += `<span class="badge-fasilitas me-1">Camping</span>`;
            if (p.toilet == 1) badges += `<span class="badge-fasilitas me-1">Toilet</span>`;
            if (p.parkir == 1) badges += `<span class="badge-fasilitas">Parking</span>`;

            container.innerHTML += `
                <a href="detail.php?id=${p.id}&ulat=${lat}&ulng=${lng}" class="result-card">
                    <div class="d-flex align-items-center">
                        <img src="asset/image/${p.gambar}" onerror="this.src='https://placehold.co/150x150?text=${p.nama_pantai}'" class="me-3" alt="${p.nama_pantai}">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-1">${p.nama_pantai}</h6>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                            <div class="small text-muted mb-2">${p.jarak.toFixed(1)} km • <span class="text-warning">★</span> ${p.rating}</div>
                            <div>${badges}</div>
                        </div>
                    </div>
                </a>
            `;
        });
    }

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                uLat = pos.coords.latitude;
                uLng = pos.coords.longitude;
                document.getElementById('pesan-gps').innerText = "Akses lokasi lancar! Jarak dihitung menggunakan Algoritma Haversine.";
                tampilkanHasil(uLat, uLng);
            },
            () => {
                document.getElementById('pesan-gps').innerText = "Akses GPS Terblokir. Menggunakan titik koordinat default Gunung Kidul.";
                tampilkanHasil(uLat, uLng);
            }
        );
    } else {
        tampilkanHasil(uLat, uLng);
    }
</script>
</body>
</html>