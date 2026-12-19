<?php
include '../koneksi.php';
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

$query = "INSERT INTO tugas (id_mk, judul, tgl_diberikan, deadline, prioritas, status, catatan)
          VALUES ('$id_mk', '$judul', '$tgl_diberikan', '$deadline', '$prioritas', '$status', '$catatan')";
if (mysqli_query($koneksi, $query)) {
    $id_baru = mysqli_insert_id($koneksi);
    echo "<script>alert('Tugas berhasil ditambahkan!'); window.location='detailtugas.php?id=$id_baru';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data ke database!'); window.history.back();</script>";
}
?>