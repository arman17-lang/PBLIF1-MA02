<?php
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Konfirmasi hapus - Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/hapustugas.css">
</head>
<body>
  <header class="topbar">
    <div>
      <h1 class="app-title">Aplikasi daftar tugas dan belajar mahasiswa</h1>
      <p class="app-sub">Wireframe desktop / fidelitas rendah</p>
    </div>
    <div class="user">
      <strong>Nadia Putri</strong>
      <span>Informatika · Semester 3</span>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <p class="side-label">Ruang mahasiswa</p>
      <nav>
        <a href="../index.php">Dashboard</a>
        <a href="DaftarTugasDanPencarian2.php" class="active" aria-current="page">Daftar tugas</a>
        <a href="../mata_kuliah/MataKuliah1.php">Mata kuliah</a>
        <a href="../jadwal_belajar/JadwalBelajar8.php">Jadwal belajar</a>
        <a href="../rekap/RekapTugas10.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p>Rabu, 21 Oktober 2026</p>
      </div>
    </aside>

    <main class="content">
      <h2 class="page-title first">Konfirmasi hapus</h2>
      <p class="page-desc">Contoh dialog yang muncul setelah memilih Hapus. Data belum berubah sebelum dikonfirmasi.</p>

      <div class="panels">

        <!-- 1. Hapus tugas -->
        <section class="panel" data-panel>
          <p class="panel-label">Dialog di atas halaman tugas</p>
          <div class="dialog-box" role="alertdialog" aria-labelledby="d1-judul" aria-describedby="d1-isi">
            <div class="dialog-head">
              <h3 id="d1-judul">Hapus tugas?</h3>
              <button type="button" class="btn-close" data-aksi="batal" aria-label="Tutup dialog">×</button>
            </div>
            <p class="item-name">Perancangan ERD</p>
            <p class="item-meta">Basis Data · Deadline 22 Oktober 2026</p>
            <p class="item-desc" id="d1-isi">Tugas dan catatannya akan dihapus permanen. Jadwal belajar terkait tetap tersimpan. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="actions">
              <button type="button" class="btn btn-secondary" data-aksi="batal">Batal</button>
              <button type="button" class="btn btn-primary" data-aksi="hapus" data-pesan="Tugas berhasil dihapus.">Ya, hapus tugas</button>
            </div>
          </div>
          <div class="hasil" hidden>
            <p class="hasil-teks" role="status"></p>
            <button type="button" class="btn btn-secondary" data-aksi="ulang">Tampilkan dialog lagi</button>
          </div>
          <p class="panel-note">Setelah konfirmasi: "Tugas berhasil dihapus."</p>
        </section>

        <!-- 2. Hapus jadwal -->
        <section class="panel" data-panel>
          <p class="panel-label">Dialog di atas halaman jadwal</p>
          <div class="dialog-box" role="alertdialog" aria-labelledby="d2-judul" aria-describedby="d2-isi">
            <div class="dialog-head">
              <h3 id="d2-judul">Hapus jadwal?</h3>
              <button type="button" class="btn-close" data-aksi="batal" aria-label="Tutup dialog">×</button>
            </div>
            <p class="item-name">Review ERD dan relasi tabel</p>
            <p class="item-meta">Rabu, 21 Oktober 2026 · 19.00–20.30</p>
            <p class="item-desc" id="d2-isi">Sesi belajar ini akan dihapus permanen. Tugas Perancangan ERD dan mata kuliah Basis Data tidak ikut dihapus.</p>
            <div class="actions">
              <button type="button" class="btn btn-secondary" data-aksi="batal">Batal</button>
              <button type="button" class="btn btn-primary" data-aksi="hapus" data-pesan="Jadwal berhasil dihapus.">Ya, hapus jadwal</button>
            </div>
          </div>
          <div class="hasil" hidden>
            <p class="hasil-teks" role="status"></p>
            <button type="button" class="btn btn-secondary" data-aksi="ulang">Tampilkan dialog lagi</button>
          </div>
          <p class="panel-note">Setelah konfirmasi: "Jadwal berhasil dihapus."</p>
        </section>

        <!-- 3. Mata kuliah terhalang -->
        <section class="panel" data-panel>
          <p class="panel-label">Dialog di atas halaman mata kuliah · keadaan terhalang</p>
          <div class="dialog-box" role="alertdialog" aria-labelledby="d3-judul" aria-describedby="d3-isi">
            <div class="dialog-head">
              <h3 id="d3-judul">Mata kuliah belum dapat dihapus</h3>
            </div>
            <p class="item-name">Basis Data (IF202)</p>
            <p class="item-desc" id="d3-isi">Mata kuliah ini masih digunakan oleh 3 tugas dan 2 jadwal belajar. Pindahkan atau hapus seluruh data terkait sebelum menghapus mata kuliah.</p>
            <div class="actions no-line">
              <button type="button" class="btn btn-secondary" data-aksi="batal">Tutup</button>
              <button type="button" class="btn btn-primary" data-aksi="info" data-pesan="Membuka 3 tugas dan 2 jadwal belajar yang memakai Basis Data (IF202).">Lihat data terkait →</button>
            </div>
          </div>
          <div class="hasil" hidden>
            <p class="hasil-teks" role="status"></p>
            <button type="button" class="btn btn-secondary" data-aksi="ulang">Tampilkan dialog lagi</button>
          </div>
          <p class="panel-note">Keadaan awal: tidak ada data yang dihapus.</p>
        </section>

        <!-- 4. Hapus mata kuliah -->
        <section class="panel" data-panel>
          <p class="panel-label">Dialog di atas halaman mata kuliah</p>
          <div class="dialog-box" role="alertdialog" aria-labelledby="d4-judul" aria-describedby="d4-isi">
            <div class="dialog-head">
              <h3 id="d4-judul">Hapus mata kuliah?</h3>
              <button type="button" class="btn-close" data-aksi="batal" aria-label="Tutup dialog">×</button>
            </div>
            <p class="item-name">Basis Data (IF202)</p>
            <p class="item-meta">Keadaan lanjutan · 0 tugas dan 0 jadwal terkait</p>
            <p class="item-desc" id="d4-isi">Contoh setelah semua data terkait dipindahkan. Mata kuliah ini akan dihapus permanen dari daftar. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="actions">
              <button type="button" class="btn btn-secondary" data-aksi="batal">Batal</button>
              <button type="button" class="btn btn-primary" data-aksi="hapus" data-pesan="Mata kuliah berhasil dihapus.">Ya, hapus mata kuliah</button>
            </div>
          </div>
          <div class="hasil" hidden>
            <p class="hasil-teks" role="status"></p>
            <button type="button" class="btn btn-secondary" data-aksi="ulang">Tampilkan dialog lagi</button>
          </div>
          <p class="panel-note">Setelah konfirmasi: "Mata kuliah berhasil dihapus."</p>
        </section>

      </div>

      <p class="validation-note">
        Batal, Tutup, atau × menutup dialog tanpa menghapus data. Keadaan ini adalah contoh terpisah;
        semua angka pada dashboard dan rekap tetap menggambarkan data sebelum penghapusan.
      </p>

      <footer class="foot">
        <span>FR-01 · FR-02 · FR-03 · Keadaan statis, bukan interaksi fungsional</span>
        <span>Data contoh · 21 Okt 2026</span>
      </footer>
    </main>
  </div>

  <script src="../js/hapustugas.js"></script>
  <script src="../js/api.js"></script>

</body>
</html>