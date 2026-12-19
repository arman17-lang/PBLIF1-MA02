<?php
include '../koneksi.php';
$id_jadwal = $_GET['id'];

// Ambil tanggalnya dulu supaya setelah hapus kembali ke minggu yang sama
$query = mysqli_query($koneksi, "SELECT tanggal FROM jadwal_belajar WHERE id_jadwal = '$id_jadwal'");
$data = mysqli_fetch_assoc($query);
$tanggal = $data ? $data['tanggal'] : '';

mysqli_query($koneksi, "DELETE FROM jadwal_belajar WHERE id_jadwal = '$id_jadwal'");
echo "<script>alert('Jadwal berhasil dihapus!'); window.location='jadwalbelajar.php?minggu=$tanggal';</script>";
?>