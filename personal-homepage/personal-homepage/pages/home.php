<?php
// pages/home.php - Card Horizontal, profile + foto
?>
<div class="mb-4">
    <h4 class="fw-bold mb-3" style="color:#0f3460;">
        <i class="bi bi-house-fill me-2"></i>Beranda
    </h4>

    <!-- Card Horizontal Profile -->
    <div class="card mb-4 shadow border-0" style="border-left: 4px solid #0f3460 !important;">
        <div class="row g-0">
            <div class="col-md-3 d-flex align-items-center justify-content-center p-3" 
                 style="background: linear-gradient(135deg, #0f3460, #533483);">
                <!-- Foto profil: ganti src dengan path foto Anda -->
                <img src="assets/foto.jpg" 
                    class="img-fluid rounded-circle border border-3 border-white shadow"
                    style="width:130px; height:130px; object-fit:cover;">
            </div>
            <div class="col-md-9">
                <div class="card-body py-4">
                    <h3 class="card-title fw-bold mb-1" style="color:#0f3460;">Maulad Ardaffa Putra</h3>
                    <p class="mb-2 text-biru">
                        <i class="bi bi-geo-alt-fill me-1 text-danger"></i> Padang Sidempuan Sumatra Utara Indonesia
                        &nbsp;|&nbsp;
                        <i class="bi bi-envelope-fill me-1 text-info"></i> mauladardaffaputra@gmail.com
                    </p>
                    <hr class="my-2">
                    <p class="card-text" style="color:#0f3460;">
                        Halo! Perkenalkan, saya adalah seorang mahasiswa/pelajar yang bersemangat dalam dunia teknologi 
                        dan pengembangan web. Saya memiliki passion yang besar dalam belajar hal-hal baru, terutama 
                        di bidang pemrograman dan desain. Saya percaya bahwa setiap langkah kecil dalam belajar 
                        adalah investasi berharga untuk masa depan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100" 
                 style="background: linear-gradient(135deg, #0f3460, #1a1a2e); color:white;">
                <i class="bi bi-mortarboard-fill fs-2 mb-2" style="color:#e94560;"></i>
                <h5 class="fw-bold mb-0">Riwayat Studi</h5>
                <small class="opacity-75">TK hingga Perguruan Tinggi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100" 
                 style="background: linear-gradient(135deg, #533483, #0f3460); color:white;">
                <i class="bi bi-trophy-fill fs-2 mb-2" style="color:#ffd700;"></i>
                <h5 class="fw-bold mb-0">Pengalaman Organisasi</h5>
                <small class="opacity-75">Aktif dalam berbagai kegiatan</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100" 
                 style="background: linear-gradient(135deg, #e94560, #533483); color:white;">
                <i class="bi bi-heart-fill fs-2 mb-2" style="color:#fff;"></i>
                <h5 class="fw-bold mb-0">Hobi & Minat</h5>
                <small class="opacity-75">Membaca, coding, dan kreativitas</small>
            </div>
        </div>
    </div>

    <!-- Welcome Alert -->
    <div class="alert alert-info border-0 d-flex align-items-center gap-3 shadow-sm" role="alert"
         style="background: linear-gradient(135deg, rgba(13,202,240,0.15), rgba(15,52,96,0.1)); border-left: 4px solid #0dcaf0 !important;">
        <i class="bi bi-info-circle-fill fs-4 text-info"></i>
        <div>
            <strong>Selamat datang di Personal Homepage saya!</strong><br>
            <small class="text-muted">Gunakan menu di atas untuk menjelajahi halaman About Me, Contact, dan My Studies.</small>
        </div>
    </div>
</div>
