<?php
// pages/level.php - CRUD Level (TK, SD, dst)
if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock-fill me-2"></i>Anda harus login terlebih dahulu!</div>';
    echo '<a href="index.php?page=login" class="btn btn-primary">Login Sekarang</a>';
    return;
}

$db = getDB();
$msg = '';

// Handle actions
$action_type = $_GET['act'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action_type === 'add') {
        $nama = $db->real_escape_string(trim($_POST['nama']));
        if ($nama) {
            $db->query("INSERT INTO level (nama) VALUES ('$nama')");
            $msg = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Level berhasil ditambahkan!</div>';
        }
    } elseif ($action_type === 'edit') {
        $id = (int)$_POST['id'];
        $nama = $db->real_escape_string(trim($_POST['nama']));
        if ($id && $nama) {
            $db->query("UPDATE level SET nama='$nama' WHERE id=$id");
            $msg = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Level berhasil diupdate!</div>';
        }
    }
    header("Location: index.php?page=level&msg=1");
    exit;
}

if ($action_type === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $db->query("DELETE FROM level WHERE id=$id");
    header("Location: index.php?page=level&deleted=1");
    exit;
}

if (isset($_GET['msg'])) $msg = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Data berhasil disimpan!</div>';
if (isset($_GET['deleted'])) $msg = '<div class="alert alert-warning"><i class="bi bi-trash me-2"></i>Data berhasil dihapus!</div>';

// Edit mode
$editData = null;
if ($action_type === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = $db->query("SELECT * FROM level WHERE id=$id");
    $editData = $res->fetch_assoc();
}

$levels = $db->query("SELECT * FROM level ORDER BY id ASC");
?>

<div class="mb-4">
    <h4 class="fw-bold mb-3" style="color:#0f3460;">
        <i class="bi bi-layers me-2"></i>Kelola Level Pendidikan
    </h4>

    <?= $msg ?>

    <div class="row g-4">
        <!-- Form Add/Edit -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header text-white fw-bold" 
                     style="background: <?= $editData ? '#533483' : '#0f3460' ?>;">
                    <i class="bi bi-<?= $editData ? 'pencil-square' : 'plus-circle-fill' ?> me-2"></i>
                    <?= $editData ? 'Edit Level' : 'Tambah Level Baru' ?>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="index.php?page=level&act=<?= $editData ? 'edit' : 'add' ?>">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-tag me-1"></i>Nama Level
                            </label>
                            <input type="text" name="nama" class="form-control" 
                                   value="<?= htmlspecialchars($editData['nama'] ?? '') ?>"
                                   placeholder="Contoh: TK, SD, SMP, SMA, Perguruan Tinggi" required>
                            <div class="form-text">Isi nama level pendidikan</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white" 
                                    style="background:<?= $editData ? '#533483' : '#0f3460' ?>;">
                                <i class="bi bi-<?= $editData ? 'save' : 'plus-circle' ?> me-1"></i>
                                <?= $editData ? 'Update' : 'Tambah' ?>
                            </button>
                            <?php if ($editData): ?>
                                <a href="index.php?page=level" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Batal
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table List -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header text-white fw-bold" style="background:#1a1a2e;">
                    <i class="bi bi-table me-2"></i>Daftar Level (<?= $levels->num_rows ?> data)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background:#f8f9fa;">
                                <tr>
                                    <th class="ps-3" style="width:60px;">ID</th>
                                    <th>Nama Level</th>
                                    <th class="text-center" style="width:120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($levels->num_rows > 0): ?>
                                    <?php while ($row = $levels->fetch_assoc()): ?>
                                    <tr <?= ($editData && $editData['id'] == $row['id']) ? 'class="table-warning"' : '' ?>>
                                        <td class="ps-3">
                                            <span class="badge rounded-pill" style="background:#0f3460;"><?= $row['id'] ?></span>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="text-center">
                                            <a href="index.php?page=level&act=edit&id=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-warning me-1" title="Edit">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <a href="index.php?page=level&act=delete&id=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Yakin hapus level <?= htmlspecialchars($row['nama']) ?>?')"
                                               title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Belum ada data level
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
