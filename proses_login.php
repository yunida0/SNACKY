<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

try {
    // query untuk mencari user
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
} catch (mysqli_sql_exception $e) {
    die("Query login gagal: " . $e->getMessage() .
        "<br>Cek tabel 'user' di database 'toko_keripik' sudah ada.");
}

if ($result->num_rows > 0) {
    $_SESSION['username'] = $username;
    //menuju ke halaman admin
    header("location:admin.php");
} else {
    //kembali ke login dengan pesan error
    header("location:login.php?error=1");
}
?>
