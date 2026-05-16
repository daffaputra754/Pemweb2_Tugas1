<?php
// menu.php - 12 grid, Bootstrap Navbar
// Requires session_start() from config.php
?>
<!-- Menu: 12 grid dengan Bootstrap Navbar -->
<div class="col-12 p-0">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #0f3460;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-person-circle me-1"></i> MyPage
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active fw-bold' : '' ?>" 
                           href="index.php?page=home">
                            <i class="bi bi-house-fill me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='about') ? 'active fw-bold' : '' ?>" 
                           href="index.php?page=about">
                            <i class="bi bi-person-fill me-1"></i>About Me
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'active fw-bold' : '' ?>" 
                           href="index.php?page=contact">
                            <i class="bi bi-envelope-fill me-1"></i>Contact Me
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (isset($_GET['page']) && strpos($_GET['page'],'studies')!==false || (isset($_GET['page']) && strpos($_GET['page'],'level')!==false)) ? 'active fw-bold' : '' ?>" 
                           href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-book-fill me-1"></i>My Studies
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="index.php?page=level">
                                    <i class="bi bi-layers me-1"></i>Level (TK, SD, dst)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?page=studies">
                                    <i class="bi bi-mortarboard me-1"></i>Studies
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=studies_public">
                            <i class="bi bi-book-fill me-1"></i>My Studies
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- Login / User Info -->
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-check-fill me-1"></i>
                            <?= htmlspecialchars($_SESSION['username']) ?>
                            <span class="badge bg-info ms-1" style="font-size:0.65rem;"><?= htmlspecialchars($_SESSION['role']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Login sebagai <?= htmlspecialchars($_SESSION['username']) ?></h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="index.php?action=logout">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='login') ? 'active fw-bold' : '' ?>" 
                           href="index.php?page=login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</div>
