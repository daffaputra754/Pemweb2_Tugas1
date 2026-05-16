<?php
// header.php - 12 grid, Bootstrap Carousel
?>
<!-- Header: 12 grid dengan Bootstrap Carousel -->
<div class="col-12 p-0">
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="carousel-bg" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); height:320px; display:flex; align-items:center; justify-content:center;">
                    <div class="text-center text-white px-4">
                        <h1 class="display-4 fw-bold">Selamat Datang</h1>
                        <p class="lead">di Personal Homepage Saya</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background: linear-gradient(135deg, #0f3460 0%, #533483 50%, #e94560 100%); height:320px; display:flex; align-items:center; justify-content:center;">
                    <div class="text-center text-white px-4">
                        <h1 class="display-4 fw-bold">Tentang Saya</h1>
                        <p class="lead">Pelajar yang bersemangat & kreatif</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="carousel-bg" style="background: linear-gradient(135deg, #533483 0%, #1a1a2e 50%, #e94560 100%); height:320px; display:flex; align-items:center; justify-content:center;">
                    <div class="text-center text-white px-4">
                        <h1 class="display-4 fw-bold">Riwayat Studi</h1>
                        <p class="lead">Perjalanan pendidikan saya</p>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
