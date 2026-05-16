<?php
// sidebar.php - 3 grid, Bootstrap List Group
?>
<!-- Sidebar: 3 grid dengan Bootstrap List Group -->
<div class="col-lg-3 col-md-4 mb-3">
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header text-white fw-bold" style="background:#0f3460;">
            <i class="bi bi-grid-fill me-1"></i> Navigasi
        </div>
        <div class="list-group list-group-flush">
            <a href="index.php?page=home" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active' : '' ?>"
               style="<?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'background:#0f3460; color:#fff; border-color:#0f3460;' : '' ?>">
                <i class="bi bi-house-fill"></i> Home
            </a>
            <a href="index.php?page=about" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (isset($_GET['page']) && $_GET['page']=='about') ? 'active' : '' ?>"
               style="<?= (isset($_GET['page']) && $_GET['page']=='about') ? 'background:#0f3460; color:#fff; border-color:#0f3460;' : '' ?>">
                <i class="bi bi-person-fill"></i> About Me
            </a>
            <a href="index.php?page=contact" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'active' : '' ?>"
               style="<?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'background:#0f3460; color:#fff; border-color:#0f3460;' : '' ?>">
                <i class="bi bi-envelope-fill"></i> Contact Me
            </a>
            <a href="index.php?page=studies_public" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (isset($_GET['page']) && $_GET['page']=='studies_public') ? 'active' : '' ?>"
               style="<?= (isset($_GET['page']) && $_GET['page']=='studies_public') ? 'background:#0f3460; color:#fff; border-color:#0f3460;' : '' ?>">
                <i class="bi bi-book-fill"></i> My Studies
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header text-white fw-bold" style="background:#533483;">
            <i class="bi bi-shield-lock-fill me-1"></i> Admin Menu
        </div>
        <div class="list-group list-group-flush">
            <a href="index.php?page=level" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (isset($_GET['page']) && $_GET['page']=='level') ? 'active' : '' ?>"
               style="<?= (isset($_GET['page']) && $_GET['page']=='level') ? 'background:#533483; color:#fff; border-color:#533483;' : '' ?>">
                <i class="bi bi-layers"></i> Kelola Level
            </a>
            <a href="index.php?page=studies" 
               class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?= (isset($_GET['page']) && $_GET['page']=='studies') ? 'active' : '' ?>"
               style="<?= (isset($_GET['page']) && $_GET['page']=='studies') ? 'background:#533483; color:#fff; border-color:#533483;' : '' ?>">
                <i class="bi bi-mortarboard"></i> Kelola Studies
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold" style="background:#e94560;">
            <i class="bi bi-info-circle-fill me-1"></i> Info
        </div>
        <div class="card-body p-3">
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d F Y') ?>
            </small>
            <hr class="my-2">
            <small class="text-muted">
                <i class="bi bi-clock me-1"></i>
                <span id="liveClock"></span>
            </small>
        </div>
    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID');
}
updateClock();
setInterval(updateClock, 1000);
</script>
