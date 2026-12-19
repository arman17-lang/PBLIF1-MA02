<?php
include '../koneksi.php';
$id_tugas = $_GET['id'];

mysqli_query($koneksi, "UPDATE tugas SET status = 'Selesai' WHERE id_tugas = '$id_tugas'");

echo "<script>alert('Tugas ditandai selesai!'); window.location='detailtugas.php?id=$id_tugas';</script>";
?>
