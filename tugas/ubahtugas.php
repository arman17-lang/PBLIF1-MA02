<?php
include '../koneksi.php';
$id_tugas = $_POST['id_tugas'];
$judul = trim($_POST['judul']);
$id_mk = $_POST['id_mk'];
$tgl_diberikan = $_POST['tgl_diberikan'];
$deadline = $_POST['deadline'];
$prioritas = $_POST['prioritas'];
$status = $_POST['status'];
$catatan = trim($_POST['catatan']);

// Validasi isian wajib
if ($judul == '' || $id_mk == '' || $tgl_diberikan == '' || $deadline == '') {
    echo "<script>alert('Judul, mata kuliah, tanggal diberikan, dan deadline wajib diisi!'); window.history.back();</script>";
    exit;
}

// Validasi deadline tidak boleh sebelum tanggal diberikan
if ($deadline < $tgl_diberikan) {
    echo "<script>alert('Deadline harus sama atau setelah tanggal diberikan!'); window.history.back();</script>";
    exit;
}

$query = "UPDATE tugas SET
    id_mk = '$id_mk',
    judul = '$judul',
    tgl_diberikan = '$tgl_diberikan',
    deadline = '$deadline',
    prioritas = '$prioritas',
    status = '$status',
    catatan = '$catatan'
    WHERE id_tugas = '$id_tugas'";
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Tugas berhasil diperbarui!'); window.location='detailtugas.php?id=$id_tugas';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
}
?>