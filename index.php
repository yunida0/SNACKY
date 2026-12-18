<?php
include "koneksi.php";

//nomor WhatsApp untuk kontak di footer (format 62...)
$no_wa = "6285879188491";

//varian rasa default, dan varian khusus berdasarkan kata di nama produk
$varian_default = ["Original", "Balado", "Keju", "Pedas Manis", "BBQ"];
$varian_manis = ["Original", "Green Tea", "Coklat", "Strawberry", "Tiramisu"];
$varian_khusus = [
  "pisang" => $varian_manis,
  "nangka" => $varian_manis,
];

function ambil_varian($nama, $varian_khusus, $varian_default)
{
  foreach ($varian_khusus as $kata => $daftar) {
    if (stripos($nama, $kata) !== false) {
      return $daftar;
    }
  }
  return $varian_default;
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SNACKY | Toko Keripik Renyah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="img/logo.png" />
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <!-- NAVBAR START -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
        <img src="img/logo.png" width="34" alt="logo"> <span>SNACK<span class="text-brand">Y</span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#product">Product</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#aboutme">About Me</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <button id="btnTheme" type="button" class="btn btn-outline-secondary btn-sm" title="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- NAVBAR END -->

  <!-- HERO START -->
  <section id="hero" class="text-center bg-brand-subtle p-5 text-sm-start">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center gap-4">
        <img src="img/banner.jpg" class="img-fluid rounded-4 shadow hero-img mb-4 mb-sm-0" width="320" alt="Keripik SNACKY" />
        <div>
          <h1 class="fw-bold display-4">Renyah, Gurih, Bikin Nagih!</h1>
          <h4 class="lead display-6">
            Aneka keripik pisang, singkong, tempe, kentang, nangka, jamur, dan usus, dibuat fresh setiap hari.
          </h4>
          <a href="#product" class="btn btn-brand btn-lg rounded-pill px-4 my-3">
            <i class="bi bi-bag-heart"></i> Lihat Produk
          </a>
          <h6>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </h6>
        </div>
      </div>
    </div>
  </section>
  <!-- HERO END -->

  <!-- PRODUCT START (data dari tabel product) -->
  <section id="product" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Product</h1>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM product ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
        ?>
          <div class="col">
            <div class="card h-100 product-card border-0 shadow-sm">
              <?php if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) { ?>
                <img src="img/<?= e($row["gambar"]) ?>" class="card-img-top" alt="<?= e($row["nama"]) ?>" />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title fw-bold mb-2"><?= e($row["nama"]) ?></h5>
                <!-- deskripsi produk: harga & berat/type -->
                <p class="harga mb-1"><?= rupiah($row["harga"]) ?></p>
                <p class="card-text text-body-secondary small mb-0">
                  <i class="bi bi-box-seam"></i> <?= e($row["berat"]) ?>
                </p>
              </div>
              <div class="card-footer bg-transparent border-0 pb-3">
                <p class="small mb-2">
                  <?= e($row["nama"]) ?> tersedia dalam berbagai varian rasa:
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-1">
                  <?php foreach (ambil_varian($row["nama"], $varian_khusus, $varian_default) as $rasa) { ?>
                    <span class="badge rounded-pill bg-brand"><?= e($rasa) ?></span>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>
  <!-- PRODUCT END -->

  <!-- GALLERY START (data dari tabel gallery, hanya gambar tanpa harga) -->
  <section id="gallery" class="bg-brand-subtle text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Gallery</h1>
      <div id="carouselGallery" class="carousel slide gallery-carousel mx-auto" data-bs-ride="carousel">
        <div class="carousel-inner rounded-4 shadow">
          <?php
          $sql2 = "SELECT * FROM gallery ORDER BY tanggal DESC";
          $hasil2 = $conn->query($sql2);

          $no2 = 1;
          while ($row2 = $hasil2->fetch_assoc()) {
          ?>
            <!-- hanya foto pertama yang "active" -->
            <div class="carousel-item <?= ($no2 == 1) ? 'active' : '' ?>">
              <img src="img/<?= e($row2['gambar']) ?>" class="d-block w-100" alt="Gallery <?= $no2 ?>" />
            </div>
          <?php
            $no2++;
          }
          ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselGallery" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselGallery" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>
  <!-- GALLERY END -->

  <!-- ABOUT ME START (anggota kelompok) -->
  <section id="aboutme" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-1">About Me</h1>
      <p class="text-body-secondary pb-3">Kelompok 3 &bull; Program Studi Teknik Informatika &bull;
        <a href="https://dinus.ac.id/" target="_blank" class="text-reset">Universitas Dian Nuswantoro</a>
      </p>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $anggota = [
          ["nama" => "Yunida Aulia Khoirun Nisa", "nim" => "A11.2025.16194", "foto" => "img/yunida.jpg"],
          ["nama" => "Miftachul Jannah Wigno Febriyani", "nim" => "A11.2025.16168", "foto" => "img/miftachul.jpg", "posisi" => "center 15%"],
          ["nama" => "Rahmawati", "nim" => "A11.2025.16592", "foto" => "img/rahmawati.jpg", "posisi" => "center 30%"],
        ];
        foreach ($anggota as $a) {
          //ambil huruf depan nama untuk avatar
          $kata = explode(" ", $a["nama"]);
          $inisial = strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
        ?>
          <div class="col">
            <div class="card h-100 border-0 shadow-sm member-card p-4">
              <?php if (!empty($a["foto"])) { ?>
                <img src="<?= e($a["foto"]) ?>" alt="<?= e($a["nama"]) ?>" class="avatar avatar-img mx-auto mb-3"<?= !empty($a["posisi"]) ? ' style="object-position: ' . e($a["posisi"]) . '"' : '' ?>>
              <?php } else { ?>
                <div class="avatar mx-auto mb-3"><?= $inisial ?></div>
              <?php } ?>
              <h5 class="fw-bold mb-1"><?= e($a["nama"]) ?></h5>
              <p class="text-body-secondary mb-0"><?= e($a["nim"]) ?></p>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <!-- ABOUT ME END -->

  <!-- FOOTER START -->
  <footer class="text-center p-5 bg-brand-subtle">
    <div>
      <a href="https://www.instagram.com/" target="_blank" class="text-dark" aria-label="Instagram"><i class="h2 bi bi-instagram p-2"></i></a>
      <a href="https://twitter.com/" target="_blank" class="text-dark" aria-label="Twitter"><i class="h2 bi bi-twitter p-2"></i></a>
      <a href="https://wa.me/<?= $no_wa ?>" target="_blank" class="text-dark" aria-label="WhatsApp"><i class="h2 bi bi-whatsapp p-2"></i></a>
    </div>
    <div>
      <p class="mb-0">SNACKY &mdash; Kelompok 3 &copy; 2026</p>
    </div>
  </footer>
  <!-- FOOTER END -->

  <!-- BACK TO TOP START -->
  <button id="backToTop" class="btn btn-brand rounded-circle position-fixed bottom-0 end-0 m-3 d-none" title="Back to Top">
    <i class="bi bi-arrow-up"></i>
  </button>
  <!-- BACK TO TOP END -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
</body>

</html>
