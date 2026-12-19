<?php
include '../koneksi.php';
$id_mk = $_POST['id_mk'];
$kode_mk = strtoupper(trim($_POST['kode_mk']));
$nama_mk = trim($_POST['nama_mk']);
$dosen = trim($_POST['dosen']);

// Dosen boleh kosong, disimpan sebagai "-"
if ($dosen == '') {
    $dosen = '-';
}

// Validasi isian wajib
if ($kode_mk == '' || $nama_mk == '') {
    echo "<script>alert('Kode dan nama mata kuliah wajib diisi!'); window.history.back();</script>";
    exit;
}

// Validasi apakah kode sudah dipakai mata kuliah lain (selain dirinya sendiri)
$cek = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE kode_mk = '$kode_mk' AND id_mk <> '$id_mk'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Kode $kode_mk sudah digunakan mata kuliah lain!'); window.history.back();</script>";
    exit;
}

$query = "UPDATE mata_kuliah SET
    kode_mk = '$kode_mk',
    nama_mk = '$nama_mk',
    dosen = '$dosen'
    WHERE id_mk = '$id_mk'";
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Mata kuliah berhasil diperbarui!'); window.location='matakuliah.php?id=$id_mk';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
}
?>