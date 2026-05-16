<?php
// pages/about.php - Accordion Bootstrap
?>
<div class="mb-4">
    <h4 class="fw-bold mb-3" style="color:#0f3460;">
        <i class="bi bi-person-fill me-2"></i>About Me
    </h4>

    <div class="accordion shadow-sm" id="aboutAccordion">
        <!-- Hobi -->
        <div class="accordion-item border-0 mb-2 rounded overflow-hidden shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button fw-bold" type="button" 
                        data-bs-toggle="collapse" data-bs-target="#collapseHobi"
                        style="background: linear-gradient(90deg, #0f3460, #1a1a2e); color:white;">
                    <i class="bi bi-controller me-2" style="color:#e94560;"></i>
                    Hobi Saya
                </button>
            </h2>
            <div id="collapseHobi" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
                <div class="accordion-body" style="background:#f8f9fa;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-code-slash fs-2 mb-2" style="color:#0f3460;"></i>
                                <h6 class="fw-bold">Coding</h6>
                                <small class="text-muted">Membuat aplikasi web dan program yang bermanfaat</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-book fs-2 mb-2" style="color:#533483;"></i>
                                <h6 class="fw-bold">Membaca</h6>
                                <small class="text-muted">Gemar membaca buku teknologi dan pengembangan diri</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-music-note-beamed fs-2 mb-2" style="color:#e94560;"></i>
                                <h6 class="fw-bold">Musik</h6>
                                <small class="text-muted">Mendengarkan dan menikmati berbagai genre musik</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-camera fs-2 mb-2" style="color:#198754;"></i>
                                <h6 class="fw-bold">Fotografi</h6>
                                <small class="text-muted">Mengabadikan momen indah dalam kehidupan</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-bicycle fs-2 mb-2" style="color:#fd7e14;"></i>
                                <h6 class="fw-bold">Olahraga</h6>
                                <small class="text-muted">Bersepeda dan Berenang untuk menjaga kesehatan</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 text-center p-3 h-100 shadow-sm">
                                <i class="bi bi-brush fs-2 mb-2" style="color:#6f42c1;"></i>
                                <h6 class="fw-bold">Desain</h6>
                                <small class="text-muted">Membuat desain grafis dan UI yang menarik</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Favorite Menu -->
        <div class="accordion-item border-0 mb-2 rounded overflow-hidden shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseFood"
                        style="background: linear-gradient(90deg, #533483, #1a1a2e); color:white;">
                    <i class="bi bi-egg-fried me-2" style="color:#ffd700;"></i>
                    Favorite Menu (Makanan)
                </button>
            </h2>
            <div id="collapseFood" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                <div class="accordion-body" style="background:#f8f9fa;">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card border-0 text-center p-3 shadow-sm">
                                <div style="font-size:2.5rem;">🍜</div>
                                <h6 class="fw-bold mt-2">Mie Goreng</h6>
                                <span class="badge bg-warning text-dark">⭐ Favorit</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 text-center p-3 shadow-sm">
                                <div style="font-size:2.5rem;">🍚</div>
                                <h6 class="fw-bold mt-2">Nasi Goreng</h6>
                                <span class="badge bg-success">Enak</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 text-center p-3 shadow-sm">
                                <div style="font-size:2.5rem;">🍗</div>
                                <h6 class="fw-bold mt-2">Ayam Bakar</h6>
                                <span class="badge bg-danger">❤️ Suka</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 text-center p-3 shadow-sm">
                                <div style="font-size:2.5rem;">🧋</div>
                                <h6 class="fw-bold mt-2">Boba / Es Teh</h6>
                                <span class="badge bg-info">Minuman</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengalaman Organisasi -->
        <div class="accordion-item border-0 mb-2 rounded overflow-hidden shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseOrganisasi"
                        style="background: linear-gradient(90deg, #e94560, #533483); color:white;">
                    <i class="bi bi-people-fill me-2"></i>
                    Pengalaman Organisasi
                </button>
            </h2>
            <div id="collapseOrganisasi" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                <div class="accordion-body" style="background:#f8f9fa;">
                    <div class="timeline">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1" style="color:#0f3460;">
                                            <i class="bi bi-person-badge me-1"></i>Dokter Kecil SD
                                        </h6>
                                        <p class="text-muted mb-1">Anggota Dokter Kecil periode 2017-2018</p>
                                        <small class="text-muted">Berpartisipasi Membantu teman, menjaga kebersihan, dan berbagi info kesehatan. Sehat dimulai dari diri kita sendiri</small>
                                    </div>
                                    <span class="badge rounded-pill" style="background:#0f3460; white-space:nowrap;">2017-2018</span>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1" style="color:#0f3460;">
                                            <i class="bi bi-building me-1"></i>Pramuka SMP
                                        </h6>
                                        <p class="text-muted mb-1">Anggota Pramuka periode 2020-2022</p>
                                        <small class="text-muted">Berpartisipasi aktif dalam kegiatan kepramukaan, mengikuti latihan rutin, serta bekerja sama dalam kegiatan kelompok</small>
                                    </div>
                                    <span class="badge rounded-pill" style="background:#0f3460; white-space:nowrap;">2020-2022</span>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1" style="color:#e94560;">
                                            <i class="bi bi-award me-1"></i>Himpunan Mahasiswa Padangsidimpuan
                                        </h6>
                                        <p class="text-muted mb-1">Anggota Himpunan Mahasiswa Padangsidimpuan</p>
                                        <small class="text-muted">Aktif sebagai anggota Himpunan Mahasiswa Padangsidimpuan dan berkontribusi dalam berbagai kegiatan serta program kerja himpunan</small>
                                    </div>
                                    <span class="badge rounded-pill" style="background:#e94560; white-space:nowrap;">2025-Sekarang</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
