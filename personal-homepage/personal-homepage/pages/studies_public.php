<?php
// pages/studies_public.php - tampilan publik riwayat studi
$db = getDB();
$studies = $db->query("SELECT s.*, l.nama as level_nama 
                        FROM studies s 
                        LEFT JOIN level l ON s.ilevel = l.id 
                        ORDER BY s.tahun_lulus ASC");
?>
<div class="mb-4">
    <h4 class="fw-bold mb-3" style="color:#0f3460;">
        <i class="bi bi-mortarboard-fill me-2"></i>My Studies
    </h4>
    <p class="text-muted mb-4">Riwayat perjalanan pendidikan saya dari awal hingga sekarang.</p>

    <?php if ($studies->num_rows > 0): ?>
        <div class="row g-3">
            <?php while ($row = $studies->fetch_assoc()):
                $levelColors = [
                    'TK' => ['bg' => '#ff6b6b', 'icon' => 'bi-emoji-smile'],
                    'SD' => ['bg' => '#ffd93d', 'icon' => 'bi-pencil-fill'],
                    'SMP' => ['bg' => '#6bcb77', 'icon' => 'bi-book-fill'],
                    'SMA' => ['bg' => '#4d96ff', 'icon' => 'bi-journal-text'],
                    'Perguruan Tinggi' => ['bg' => '#0f3460', 'icon' => 'bi-mortarboard-fill'],
                ];
                $lvColor = $levelColors[$row['level_nama']] ?? ['bg' => '#533483', 'icon' => 'bi-school'];
            ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" 
                     style="border-left: 4px solid <?= $lvColor['bg'] ?> !important;">
                    <div class="card-body p-0">
                        <div class="row g-0 h-100">
                            <?php if ($row['foto_sekolah']): ?>
                            <div class="col-4">
                                <img src="uploads/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                     class="img-fluid h-100"
                                     style="object-fit:cover; min-height:120px; border-radius: 0 0 0 4px;"
                                     alt="foto sekolah">
                            </div>
                            <div class="col-8 p-3">
                            <?php else: ?>
                            <div class="col-12 p-3">
                            <?php endif; ?>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge rounded-pill text-white" 
                                          style="background:<?= $lvColor['bg'] ?>; font-size:0.72rem;">
                                        <i class="<?= $lvColor['icon'] ?> me-1"></i>
                                        <?= htmlspecialchars($row['level_nama'] ?? 'Lainnya') ?>
                                    </span>
                                    <?php if ($row['tahun_lulus']): ?>
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-calendar me-1"></i><?= $row['tahun_lulus'] ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['nama']) ?></h6>
                                <?php if ($row['keterangan']): ?>
                                    <small class="text-muted"><?= htmlspecialchars($row['keterangan']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
            <p class="text-muted">Belum ada data riwayat studi.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=studies" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Data Studi
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="mt-3">
            <a href="index.php?page=studies" class="btn btn-sm text-white" style="background:#0f3460;">
                <i class="bi bi-gear-fill me-1"></i>Kelola Data Studi
            </a>
        </div>
    <?php endif; ?>
</div>
