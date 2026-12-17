<?php
session_start();
//kalau sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SNACKY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body class="login-page">
    <!-- hiasan keripik melayang -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="login-box card border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="row g-0">
                <!-- Kolom kiri: gambar & tagline -->
                <div class="col-md-6 d-none d-md-block login-side">
                    <div class="login-side-overlay p-5 d-flex flex-column justify-content-end h-100 text-white">
                        <span class="badge bg-light text-dark rounded-pill align-self-start mb-3 px-3 py-2">
                            <i class="bi bi-shield-lock-fill text-brand"></i> Area Admin
                        </span>
                        <h2 class="fw-bold">Kelola toko keripikmu dengan mudah.</h2>
                        <p class="mb-0 opacity-75">Tambah produk, atur harga, dan perbarui gallery dalam satu tempat.</p>
                    </div>
                </div>

                <!-- Kolom kanan: form login -->
                <div class="col-md-6 p-4 p-lg-5 bg-body">
                    <div class="text-center mb-4">
                        <img src="img/logo.png" width="64" alt="logo" class="mb-2 logo-bounce" />
                        <h3 class="fw-bold mb-1">Selamat Datang!</h3>
                        <p class="text-body-secondary small">Login ke dashboard <b>SNACK<span class="text-brand">Y</span></b></p>
                    </div>

                    <?php if ($error) { ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small rounded-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i> Username atau password salah!
                        </div>
                    <?php } ?>

                    <form action="proses_login.php" method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" name="username" id="username" class="form-control rounded-4" placeholder="Username" required autofocus>
                            <label for="username"><i class="bi bi-person"></i> Username</label>
                        </div>

                        <div class="form-floating mb-2 position-relative">
                            <input type="password" name="password" id="password" class="form-control rounded-4 pe-5" placeholder="Password" required>
                            <label for="password"><i class="bi bi-lock"></i> Password</label>
                            <button type="button" id="togglePassword" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-body-secondary me-2" aria-label="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <div class="form-check mb-4 small">
                            <input class="form-check-input" type="checkbox" id="ingat">
                            <label class="form-check-label" for="ingat">Ingat saya</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-brand btn-lg rounded-4 fw-semibold">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none small text-body-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
    <script>
        //tombol lihat / sembunyikan password
        const btnToggle = document.getElementById("togglePassword");
        const inputPass = document.getElementById("password");
        btnToggle.addEventListener("click", function() {
            const tampil = inputPass.type === "password";
            inputPass.type = tampil ? "text" : "password";
            this.innerHTML = tampil ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    </script>
</body>

</html>
