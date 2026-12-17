<?php
include_once "upload_foto.php";

$username = $_SESSION['username'];

//ambil foto profil user yang sedang login
$stmt = $conn->prepare("SELECT foto FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$data_user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$foto_lama = ($data_user && $data_user['foto'] != '') ? $data_user['foto'] : '';
$foto_tampil = ($foto_lama != '' && file_exists('img/' . $foto_lama)) ? $foto_lama : 'profile.jpg';
?>
<div class="container">
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="foto" class="form-control my-4 py-2 rounded-4" accept=".jpg,.jpeg,.png,.gif" required>
        <div class="text-center">
            <img src="img/<?= $foto_tampil ?>" class="rounded-circle border shadow" width="300" height="300" style="object-fit: cover;" />
            <p class="text-body-secondary mt-2"><small>Foto saat ini (maks. 500KB, format JPG/JPEG/PNG/GIF)</small></p>
        </div>
        <input type="hidden" name="foto_lama" value="<?= $foto_lama ?>">
        <div class="text-center my-3 d-grid">
            <input type="submit" value="Ganti Foto" name="simpan" class="btn btn-brand rounded-4">
        </div>
    </form>
</div>

<?php
//jika tombol Ganti Foto diklik
if (isset($_POST['simpan'])) {
    $cek_upload = upload_foto($_FILES["foto"]);

    if ($cek_upload['status']) {
        $foto_baru = $cek_upload['message'];

        //update nama foto di tabel user
        $stmt = $conn->prepare("UPDATE user SET foto = ? WHERE username = ?");
        $stmt->bind_param("ss", $foto_baru, $username);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            //hapus foto lama (selain foto default)
            $foto_lama = $_POST['foto_lama'];
            if ($foto_lama != '' && $foto_lama != 'profile.jpg' && file_exists("img/" . $foto_lama)) {
                unlink("img/" . $foto_lama);
            }
            echo "<script>
                alert('Ganti foto profil sukses');
                document.location='admin.php?page=foto';
            </script>";
        } else {
            echo "<script>
                alert('Ganti foto profil gagal');
                document.location='admin.php?page=foto';
            </script>";
        }
    } else {
        echo "<script>
            alert('" . $cek_upload['message'] . "');
            document.location='admin.php?page=foto';
        </script>";
    }
}
?>
