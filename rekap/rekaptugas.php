<?php
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rekap tugas - Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/rekaptugas.css">
</head>
<body>
  <header class="topbar">
    <div>
      <h1 class="app-title">Aplikasi daftar tugas dan belajar mahasiswa</h1>
      <p class="app-sub">Wireframe desktop / fidelitas rendah</p>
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
        <a class="nav-item" href="../index.php">Dasboard</a>
        <a class="nav-item" href="../tugas/daftartugas.php">Daftar Tugas</a>
        <a class="nav-item" href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a class="nav-item" href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item active" href="rekap/rekaptugas.php" aria-current="page">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p>Rabu, 21 Oktober 2026</p>
      </div>
    </aside>

    <main class="content">
      <h2 class="page-title first">Rekap tugas</h2>
      <p class="page-desc" id="ringkasan">Ringkasan seluruh 8 tugas pada 3 mata kuliah · Semester ganjil 2026/2027.</p>

      <!-- Kartu ringkasan -->
      <div class="stats" id="stats"></div>

      <!-- Tabel per mata kuliah -->
      <section class="box">
        <h3>Jumlah tugas per mata kuliah dan status</h3>
        <div class="table-wrap">
          <table class="schedule recap">
            <thead>
              <tr>
                <th>Mata kuliah</th>
                <th class="num">Belum Mulai</th>
                <th class="num">Dikerjakan</th>
                <th class="num">Selesai</th>
                <th class="num">Total</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="tbody"></tbody>
            <tfoot id="tfoot"></tfoot>
          </table>
        </div>
      </section>

      <div class="two-col">
        <section class="box">
          <h3>Distribusi status</h3>
          <div id="bars" class="bars"></div>
          <p class="hint">Panjang batang menunjukkan jumlah tugas.</p>
        </section>

        <section class="box">
          <h3>Progres penyelesaian</h3>
          <p class="progress-title" id="progres-judul"></p>
          <div class="progress" role="progressbar" id="progres" aria-label="Progres penyelesaian tugas" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-fill" id="progres-isi"></div>
          </div>
          <p class="hint" id="progres-ket"></p>
        </section>
      </div>

      <p class="validation-note">
        Rekap menggunakan seluruh tugas, tanpa filter pencarian. Tautan Lihat tugas membuka Daftar tugas
        dengan mata kuliah terkait terpilih. Angka konsisten dengan dashboard dan daftar tugas.
      </p>

      <footer class="foot">
        <span>FR-07 · Keadaan statis, bukan interaksi fungsional</span>
        <span>Data contoh · 21 Okt 2026</span>
      </footer>
    </main>
  </div>

  <script src="../js/api.js"></script>
  <script src="../js/rekaptugas.js"></script>
</body>
</html>