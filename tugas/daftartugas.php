<?php
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar tugas · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/daftartugas.css">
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
        <a class="nav-item active" href="daftartugas.php" aria-current="page">Daftar Tugas</a>
        <a class="nav-item" href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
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
          <h2>Daftar tugas</h2>
          <p class="muted">Cari, filter, dan kelola seluruh tugas kuliahmu.</p>
        </div>
        <button id="btn-add" class="btn btn-primary">+ Tambah tugas</button>
      </div>

      <section class="filters" aria-label="Pencarian dan filter">
        <div class="filter-grid">
          <label>Cari judul tugas
            <input id="q" type="search" placeholder="Masukkan judul tugas…" autocomplete="off">
          </label>
          <label>Mata kuliah
            <select id="mk"></select>
          </label>
          <label>Deadline
            <select id="date">
              <option value="">Semua tanggal</option>
              <option value="today">Hari ini</option>
              <option value="week">7 hari ke depan</option>
              <option value="month">Bulan ini</option>
              <option value="exact">Tanggal tertentu…</option>
            </select>
          </label>
          <div class="filter-actions">
            <button id="btn-search" class="btn btn-primary">Cari</button>
            <button id="btn-reset" class="btn">Reset</button>
          </div>
        </div>
        <label id="day-wrap" class="day-wrap" hidden>Pilih tanggal deadline
          <input id="day" type="date">
        </label>
        <div class="status-row">
          <span>Status:</span>
          <div id="chips" class="chips"></div>
        </div>
      </section>

      <div class="result-bar">
        <strong id="count"></strong>
        <label class="sort">Urutkan:
          <select id="sort">
            <option value="aktif">Tugas aktif dahulu, deadline terdekat</option>
            <option value="jauh">Deadline terjauh</option>
            <option value="prioritas">Prioritas tertinggi</option>
            <option value="judul">Judul A–Z</option>
          </select>
        </label>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Judul tugas</th><th>Mata kuliah</th><th>Deadline</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>

      <div class="pager">
        <span id="range"></span>
        <div id="pages" class="pages"></div>
      </div>

      <section class="panel" aria-live="polite">
        <h3>Ringkasan pencarian dan filter</h3>
        <p id="summary" class="info"></p>
        <p id="flash" class="info flash" hidden></p>
      </section>

      <footer class="foot">
        <span>FR-02 · FR-04 · FR-05</span>
        <span id="foot-date"></span>
      </footer>
    </main>
  </div>

  <dialog id="dlg-form">
    <form id="form" novalidate>
      <h3 id="form-title">Tambah tugas</h3>
      <label>Judul tugas
        <input id="f-judul" maxlength="150" placeholder="Contoh: Presentasi kelompok" required>
      </label>
      <label>Mata kuliah
        <select id="f-mk"></select>
      </label>
      <div class="row">
        <label>Tanggal diberikan
          <input id="f-diberikan" type="date" required>
        </label>
        <label>Deadline
          <input id="f-deadline" type="date" required>
        </label>
      </div>
      <div class="row">
        <label>Prioritas
          <select id="f-prioritas"></select>
        </label>
        <label>Status
          <select id="f-status"></select>
        </label>
      </div>
      <label>Catatan (opsional)
        <textarea id="f-catatan" rows="3"></textarea>
      </label>
      <p id="form-error" class="error" hidden></p>
      <div class="actions">
        <button type="button" id="btn-cancel" class="btn">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-view">
    <div class="view-body">
      <h3 id="v-judul"></h3>
      <dl id="v-list"></dl>
      <div class="actions">
        <button id="v-edit" class="btn btn-primary">Edit tugas</button>
        <button id="v-close" class="btn">Tutup</button>
      </div>
    </div>
  </dialog>

  <script src="../js/api.js"></script>
  <script src="../js/daftartugas.js"></script>
</body>
</html>