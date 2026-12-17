<div class="container">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Product
        </button>

        <!-- Fitur pencarian (jQuery AJAX) -->
        <div class="input-group" style="max-width: 360px;">
            <input type="text" id="search" class="form-control" placeholder="Cari nama / berat / type product...">
            <button type="button" id="tombolCari" class="btn btn-outline-secondary"><i class="bi bi-search"></i> Cari</button>
        </div>
    </div>
    <div class="row">
        <div class="table-responsive" id="product_data">

        </div>

        <!-- Awal Modal Tambah-->
        <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Product</label>
                                <input type="text" class="form-control" name="nama" placeholder="Contoh: Keripik Pisang" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" name="harga" min="0" step="500" placeholder="Contoh: 15000" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Berat / Type</label>
                                <input type="text" class="form-control" name="berat" value="250 gr / " placeholder="Contoh: 250 gr / Original" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar</label>
                                <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.gif">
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
        <!-- Akhir Modal Tambah-->
    </div>
</div>

<script>
    $(document).ready(function() {
        load_data();

        //ambil data product lewat AJAX (method POST)
        //hlm = halaman, keyword = kata kunci pencarian
        function load_data(hlm, keyword) {
            $.ajax({
                url: "product_data.php",
                type: "POST",
                data: {
                    hlm: hlm,
                    keyword: keyword
                },
                success: function(data) {
                    $('#product_data').html(data);
                }
            })
        }

        //pencarian: saat tombol Cari diklik
        $("#tombolCari").on("click", function() {
            let keyword = $("#search").val();
            load_data(1, keyword);
        });

        //pencarian: langsung jalan saat mengetik (seperti autocomplete)
        $("#search").on("keyup", function() {
            let keyword = $(this).val();
            load_data(1, keyword);
        });

        //pagination: pindah halaman, kata kunci pencarian tetap dibawa
        $(document).on('click', '.halaman', function(e) {
            e.preventDefault();
            var hlm = $(this).attr("id");
            load_data(hlm, $("#search").val());
        });
    });
</script>

<?php
include "upload_foto.php";

//jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = (int) $_POST['harga'];
    $berat = $_POST['berat'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    //upload gambar
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);

        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=product';
            </script>";
            die;
        }
    }

    if (isset($_POST['id'])) {
        //update data
        $id = $_POST['id'];

        if ($nama_gambar == '') {
            //jika tidak ganti gambar
            $gambar = $_POST['gambar_lama'];
        } else {
            //jika ganti gambar, hapus gambar lama
            if ($_POST['gambar_lama'] != '' && file_exists("img/" . $_POST['gambar_lama'])) {
                unlink("img/" . $_POST['gambar_lama']);
            }
        }

        $stmt = $conn->prepare("UPDATE product
                                SET
                                nama = ?,
                                harga = ?,
                                berat = ?,
                                gambar = ?,
                                tanggal = ?,
                                username = ?
                                WHERE id = ?");

        $stmt->bind_param("sissssi", $nama, $harga, $berat, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
    } else {
        //insert data
        $stmt = $conn->prepare("INSERT INTO product (nama, harga, berat, gambar, tanggal, username)
                                VALUES (?,?,?,?,?,?)");

        $stmt->bind_param("sissss", $nama, $harga, $berat, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=product';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=product';
        </script>";
    }
    $stmt->close();
    $conn->close();
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar != '' && file_exists("img/" . $gambar)) {
        //hapus file gambar
        unlink("img/" . $gambar);
    }

    //hapus data
    $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");

    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=product';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=product';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
