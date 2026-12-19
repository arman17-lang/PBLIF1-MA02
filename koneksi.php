<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "pbl_sem1";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Gagal konek: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

// Samakan zona waktu PHP dan MySQL ke WIB supaya "hari ini" selalu sama
date_default_timezone_set("Asia/Jakarta");
mysqli_query($koneksi, "SET time_zone = '+07:00'");
?>
