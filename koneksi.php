<?php

$servername = "localhost";
$username = "root";
$password = "";
$db = "toko_keripik";

//create connection
//(di PHP 8 mysqli langsung "melempar" error -> muncul HTTP 500,
// jadi ditangkap pakai try-catch supaya pesannya kelihatan)
try {
    $conn = new mysqli($servername, $username, $password, $db);
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . $e->getMessage() .
        "<br>Cek: MySQL di XAMPP sudah Start? Database 'toko_keripik' sudah di-import?");
}

//check connection
if ($conn->connect_error) {
    die("Connection failed :" . $conn->connect_error);
}

//fungsi bantu: amankan teks sebelum ditampilkan ke HTML
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

//fungsi bantu: format harga ke Rupiah, contoh 15000 -> Rp 15.000
if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return "Rp " . number_format((int) $angka, 0, ',', '.');
    }
}
?>
