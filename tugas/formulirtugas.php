<?php
include '../koneksi.php';

// formulirtugas.php -> tambah, formulirtugas.php?id=1 -> edit
$data = [
  'id_tugas' => '',
  'id_mk' => '',
  'judul' => '',
  'tgl_diberikan' => date('Y-m-d'),
  'deadline' => '',
  'prioritas' => 'Sedang',
  'status' => 'Belum Mulai',
  'catatan' => '',
];
$edit = false;
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id_tugas = '$id'");
  $data = mysqli_fetch_assoc($query);
  if (!$data) {
    echo "<script>alert('Tugas tidak ditemukan!'); window.location='daftartugas.php';</script>";
    exit;
  }
  $edit = true;
}

// Pilihan mata kuliah
$query_matkul = mysqli_query($koneksi, "SELECT id_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
$batal = $edit ? "detailtugas.php?id=" . $data['id_tugas'] : "daftartugas.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $edit ? 'Edit' : 'Tambah' ?> tugas · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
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
        <a href="daftartugas.php" class="active" aria-current="page">Daftar Tugas</a>
        <a href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <p class="breadcrumb">Daftar tugas / <?= $edit ? 'Edit' : 'Tambah' ?> tugas</p>
      <h2 class="page-title"><?= $edit ? 'Edit' : 'Tambah' ?> tugas</h2>
      <p class="page-desc">* menandai isian wajib.</p>

      <div class="forms single">
        <section class="card">
          <h3><?= $edit ? 'Edit tugas' : 'Tambah tugas' ?></h3>
          <p class="state-note"><?= $edit ? 'Data saat ini · ' . $data['judul'] : 'Tugas baru · Isian awal kosong' ?>
          </p>

          <form method="POST" action="<?= $edit ? 'ubahtugas.php' : 'tambahtugas.php' ?>">
            <?php if ($edit) { ?>
              <input type="hidden" name="id_tugas" value="<?= $data['id_tugas'] ?>">
            <?php } ?>

            <div class="field">
              <label for="judul">Judul tugas *</label>
              <input type="text" id="judul" name="judul" value="<?= $data['judul'] ?>"
                placeholder="Masukkan judul tugas" maxlength="150" required>
            </div>

            <div class="field">
              <label for="id_mk">Mata kuliah *</label>
              <select id="id_mk" name="id_mk" required>
                <option value="">Pilih mata kuliah</option>
                <?php while ($matkul = mysqli_fetch_assoc($query_matkul)) { ?>
                  <option value="<?= $matkul['id_mk'] ?>" <?= $matkul['id_mk'] == $data['id_mk'] ? 'selected' : '' ?>>
                    <?= $matkul['nama_mk'] ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="row">
              <div class="field">
                <label for="tgl_diberikan">Tanggal diberikan *</label>
                <input type="date" id="tgl_diberikan" name="tgl_diberikan" value="<?= $data['tgl_diberikan'] ?>"
                  required>
              </div>
              <div class="field">
                <label for="deadline">Deadline *</label>
                <input type="date" id="deadline" name="deadline" value="<?= $data['deadline'] ?>" required>
              </div>
            </div>

            <div class="field">
              <label for="prioritas">Prioritas *</label>
              <select id="prioritas" name="prioritas">
                <?php foreach (['Rendah', 'Sedang', 'Tinggi'] as $prioritas) { ?>
                  <option <?= $prioritas == $data['prioritas'] ? 'selected' : '' ?>><?= $prioritas ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="field">
              <label for="status">Status *</label>
              <select id="status" name="status">
                <?php foreach (['Belum Mulai', 'Dikerjakan', 'Selesai'] as $status) { ?>
                  <option <?= $status == $data['status'] ? 'selected' : '' ?>><?= $status ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="field">
              <label for="catatan">Catatan</label>
              <textarea id="catatan" name="catatan" rows="3"
                placeholder="Masukkan catatan tugas (opsional)"><?= $data['catatan'] ?></textarea>
            </div>

            <div class="actions">
              <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Simpan tugas' ?></button>
              <a href="<?= $batal ?>" class="btn btn-secondary">Batal</a>
            </div>
          </form>
        </section>
      </div>

      <footer class="foot">
        <span>FR-02</span>
      </footer>
    </main>
  </div>
</body>

</html>