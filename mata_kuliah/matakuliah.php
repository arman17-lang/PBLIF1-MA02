<?php
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mata kuliah · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/matakuliah.css">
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
        <a class="nav-item active" href="matakuliah.php" aria-current="page">Mata kuliah</a>
        <a class="nav-item" href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item" href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-foot">
        <p><?= e(semester_akademik()) ?></p>
        <p id="today"></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2>Mata kuliah</h2>
          <p id="subtitle" class="muted" data-semester="<?= e(semester_akademik()) ?>"></p>
        </div>
        <button id="btn-add" class="btn btn-primary">+ Tambah mata kuliah</button>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th><th>Nama mata kuliah</th><th>Dosen</th><th>Jumlah tugas</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>

      <section id="detail" class="panel" aria-live="polite"></section>

      <p id="notice" class="notice">
        Mata kuliah yang masih memiliki tugas atau jadwal belajar tidak dapat dihapus; pindahkan atau hapus data terkait terlebih dahulu.
      </p>

      <footer class="foot">
        <span>FR-01</span>
        <span id="foot-date"></span>
      </footer>
    </main>
  </div>

  <dialog id="dlg">
    <form id="form" novalidate>
      <h3 id="dlg-title">Tambah mata kuliah</h3>
      <label>Kode mata kuliah
        <input id="f-kode" maxlength="10" placeholder="IF204" required>
      </label>
      <label>Nama mata kuliah
        <input id="f-nama" maxlength="100" placeholder="Sistem Operasi" required>
      </label>
      <label>Nama dosen
        <input id="f-dosen" maxlength="100" placeholder="Opsional">
      </label>
      <p id="form-error" class="error" hidden></p>
      <div class="actions">
        <button type="button" id="btn-cancel" class="btn">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </dialog>

  <script src="../js/api.js"></script>
  <script src="../js/matakuliah.js"></script>
</body>
</html>
