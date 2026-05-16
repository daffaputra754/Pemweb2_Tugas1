<?php
// pages/studies.php - CRUD Studies (requires login)
if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock-fill me-2"></i>Anda harus login terlebih dahulu!</div>';
    echo '<a href="index.php?page=login" class="btn btn-primary">Login Sekarang</a>';
    return;
}

$db = getDB();
$msg = '';
$action_type = $_GET['act'] ?? '';

// Upload directory
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $db->real_escape_string(trim($_POST['nama']));
    $ilevel = (int)$_POST['ilevel'];
    $keterangan = $db->real_escape_string(trim($_POST['keterangan']));
    $tahun_lulus = (int)$_POST['tahun_lulus'];
    $foto_sekolah = '';

    // Handle file upload
    if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowedExts)) {
            $newName = 'school_' . time() . '_' . rand(100,999) . '.' . $ext;
            move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $uploadDir . $newName);
            $foto_sekolah = $newName;
        }
    }

    if ($action_type === 'add') {
        $db->query("INSERT INTO studies (nama, ilevel, keterangan, tahun_lulus, foto_sekolah)
                    VALUES ('$nama', " . ($ilevel ?: 'NULL') . ", '$keterangan', " . ($tahun_lulus ?: 'NULL') . ", '$foto_sekolah')");
        header("Location: index.php?page=studies&msg=added");
    } elseif ($action_type === 'edit') {
        $id = (int)$_POST['id'];
        $existingFoto = $db->real_escape_string($_POST['existing_foto'] ?? '');
        if (!$foto_sekolah) $foto_sekolah = $existingFoto;
        $db->query("UPDATE studies SET nama='$nama', ilevel=" . ($ilevel ?: 'NULL') . 
                   ", keterangan='$keterangan', tahun_lulus=" . ($tahun_lulus ?: 'NULL') . 
                   ", foto_sekolah='$foto_sekolah' WHERE id=$id");
        header("Location: index.php?page=studies&msg=edited");
    }
    exit;
}

if ($action_type === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $db->query("DELETE FROM studies WHERE id=$id");
    header("Location: index.php?page=studies&msg=deleted");
    exit;
}

if (isset($_GET['msg'])) {
    $msgs = [
        'added'   => '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Data studi berhasil ditambahkan!</div>',
        'edited'  => '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Data studi berhasil diupdate!</div>',
        'deleted' => '<div class="alert alert-warning"><i class="bi bi-trash me-2"></i>Data studi berhasil dihapus!</div>',
    ];
    $msg = $msgs[$_GET['msg']] ?? '';
}

// Edit mode
$editData = null;
if ($action_type === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = $db->query("SELECT * FROM studies WHERE id=$id");
    $editData = $res->fetch_assoc();
}

$levels = $db->query("SELECT * FROM level ORDER BY id ASC");
$studiesAll = $db->query("SELECT s.*, l.nama as level_nama FROM studies s LEFT JOIN level l ON s.ilevel=l.id ORDER BY s.tahun_lulus ASC");
?>

<div class="mb-4">
    <h4 class="fw-bold mb-3" style="color:#0f3460;">
        <i class="bi bi-mortarboard-fill me-2"></i>Kelola Riwayat Studi
    </h4>
    <?= $msg ?>

    <!-- Form -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header text-white fw-bold" 
             style="background: <?= $editData ? '#533483' : '#0f3460' ?>;">
            <i class="bi bi-<?= $editData ? 'pencil-square' : 'plus-circle-fill' ?> me-2"></i>
            <?= $editData ? 'Edit Data Studi' : 'Tambah Data Studi Baru' ?>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="index.php?page=studies&act=<?= $editData ? 'edit' : 'add' ?>" enctype="multipart/form-data">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <input type="hidden" name="existing_foto" value="<?= $editData['foto_sekolah'] ?>">
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-building me-1"></i>Nama Sekolah / Instansi
                        </label>
                        <input type="text" name="nama" class="form-control" required
                               value="<?= htmlspecialchars($editData['nama'] ?? '') ?>"
                               placeholder="Contoh: SDN 01 Jaksel">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-layers me-1"></i>Level Pendidikan
                        </label>
                        <select name="ilevel" class="form-select">
                            <option value="">-- Pilih Level --</option>
                            <?php
                            $levels->data_seek(0);
                            while ($lv = $levels->fetch_assoc()): ?>
                                <option value="<?= $lv['id'] ?>"
                                    <?= (isset($editData) && $editData['ilevel'] == $lv['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lv['nama']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar me-1"></i>Tahun Lulus
                        </label>
                        <input type="number" name="tahun_lulus" class="form-control"
                               min="1990" max="<?= date('Y') + 10 ?>"
                               value="<?= $editData['tahun_lulus'] ?? '' ?>"
                               placeholder="<?= date('Y') ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph me-1"></i>Keterangan
                        </label>
                        <textarea name="keterangan" class="form-control" rows="3"
                                  placeholder="Deskripsi singkat tentang sekolah/jurusan..."><?= htmlspecialchars($editData['keterangan'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-image me-1"></i>Foto Sekolah
                        </label>
                        <?php if (!empty($editData['foto_sekolah'])): ?>
                            <div class="mb-2">
                                <img src="uploads/<?= htmlspecialchars($editData['foto_sekolah']) ?>" 
                                     style="height:60px; border-radius:6px; object-fit:cover;" 
                                     alt="Foto saat ini">
                                <small class="d-block text-muted">Foto saat ini</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF (opsional)</div>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn text-white"
                            style="background:<?= $editData ? '#533483' : '#0f3460' ?>;">
                        <i class="bi bi-<?= $editData ? 'save' : 'plus-circle' ?> me-1"></i>
                        <?= $editData ? 'Update Data' : 'Simpan Data' ?>
                    </button>
                    <?php if ($editData): ?>
                        <a href="index.php?page=studies" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header text-white fw-bold" style="background:#1a1a2e;">
            <i class="bi bi-table me-2"></i>Daftar Riwayat Studi (<?= $studiesAll->num_rows ?> data)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Foto</th>
                            <th>Nama Sekolah</th>
                            <th>Level</th>
                            <th>Tahun Lulus</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($studiesAll->num_rows > 0):
                            $no = 1;
                            while ($row = $studiesAll->fetch_assoc()): ?>
                            <tr <?= ($editData && $editData['id'] == $row['id']) ? 'class="table-warning"' : '' ?>>
                                <td class="ps-3">
                                    <span class="badge" style="background:#0f3460;"><?= $no++ ?></span>
                                </td>
                                <td>
                                    <?php if ($row['foto_sekolah']): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                             style="width:50px; height:40px; object-fit:cover; border-radius:6px;"
                                             alt="foto">
                                    <?php else: ?>
                                        <div style="width:50px; height:40px; background:#e9ecef; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td>
                                    <span class="badge rounded-pill" style="background:#533483;">
                                        <?= htmlspecialchars($row['level_nama'] ?? '-') ?>
                                    </span>
                                </td>
                                <td><?= $row['tahun_lulus'] ?? '-' ?></td>
                                <td>
                                    <small class="text-muted">
                                        <?= mb_strimwidth(htmlspecialchars($row['keterangan'] ?? ''), 0, 60, '...') ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?page=studies&act=edit&id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <a href="index.php?page=studies&act=delete&id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus data <?= htmlspecialchars($row['nama']) ?>?')"
                                       title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data studi
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
