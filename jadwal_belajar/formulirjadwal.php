<?php
include '../koneksi.php';

// formulirjadwal.php -> tambah, formulirjadwal.php?id=1 -> edit
$data = [
  'id_jadwal' => '',
  'id_mk' => '',
  'topik' => '',
  'tanggal' => isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'),
  'jam_mulai' => '19:00',
  'jam_selesai' => '20:00',
];
$edit = false;
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = mysqli_query($koneksi, "SELECT id_jadwal, id_mk, topik, tanggal,
        TIME_FORMAT(jam_mulai, '%H:%i') AS jam_mulai,
        TIME_FORMAT(jam_selesai, '%H:%i') AS jam_selesai
        FROM jadwal_belajar WHERE id_jadwal = '$id'");
  $data = mysqli_fetch_assoc($query);
  if (!$data) {
    echo "<script>alert('Jadwal tidak ditemukan!'); window.location='jadwalbelajar.php';</script>";
    exit;
  }
  $edit = true;
}

// Pilihan mata kuliah
$query_matkul = mysqli_query($koneksi, "SELECT id_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $edit ? 'Edit' : 'Tambah' ?> jadwal belajar · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/formulirjadwal.css">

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
        <a href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a href="jadwalbelajar.php" class="active" aria-current="page">Jadwal Belajar</a>
        <a href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <p class="breadcrumb">Jadwal belajar / <?= $edit ? 'Edit' : 'Tambah' ?> jadwal</p>
      <h2 class="page-title"><?= $edit ? 'Edit' : 'Tambah' ?> jadwal belajar</h2>
      <p class="page-desc">* menandai isian wajib.</p>

      <div class="forms single">
        <section class="card">
          <h3><?= $edit ? 'Edit jadwal belajar' : 'Tambah jadwal belajar' ?></h3>
          <p class="state-note"><?= $edit ? 'Data saat ini · ' . $data['topik'] : 'Sesi belajar baru' ?></p>

          <form method="POST" action="<?= $edit ? 'ubahjadwal.php' : 'tambahjadwal.php' ?>">
            <?php if ($edit) { ?>
              <input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal'] ?>">
            <?php } ?>

            <div class="field">
              <label for="topik">Topik belajar *</label>
              <input type="text" id="topik" name="topik" value="<?= $data['topik'] ?>"
                placeholder="Contoh: Latihan query SQL" maxlength="150" required>
            </div>

            <div class="field">
              <label for="id_mk">Mata kuliah *</label>
              <select id="id_mk" name="id_mk" required>
                <option value="">Pilih mata kuliah</option>
                <?php while ($matkul = mysqli_fetch_assoc($query_matkul)) { ?>
                  <option value="<?= $matkul['id_mk'] ?>" <?= $matkul['id_mk'] == $data['id_mk'] ? 'selected' : '' ?>>

                    <?= $matkul['nama_mk'] ?>
                  </option>
                <?php } ?>
              </select>
              <p class="hint">Jadwal akan tampil di halaman detail tugas mata kuliah ini.</p>
            </div>

            <div class="field">
              <label for="tanggal">Tanggal *</label>
              <input type="date" id="tanggal" name="tanggal" value="<?= $data['tanggal'] ?>" required>
            </div>

            <div class="row">
              <div class="field">
                <label for="jam_mulai">Mulai *</label>
                <input type="time" id="jam_mulai" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" required>
              </div>
              <div class="field">
                <label for="jam_selesai">Selesai *</label>
                <input type="time" id="jam_selesai" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" required>
              </div>
            </div>

            <div class="actions">
              <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Simpan jadwal' ?></button>
              <a href="jadwalbelajar.php" class="btn btn-secondary">Batal</a>
            </div>
          </form>
        </section>
      </div>

      <footer class="foot">
        <span>FR-03</span>
      </footer>
    </main>
  </div>
</body>

</html>