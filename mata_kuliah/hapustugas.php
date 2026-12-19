<?php
include '../koneksi.php';
$id_mk = $_GET['id'];

// Mata kuliah yang masih punya tugas atau jadwal belajar tidak boleh dihapus
$query_tugas = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tugas WHERE id_mk = '$id_mk'");
$jumlah_tugas = mysqli_fetch_assoc($query_tugas)['jumlah'];
$query_jadwal = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM jadwal_belajar WHERE id_mk = '$id_mk'");
$jumlah_jadwal = mysqli_fetch_assoc($query_jadwal)['jumlah'];

if ($jumlah_tugas > 0 || $jumlah_jadwal > 0) {
    echo "<script>alert('Mata kuliah tidak dapat dihapus karena masih memiliki $jumlah_tugas tugas dan $jumlah_jadwal jadwal belajar. Pindahkan atau hapus data terkait terlebih dahulu.'); window.location='matakuliah.php?id=$id_mk';</script>";
    exit;
}

mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE id_mk = '$id_mk'");
echo "<script>alert('Mata kuliah berhasil dihapus!'); window.location='matakuliah.php';</script>";
?>