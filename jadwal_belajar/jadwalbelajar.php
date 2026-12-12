<?php
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal belajar - Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/jadwalbelajar.css">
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
        <a class="nav-item" href="../index.php">Dashboard</a>
        <a class="nav-item" href="../tugas/daftartugas.php">Daftar Tugas</a>
        <a class="nav-item" href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a class="nav-item active" href="jadwalbelajar.php" aria-current="page">Jadwal Belajar</a>
        <a class="nav-item" href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p><?= e(semester_akademik()) ?></p>
        <p><?= e(tanggal_id()) ?></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2 class="page-title">Jadwal belajar</h2>
          <p class="page-desc">Atur waktu belajar per topik dan mata kuliah.</p>
        </div>
        <button type="button" class="btn btn-primary" id="btn-tambah">+ Tambah jadwal</button>
      </div>

      <div class="toolbar">
        <div class="week-nav">
          <button type="button" class="btn btn-secondary btn-icon" id="btn-prev" aria-label="Minggu sebelumnya">‹</button>
          <strong id="rentang"></strong>
          <button type="button" class="btn btn-secondary btn-icon" id="btn-next" aria-label="Minggu berikutnya">›</button>
          <button type="button" class="btn btn-secondary" id="btn-hari-ini">Hari ini</button>
        </div>
        <p class="meta" id="jumlah"></p>
      </div>

      <div class="table-wrap">
        <table class="schedule">
          <thead>
            <tr>
              <th>Hari / tanggal</th>
              <th>Waktu</th>
              <th>Topik</th>
              <th>Mata kuliah</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>

      <section class="detail" id="detail" aria-live="polite"></section>

      <p class="validation-note">
        Pilih sesi dari daftar untuk melihat detailnya. Jadwal hari ini juga ditampilkan pada dashboard,
        dan jadwal yang ditautkan ke tugas tampil pada detail tugas tersebut.
      </p>

      <footer class="foot">
        <span>FR-03</span>
        <span>Data per <?= e(tanggal_id()) ?></span>
      </footer>
    </main>
  </div>

  <!-- Dialog tambah / edit -->
  <dialog id="dialog">
    <form id="form" class="task-form" novalidate>
      <h3 id="dialog-judul">Tambah jadwal</h3>

      <div class="field">
        <label for="f-topik">Topik *</label>
        <input type="text" id="f-topik" maxlength="150" placeholder="Contoh: Latihan query SQL">
        <p class="error" id="f-topik-err" hidden></p>
      </div>

      <div class="field">
        <label for="f-matkul">Mata kuliah *</label>
        <select id="f-matkul"></select>
        <p class="hint">Jadwal akan tampil di halaman detail tugas mata kuliah ini.</p>
        <p class="error" id="f-matkul-err" hidden></p>
      </div>

      <div class="field">
        <label for="f-tanggal">Tanggal *</label>
        <input type="date" id="f-tanggal">
        <p class="error" id="f-tanggal-err" hidden></p>
      </div>

      <div class="row">
        <div class="field">
          <label for="f-mulai">Mulai *</label>
          <input type="time" id="f-mulai">
        </div>
        <div class="field">
          <label for="f-selesai">Selesai *</label>
          <input type="time" id="f-selesai">
        </div>
      </div>
      <p class="error" id="f-waktu-err" hidden></p>
      <p class="error" id="f-server-err" hidden></p>

      <div class="actions">
        <button type="submit" class="btn btn-primary" id="btn-simpan">Simpan jadwal</button>
        <button type="button" class="btn btn-secondary" id="btn-batal">Batal</button>
      </div>
    </form>
  </dialog>

  <script src="../js/api.js"></script>
  <script src="../js/jadwalbelajar.js"></script>
</body>
</html>