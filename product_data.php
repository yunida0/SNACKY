<?php
session_start();
include "koneksi.php";

//hanya admin yang sudah login yang boleh melihat data
if (!isset($_SESSION['username'])) {
    die("Silakan login terlebih dahulu.");
}

$hlm = (isset($_POST['hlm'])) ? max(1, (int) $_POST['hlm']) : 1;
$limit = 3;
$limit_start = ($hlm - 1) * $limit;
$no = $limit_start + 1;

//kata kunci pencarian dari AJAX (kalau kosong = tampilkan semua)
$keyword = (isset($_POST['keyword'])) ? trim($_POST['keyword']) : '';
$cari = "%" . $keyword . "%";

$stmt = $conn->prepare("SELECT * FROM product
                        WHERE nama LIKE ? OR berat LIKE ?
                        ORDER BY tanggal DESC
                        LIMIT $limit_start, $limit");
$stmt->bind_param("ss", $cari, $cari);
$stmt->execute();
$hasil = $stmt->get_result();
?>
<table class="table table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th class="w-25">Nama Product</th>
            <th class="w-25">Harga</th>
            <th class="w-25">Berat / Type</th>
            <th class="w-25">Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($hasil->num_rows == 0) {
            echo '<tr><td colspan="6" class="text-center text-body-secondary py-4">Product "' . e($keyword) . '" tidak ditemukan</td></tr>';
        }
        while ($row = $hasil->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <strong><?= e($row["nama"]) ?></strong>
                    <br><small class="text-body-secondary">pada : <?= $row["tanggal"] ?></small>
                    <br><small class="text-body-secondary">oleh : <?= e($row["username"]) ?></small>
                </td>
                <td><?= rupiah($row["harga"]) ?></td>
                <td><?= e($row["berat"]) ?></td>
                <td>
                    <?php
                    if ($row["gambar"] != '') {
                        if (file_exists('img/' . $row["gambar"])) {
                    ?>
                            <img src="img/<?= e($row["gambar"]) ?>" width="100" class="rounded">
                    <?php
                        }
                    }
                    ?>
                </td>
                <td class="text-nowrap">
                    <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
                    <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>

                    <!-- Awal Modal Edit -->
                    <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Product</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="post" action="" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Product</label>
                                            <input type="text" class="form-control" name="nama" placeholder="Contoh: Keripik Pisang" value="<?= e($row["nama"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Harga (Rp)</label>
                                            <input type="number" class="form-control" name="harga" min="0" step="500" value="<?= (int) $row["harga"] ?>" required>
                                        </div>
                                        <!-- bagian "isi" diganti jadi Berat / Type -->
                                        <div class="mb-3">
                                            <label class="form-label">Berat / Type</label>
                                            <input type="text" class="form-control" name="berat" placeholder="Contoh: 250 gr / Original" value="<?= e($row["berat"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Ganti Gambar</label>
                                            <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Gambar Lama</label>
                                            <?php
                                            if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) {
                                            ?>
                                                <br><img src="img/<?= e($row["gambar"]) ?>" width="100" class="rounded">
                                            <?php
                                            } else {
                                                echo "Tidak Ada";
                                            }
                                            ?>
                                            <input type="hidden" name="gambar_lama" value="<?= e($row["gambar"]) ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Modal Edit -->

                    <!-- Awal Modal Hapus -->
                    <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Konfirmasi Hapus Product</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="post" action="">
                                    <div class="modal-body">
                                        <label class="form-label text-wrap">Yakin akan menghapus product "<strong><?= e($row["nama"]) ?></strong>"?</label>
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        <input type="hidden" name="gambar" value="<?= e($row["gambar"]) ?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                        <input type="submit" value="hapus" name="hapus" class="btn btn-danger">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Modal Hapus -->
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<?php
$stmt1 = $conn->prepare("SELECT * FROM product WHERE nama LIKE ? OR berat LIKE ?");
$stmt1->bind_param("ss", $cari, $cari);
$stmt1->execute();
$total_records = $stmt1->get_result()->num_rows;
?>
<p>Total product : <?php echo $total_records; ?>
    <?php if ($keyword != '') { ?>
        <span class="text-body-secondary">(hasil pencarian "<?= e($keyword) ?>")</span>
    <?php } ?>
</p>
<nav class="mb-2">
    <ul class="pagination justify-content-end">
        <?php
        $jumlah_page = max(1, ceil($total_records / $limit));
        $jumlah_number = 1; //jumlah halaman ke kanan dan kiri dari halaman yang aktif
        $start_number = ($hlm > $jumlah_number) ? $hlm - $jumlah_number : 1;
        $end_number = ($hlm < ($jumlah_page - $jumlah_number)) ? $hlm + $jumlah_number : $jumlah_page;

        if ($hlm == 1) {
            echo '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
            echo '<li class="page-item disabled"><a class="page-link" href="#"><span aria-hidden="true">&laquo;</span></a></li>';
        } else {
            $link_prev = ($hlm > 1) ? $hlm - 1 : 1;
            echo '<li class="page-item halaman" id="1"><a class="page-link" href="#">First</a></li>';
            echo '<li class="page-item halaman" id="' . $link_prev . '"><a class="page-link" href="#"><span aria-hidden="true">&laquo;</span></a></li>';
        }

        for ($i = $start_number; $i <= $end_number; $i++) {
            $link_active = ($hlm == $i) ? ' active' : '';
            echo '<li class="page-item halaman ' . $link_active . '" id="' . $i . '"><a class="page-link" href="#">' . $i . '</a></li>';
        }

        if ($hlm == $jumlah_page) {
            echo '<li class="page-item disabled"><a class="page-link" href="#"><span aria-hidden="true">&raquo;</span></a></li>';
            echo '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
        } else {
            $link_next = ($hlm < $jumlah_page) ? $hlm + 1 : $jumlah_page;
            echo '<li class="page-item halaman" id="' . $link_next . '"><a class="page-link" href="#"><span aria-hidden="true">&raquo;</span></a></li>';
            echo '<li class="page-item halaman" id="' . $jumlah_page . '"><a class="page-link" href="#">Last</a></li>';
        }
        ?>
    </ul>
</nav>
