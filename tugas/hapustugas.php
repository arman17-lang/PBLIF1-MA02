<?php
include '../koneksi.php';
$id_tugas = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM tugas WHERE id_tugas = '$id_tugas'");
echo "<script>alert('Tugas berhasil dihapus!'); window.location='daftartugas.php';</script>";
?>
