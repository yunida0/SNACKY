<?php
session_start();

include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

//halaman yang boleh dibuka lewat admin.php?page=...
$halaman_valid = ["dashboard", "product", "gallery", "foto", "password"];
$page = (isset($_GET['page']) && in_array($_GET['page'], $halaman_valid)) ? $_GET['page'] : "dashboard";

//foto profil admin untuk di navbar
$stmt = $conn->prepare("SELECT foto FROM user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();
$foto_nav = ($u && $u['foto'] != '' && file_exists('img/' . $u['foto'])) ? $u['foto'] : 'profile.jpg';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SNACKY | Admin</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        #content {
            min-height: 500px;
        }
    </style>
</head>

<body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm sticky-top bg-brand-subtle shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="admin.php">
                <img src="img/logo.png" width="30" alt="logo"> <span>SNACK<span class="text-brand">Y</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-sm-center">
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'dashboard' ? 'active fw-semibold' : '' ?>" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'product' ? 'active fw-semibold' : '' ?>" href="admin.php?page=product">Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'gallery' ? 'active fw-semibold' : '' ?>" href="admin.php?page=gallery">Gallery</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-brand fw-bold d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="img/<?= e($foto_nav) ?>" width="28" height="28" class="rounded-circle" style="object-fit: cover;" alt="foto">
                            <?= e($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="admin.php?page=foto"><i class="bi bi-person-circle"></i> Foto Profil</a></li>
                            <li><a class="dropdown-item" href="admin.php?page=password"><i class="bi bi-key"></i> Ganti Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-sm-2 mt-2 mt-sm-0">
                        <button id="btnTheme" type="button" class="btn btn-outline-secondary btn-sm" title="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-5">
        <div class="container">
            <h4 class="lead display-6 pb-2 border-bottom border-warning-subtle"><?= ucfirst($page) ?></h4>
            <?php include($page . ".php"); ?>
        </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
    <footer class="text-center p-5 bg-brand-subtle">
        <div>
            <a href="https://www.instagram.com/" target="_blank"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://twitter.com/" target="_blank"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/6285879188491" target="_blank"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div>SNACKY &mdash; Kelompok 3 &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="js/main.js"></script>
</body>

</html>
