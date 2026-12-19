<?php
include '../koneksi.php';
$id_jadwal = $_POST['id_jadwal'];
$id_mk = $_POST['id_mk'];
$topik = trim($_POST['topik']);
$tanggal = $_POST['tanggal'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];

// Validasi isian wajib
if ($id_mk == '' || $topik == '' || $tanggal == '' || $jam_mulai == '' || $jam_selesai == '') {
    echo "<script>alert('Semua isian wajib diisi!'); window.history.back();</script>";
    exit;
}

// Validasi jam selesai harus setelah jam mulai
if ($jam_selesai <= $jam_mulai) {
    echo "<script>alert('Waktu selesai harus setelah waktu mulai!'); window.history.back();</script>";
    exit;
}

$query = "UPDATE jadwal_belajar SET
    id_mk = '$id_mk',
    topik = '$topik',
    tanggal = '$tanggal',
    jam_mulai = '$jam_mulai',
    jam_selesai = '$jam_selesai'
    WHERE id_jadwal = '$id_jadwal'";
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Jadwal berhasil diperbarui!'); window.location='jadwalbelajar.php?minggu=$tanggal&id=$id_jadwal';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
}
?>
