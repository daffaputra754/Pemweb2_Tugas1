laragon<?php
require_once 'config.php';

// =====================
// Handle Actions (Login/Logout)
// =====================
$action = $_GET['action'] ?? '';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $username = $db->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    $res = $db->query("SELECT * FROM users WHERE username='$username' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php?page=home");
            exit;
        }
    }
    header("Location: index.php?page=login&error=1");
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header("Location: index.php?page=home");
    exit;
}

// =====================
// Current Page
// =====================
$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'about', 'contact', 'login', 'level', 'studies', 'studies_public'];
if (!in_array($page, $allowedPages)) $page = 'home';

// Redirect login page if already logged in
if ($page === 'login' && isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Homepage</title>

    <!-- Bootstrap 5 CSS (Bootswatch Darkly theme) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/darkly/bootstrap.min.css">
    <!-- Override some Darkly colors for cleaner look -->
    <style>
        body { background-color: #f0f2f5; }
        .main-wrapper { background-color: #f0f2f5; }
        .card { background-color: #ffffff !important; color: #212529 !important; }
        .card-header { border-bottom: none; }
        .table { color: #212529 !important; }
        .table-hover tbody tr:hover { background-color: rgba(15,52,96,0.05) !important; }
        .accordion-body { color: #212529; }
        .accordion-button:not(.collapsed) { box-shadow: none; }
        .form-control, .form-select { background-color: #fff !important; color: #212529 !important; border-color: #dee2e6 !important; }
        .form-control:focus, .form-select:focus { border-color: #0f3460 !important; box-shadow: 0 0 0 0.2rem rgba(15,52,96,0.15) !important; }
        .alert { color: inherit; }
        .alert-success { background-color: #d1e7dd !important; color: #0f5132 !important; border-color: #badbcc !important; }
        .alert-danger  { background-color: #f8d7da !important; color: #842029 !important; border-color: #f5c2c7 !important; }
        .alert-warning { background-color: #fff3cd !important; color: #664d03 !important; border-color: #ffecb5 !important; }
        .alert-info    { background-color: #cff4fc !important; color: #055160 !important; border-color: #b6effb !important; }
        .list-group-item { background-color: #fff !important; color: #212529 !important; border-color: rgba(0,0,0,.1) !important; }
        .list-group-item:hover { background-color: #f8f9fa !important; }
        .list-group-item.active { color: #fff !important; }
        .dropdown-menu { background-color: #fff !important; }
        .dropdown-item { color: #212529 !important; }
        .dropdown-item:hover { background-color: #f8f9fa !important; }
        .dropdown-item.text-danger { color: #dc3545 !important; }
        .form-label { color: #212529; }
        .form-text { color: #6c757d; }
        code { color: #e94560; background: #f8f9fa; padding: 2px 5px; border-radius: 3px; }
        .progress { background-color: #e9ecef; }
        h4, h5, h6 { color: #212529; }
        small.text-muted { color: #6c757d !important; }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
    </style>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="main-wrapper min-vh-100 d-flex flex-column">
    <div class="container-fluid p-0">
        <div class="row g-0">

            <!-- HEADER (12 grid) -->
            <?php include 'header.php'; ?>

            <!-- MENU (12 grid) -->
            <?php include 'menu.php'; ?>

            <!-- CONTENT AREA -->
            <div class="col-12">
                <div class="container-fluid py-4 px-3 px-md-4">
                    <div class="row g-0">

                        <!-- SIDEBAR (3 grid) -->
                        <?php include 'sidebar.php'; ?>

                        <!-- MAIN (9 grid) -->
                        <div class="col-lg-9 col-md-8 ps-md-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <?php
                                    $pageFile = "pages/{$page}.php";
                                    if (file_exists($pageFile)) {
                                        include $pageFile;
                                    } else {
                                        echo '<div class="alert alert-danger">Halaman tidak ditemukan.</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- FOOTER (12 grid) -->
            <?php include 'footer.php'; ?>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
