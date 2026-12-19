<?php
include '../koneksi.php';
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

// Validasi apakah kode sudah dipakai mata kuliah lain
$cek = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE kode_mk = '$kode_mk'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Kode $kode_mk sudah digunakan mata kuliah lain!'); window.history.back();</script>";
    exit;
}

$query = "INSERT INTO mata_kuliah (kode_mk, nama_mk, dosen) VALUES ('$kode_mk', '$nama_mk', '$dosen')";
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Mata kuliah berhasil ditambahkan!'); window.location='matakuliah.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data ke database!'); window.history.back();</script>";
}
?>