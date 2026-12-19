<?php
include '../koneksi.php';

// formulirmatkul.php -> tambah, formulirmatkul.php?id=1 -> edit
$data = ['id_mk' => '', 'kode_mk' => '', 'nama_mk' => '', 'dosen' => ''];
$edit = false;
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE id_mk = '$id'");
  $data = mysqli_fetch_assoc($query);
  if (!$data) {
    echo "<script>alert('Mata kuliah tidak ditemukan!'); window.location='matakuliah.php';</script>";
    exit;
  }
  if ($data['dosen'] == '-') {
    $data['dosen'] = '';
  }
  $edit = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $edit ? 'Edit' : 'Tambah' ?> mata kuliah · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/formulirmatkul.css">
</head>

<body>
  <header class="topbar">
    <div>
      <h1 class="app-title">Aplikasi daftar tugas dan belajar mahasiswa</h1>
      <p class="app-sub">Ruang mahasiswa</p>
    </div>
    <div class="user">
      <strong>Peter Parker</strong>
      <span>Informatika · Semester 3</span>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <p class="side-label">Ruang mahasiswa</p>
      <nav>
        <a href="../index.php">Dashboard</a>
        <a href="../tugas/daftartugas.php">Daftar Tugas</a>
        <a href="matakuliah.php" class="active" aria-current="page">Mata kuliah</a>
        <a href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content wide">
      <p class="breadcrumb">Mata kuliah / <?= $edit ? 'Edit' : 'Tambah' ?> mata kuliah</p>
      <h2 class="page-title"><?= $edit ? 'Edit' : 'Tambah' ?> mata kuliah</h2>
      <p class="page-desc">* menandai isian wajib.</p>

      <form class="card jform" method="POST" action="<?= $edit ? 'ubahmatkul.php' : 'tambahmatkul.php' ?>">
        <?php if ($edit) { ?>
          <input type="hidden" name="id_mk" value="<?= $data['id_mk'] ?>">
        <?php } ?>

        <label>Kode mata kuliah *
          <input type="text" name="kode_mk" value="<?= $data['kode_mk'] ?>" placeholder="Masukkan kode, mis. IF204"
            maxlength="10" required>
          <span class="help muted small">Kode harus unik.</span>
        </label>

        <label>Nama mata kuliah *
          <input type="text" name="nama_mk" value="<?= $data['nama_mk'] ?>" placeholder="Masukkan nama mata kuliah"
            maxlength="100" required>
        </label>

        <label>Nama dosen
          <input type="text" name="dosen" value="<?= $data['dosen'] ?>" placeholder="Opsional" maxlength="100">
        </label>

        <div class="actions">
          <button type="submit"
            class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Simpan mata kuliah' ?></button>
          <a href="matakuliah.php" class="btn btn-secondary">Batal</a>
        </div>
      </form>

      <footer class="foot">
        <span>FR-01</span>
      </footer>
    </main>
  </div>
</body>

</html>