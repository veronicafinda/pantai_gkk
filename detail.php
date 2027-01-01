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
    <title>Detail - <?php echo $pantai['nama_pantai']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f9; padding-bottom: 70px; font-family: 'Segoe UI', sans-serif; }
        .hero-img { width: 100%; height: 230px; object-fit: cover; border-radius: 15px; }
        .fasilitas-box { border: 1px solid #e0e0e0; border-radius: 12px; padding: 10px 5px; text-align: center; background: #f8fbfd; }
        .btn-navigasi { background: linear-gradient(90deg, #0D5C75, #1493A5); color: white; font-weight: bold; border-radius: 25px; padding: 12px; width: 100%; border: none; display: block; text-align: center; text-decoration: none; }
        .bottom-nav { background: white; border-top: 1px solid #e0e0e0; position: fixed; bottom: 0; width: 100%; }
        .nav-item-link { text-decoration: none; color: #6c757d; font-size: 12px; display: flex; flex-direction: column; align-items: center; padding: 8px 0; }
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
    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
        <a href="javascript:history.back()" class="text-dark"><i class="bi bi-arrow-left fs-5"></i></a>
        <h6 class="mb-0 fw-bold">DETAIL PANTAI</h6>
        <i class="bi bi-bookmark text-dark fs-5"></i>
    </div>

    <div class="p-3">
        <!-- Foto Pantai -->
        <img src="asset/image/<?php echo $pantai['gambar']; ?>" onerror="this.src='https://placehold.co/600x400?text=<?php echo urlencode($pantai['nama_pantai']); ?>'" class="hero-img mb-3" alt="Foto Pantai">

        <!-- Judul & Rating -->
        <h4 class="fw-bold mb-1 text-uppercase"><?php echo $pantai['nama_pantai']; ?></h4>
        <p class="small text-muted mb-3">
            Kec. <?php echo $pantai['kecamatan']; ?>, Gunung Kidul • 
            <span class="text-warning">★</span> <b><?php echo $pantai['rating']; ?></b> (<?php echo $pantai['jumlah_ulasan']; ?> Ulasan)
        </p>

        <!-- Ikon Fasilitas -->
<h6 class="fw-bold mb-2">Fasilitas</h6>
<div class="row g-2 mb-3">
    <?php if($pantai['toilet']): ?>
    <div class="col-3">
        <div class="fasilitas-box">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#0d6efd" viewBox="0 0 24 24" class="my-1">
                <path d="M5.5 2a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm-2 4.5h4a1 1 0 0 1 1 1V13h-1.5v7h-3v-7H2.5V7.5a1 1 0 0 1 1-1zm13-4.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm-2.3 4.5h4.6c.45 0 .85.3.96.74L21 13h-2l-.5 7h-4l-.5-7h-2l1.24-5.76c.11-.44.51-.74.96-.74zM11 2h2v20h-2V2z"/>
            </svg>
            <div class="small mt-1">Toilet</div>
        </div>
    </div>
    <?php endif; ?>

    <?php if($pantai['parkir']): ?>
    <div class="col-3">
        <div class="fasilitas-box">
            <i class="bi bi-p-square-fill fs-4 text-success"></i>
            <div class="small mt-1">Parkir</div>
        </div>
    </div>
    <?php endif; ?>

    <?php if($pantai['warung']): ?>
    <div class="col-3">
        <div class="fasilitas-box">
            <i class="bi bi-shop fs-4 text-warning"></i>
            <div class="small mt-1">Warung</div>
        </div>
    </div>
    <?php endif; ?>

    <?php if($pantai['camping']): ?>
    <div class="col-3">
        <div class="fasilitas-box">
            <i class="bi bi-triangle-fill fs-4 text-danger"></i>
            <div class="small mt-1">Camping</div>
        </div>
    </div>
    <?php endif; ?>
</div>

        <!-- Informasi & Tiket -->
        <h6 class="fw-bold mb-2">Informasi & Tiket</h6>
        <div class="bg-light p-3 rounded-3 mb-3">
            <div class="row text-center">
                <div class="col-4 border-end">
                    <div class="small text-muted">Tiket Masuk</div>
                    <div class="fw-bold">Rp <?php echo number_format($pantai['harga_tiket'], 0, ',', '.'); ?></div>
                </div>
                <div class="col-4 border-end">
                    <div class="small text-muted">Parkir Motor</div>
                    <div class="fw-bold">Rp 3.000</div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Parkir Mobil</div>
                    <div class="fw-bold">Rp 5.000</div>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <h6 class="fw-bold mb-1">Deskripsi Pantai</h6>
        <p class="small text-secondary mb-4" style="line-height: 1.6;"><?php echo $pantai['deskripsi']; ?></p>

        <!-- CTA Navigasi -->
        <a href="rute.php?id=<?php echo $pantai['id']; ?>&ulat=<?php echo $ulat; ?>&ulng=<?php echo $ulng; ?>" class="btn-navigasi shadow">
            MULAI NAVIGASI <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

</body>
</html>