<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu & Filter - Pantai GK</title>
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
        .btn-terapkan { background-color: #F6C85C; color: #1a1a1a; font-weight: bold; border-radius: 25px; padding: 13px; width: 100%; border: none; }
        
        /* Perbaikan Checkbox agar tidak keluar kotak */
        .form-check-card { 
            border: 1px solid #dee2e6; 
            border-radius: 12px; 
            padding: 12px 14px; 
            background: #fff; 
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .form-check-card input[type="checkbox"] {
            margin: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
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
            <h6 class="mb-0 fw-bold">MENU & FILTER</h6>
            <a href="filter.php" class="text-white text-decoration-none small">Reset</a>
        </div>

        <form action="hasil.php" method="GET" class="p-3">
            <div class="input-group mb-4 mt-1">
                <input type="text" name="keyword" class="form-control rounded-start-pill py-2 ps-3" placeholder="Cari nama pantai...">
                <span class="input-group-text bg-white rounded-end-pill pe-3"><i class="bi bi-search"></i></span>
            </div>

            <!-- Slider Radius Haversine -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="fw-bold text-dark">Jarak Radius (Haversine)</label>
                    <span class="badge bg-warning text-dark px-2 py-1" id="radius-label">50 km</span>
                </div>
                <input type="range" class="form-range" name="radius" min="5" max="100" step="5" value="50" id="radiusRange" oninput="document.getElementById('radius-label').innerText = this.value + ' km'">
                <div class="d-flex justify-content-between small text-muted">
                    <span>5 km</span>
                    <span>100 km</span>
                </div>
            </div>

            <!-- Fasilitas & Kategori -->
            <label class="fw-bold text-dark mb-2">Fasilitas & Kategori</label>
            <div class="row g-2 mb-4">
                <div class="col-6">
                    <label class="form-check-card" for="chkCamping">
                        <input class="form-check-input" type="checkbox" name="camping" value="1" id="chkCamping">
                        <span class="small fw-semibold">Camping Ground</span>
                    </label>
                </div>
                <div class="col-6">
                    <label class="form-check-card" for="chkToilet">
                        <input class="form-check-input" type="checkbox" name="toilet" value="1" id="chkToilet">
                        <span class="small fw-semibold">Toilet Umum</span>
                    </label>
                </div>
                <div class="col-6">
                    <label class="form-check-card" for="chkWarung">
                        <input class="form-check-input" type="checkbox" name="warung" value="1" id="chkWarung">
                        <span class="small fw-semibold">Warung Makan</span>
                    </label>
                </div>
                <div class="col-6">
                    <label class="form-check-card" for="chkParkir">
                        <input class="form-check-input" type="checkbox" name="parkir" value="1" id="chkParkir">
                        <span class="small fw-semibold">Parkir Luas</span>
                    </label>
                </div>
                <div class="col-6">
                    <label class="form-check-card" for="chkJalan">
                        <input class="form-check-input" type="checkbox" name="akses_jalan" value="1" id="chkJalan">
                        <span class="small fw-semibold">Akses Jalan Lancar</span>
                    </label>
                </div>
                <div class="col-6">
                    <label class="form-check-card" for="chkFoto">
                        <input class="form-check-input" type="checkbox" name="spot_foto" value="1" id="chkFoto">
                        <span class="small fw-semibold">Spot Foto</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-terapkan shadow-sm mt-2">TERAPKAN FILTER</button>
        </form>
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
                <a href="filter.php" class="nav-item-link active">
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

</body>
</html>