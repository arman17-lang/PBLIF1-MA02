<?php
require_once __DIR__ . '/config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="topbar">
    <div>
      <h1 class="app-title">Aplikasi daftar tugas dan belajar mahasiswa</h1>
      <p class="app-sub">Wireframe desktop</p>
    </div>
    <div class="user">
      <strong>Peter Parker</strong>
      <span>Informatika · Semester 3</span>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <p class="side-label">Ruang mahasiswa</p>
      <nav aria-label="Menu utama">
        <a class="nav-item active" href="index.php" aria-current="page">Dasboard</a>
        <a class="nav-item" href="tugas/daftartugas.php">Daftar Tugas</a>
        <a class="nav-item" href="mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a class="nav-item" href="jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item" href="rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-foot">
        <p><?= semester_akademik() ?></p>
        <p id="today-side"></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2>Dashboard</h2>
          <p id="greeting" class="muted"></p>
        </div>
        <button class="btn btn-primary" id="btn-add">+ Tambah tugas</button>
      </div>

      <section class="stats" aria-label="Ringkasan tugas">
        <div class="card stat">
          <span class="stat-label">Total tugas</span>
          <strong class="stat-num" id="stat-total">0</strong>
          <span class="stat-note" id="stat-courses"></span>
        </div>
        <div class="card stat">
          <span class="stat-label">Belum Mulai</span>
          <strong class="stat-num" id="stat-todo">0</strong>
          <span class="stat-note">Perlu direncanakan</span>
        </div>
        <div class="card stat">
          <span class="stat-label">Dikerjakan</span>
          <strong class="stat-num" id="stat-doing">0</strong>
          <span class="stat-note">Sedang berlangsung</span>
        </div>
        <div class="card stat">
          <span class="stat-label">Selesai</span>
          <strong class="stat-num" id="stat-done">0</strong>
          <span class="stat-note" id="stat-percent"></span>
        </div>
      </section>

      <section class="deadline">
        <div class="section-head">
          <h3>Mendekati deadline</h3>
          <a class="btn btn-outline" href="tugas/DaftarTugasDanPencarian2.php" data-go="Daftar tugas">Lihat semua tugas →</a>
        </div>
        <p class="muted small" id="deadline-range"></p>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Judul tugas</th>
                <th>Mata kuliah</th>
                <th>Deadline</th>
                <th>Sisa waktu</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="deadline-body"></tbody>
          </table>
        </div>
      </section>

      <section class="bottom">
        <div class="card panel">
          <h3>Jadwal belajar hari ini</h3>
          <p class="slot" id="slot-time"></p>
          <p>Review ERD dan relasi tabel</p>
          <p class="muted small">Basis Data · Persiapan Perancangan ERD</p>
          <a class="btn btn-outline" href="jadwal_belajar/JadwalBelajar8.php" data-go="Jadwal belajar">Lihat jadwal belajar →</a>
        </div>
        <div class="card panel">
          <h3>Tugas per mata kuliah</h3>
          <ul class="course-list" id="course-list"></ul>
          <p class="muted small">Rekap lengkap tersedia melalui menu Rekap.</p>
        </div>
      </section>

      <p class="note">Batas ringkasan: deadline setelah hari ini sampai <span id="limit-date"></span>. Tugas berstatus Selesai tidak masuk daftar mendekati deadline.</p>

      <footer class="foot">
        <span>FR-06 · FR-07</span>
        <span>Data contoh · <span id="today-foot"></span></span>
      </footer>
    </main>
  </div>

  <dialog id="dlg">
    <form method="dialog" id="form-add">
      <h3>Tambah tugas</h3>
      <label>Judul tugas
        <input name="title" required maxlength="60">
      </label>
      <label>Mata kuliah
        <select name="course" required>
          <option>Algoritma</option>
          <option>Basis Data</option>
          <option>Statistika</option>
        </select>
      </label>
      <label>Deadline
        <input type="date" name="due" required>
      </label>
      <label>Status
        <select name="status">
          <option>Belum Mulai</option>
          <option>Dikerjakan</option>
          <option>Selesai</option>
        </select>
      </label>
      <div class="dlg-actions">
        <button type="button" class="btn btn-outline" id="btn-cancel">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan tugas</button>
      </div>
    </form>
  </dialog>

  <script src="js/index.js"></script>
  <script src="js/api.js"></script>
</body>
</html>