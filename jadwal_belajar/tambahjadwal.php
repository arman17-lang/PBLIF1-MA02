<?php
include '../koneksi.php';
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

$query = "INSERT INTO jadwal_belajar (id_mk, topik, tanggal, jam_mulai, jam_selesai)
          VALUES ('$id_mk', '$topik', '$tanggal', '$jam_mulai', '$jam_selesai')";
if (mysqli_query($koneksi, $query)) {
    // Kembali ke minggu yang memuat jadwal baru
    echo "<script>alert('Jadwal berhasil ditambahkan!'); window.location='jadwalbelajar.php?minggu=$tanggal';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data ke database!'); window.history.back();</script>";
}
?>