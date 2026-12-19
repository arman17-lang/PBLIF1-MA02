<?php
include 'koneksi.php';

$batas_hari = 3; // deadline yang ditampilkan: besok sampai 3 hari ke depan

// Jumlah tugas per status
$jumlah_status = ['Belum Mulai' => 0, 'Dikerjakan' => 0, 'Selesai' => 0];
$query_status = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jumlah FROM tugas GROUP BY status");
while ($baris = mysqli_fetch_assoc($query_status)) {
  $jumlah_status[$baris['status']] = $baris['jumlah'];
}
$total = array_sum($jumlah_status);

// Tugas belum selesai dengan deadline besok sampai $batas_hari hari ke depan
$query_deadline = mysqli_query($koneksi, "SELECT t.id_tugas, t.judul, t.deadline, t.status, m.nama_mk,
    DATEDIFF(t.deadline, CURDATE()) AS sisa
    FROM tugas t JOIN mata_kuliah m ON m.id_mk = t.id_mk
    WHERE t.status <> 'Selesai'
      AND t.deadline BETWEEN CURDATE() + INTERVAL 1 DAY AND CURDATE() + INTERVAL $batas_hari DAY
    ORDER BY t.deadline");
$jumlah_deadline = mysqli_num_rows($query_deadline);

// Jadwal belajar hari ini
$query_jadwal = mysqli_query($koneksi, "SELECT j.topik, m.nama_mk,
    TIME_FORMAT(j.jam_mulai, '%H.%i') AS mulai,
    TIME_FORMAT(j.jam_selesai, '%H.%i') AS selesai
    FROM jadwal_belajar j JOIN mata_kuliah m ON m.id_mk = j.id_mk
    WHERE j.tanggal = CURDATE()
    ORDER BY j.jam_mulai");

// Jumlah tugas dan tugas selesai per mata kuliah
$query_matkul = mysqli_query($koneksi, "SELECT m.nama_mk,
    COUNT(t.id_tugas) AS total,
    SUM(CASE WHEN t.status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
    FROM mata_kuliah m LEFT JOIN tugas t ON t.id_mk = m.id_mk
    GROUP BY m.id_mk, m.nama_mk, m.kode_mk
    ORDER BY m.kode_mk");

// Rentang tanggal untuk keterangan daftar deadline
$rentang = date('d-M-Y', strtotime('+1 day')) . ' s/d ' . date('d-M-Y', strtotime("+$batas_hari days"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="css/index.css">
  <link rel="stylesheet" href="css/style.css">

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
      <nav aria-label="Menu utama">
        <a class="nav-item active" href="index.php" aria-current="page">Dashboard</a>
        <a class="nav-item" href="tugas/daftartugas.php">Daftar Tugas</a>
        <a class="nav-item" href="mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a class="nav-item" href="jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item" href="rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2>Dashboard</h2>
          <p class="muted">
            <?php if ($jumlah_deadline) { ?>
              Halo, Peter. Ada <?= $jumlah_deadline ?> tugas dengan deadline dalam <?= $batas_hari ?> hari ke depan.
            <?php } else { ?>
              Halo, Peter. Tidak ada tugas dengan deadline dalam <?= $batas_hari ?> hari ke depan.
            <?php } ?>
          </p>
        </div>
        <a class="btn btn-primary" href="tugas/formulirtugas.php">+ Tambah tugas</a>
      </div>

      <section class="stats" aria-label="Ringkasan tugas">
        <div class="card stat">
          <span class="stat-label">Total tugas</span>
          <strong class="stat-num"><?= $total ?></strong>
        </div>
        <div class="card stat">
          <span class="stat-label">Belum Mulai</span>
          <strong class="stat-num"><?= $jumlah_status['Belum Mulai'] ?></strong>
        </div>
        <div class="card stat">
          <span class="stat-label">Dikerjakan</span>
          <strong class="stat-num"><?= $jumlah_status['Dikerjakan'] ?></strong>
        </div>
        <div class="card stat">
          <span class="stat-label">Selesai</span>
          <strong class="stat-num"><?= $jumlah_status['Selesai'] ?></strong>
        </div>
      </section>

      <section class="deadline">
        <div class="section-head">
          <h3>Mendekati deadline</h3>
          <a class="btn btn-outline" href="tugas/daftartugas.php">Lihat semua tugas →</a>
        </div>
        <p class="muted small"><?= $rentang ?> · Tugas yang belum selesai · Terdekat lebih dahulu</p>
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
            <tbody>
              <?php if ($jumlah_deadline == 0) { ?>
                <tr>
                  <td colspan="6" class="empty">Belum ada tugas yang mendekati deadline.</td>
                </tr>
              <?php } ?>
              <?php while ($tugas = mysqli_fetch_assoc($query_deadline)) { ?>
                <tr>
                  <td><?= $tugas['judul'] ?></td>
                  <td><?= $tugas['nama_mk'] ?></td>
                  <td><?= date('d-M-Y', strtotime($tugas['deadline'])) ?></td>
                  <td><?= $tugas['sisa'] ?> hari lagi</td>
                  <td>
                    <?php if ($tugas['status'] == 'Dikerjakan') { ?>
                      <span class="badge doing">Dikerjakan</span>
                    <?php } else { ?>
                      <span class="badge">Belum Mulai</span>
                    <?php } ?>
                  </td>
                  <td><a class="link-btn" href="tugas/detailtugas.php?id=<?= $tugas['id_tugas'] ?>">Lihat →</a></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="bottom">
        <div class="card panel">
          <h3>Jadwal belajar hari ini</h3>
          <div>
            <?php if (mysqli_num_rows($query_jadwal) == 0) { ?>
              <p class="muted small">Tidak ada jadwal belajar hari ini.</p>
            <?php } ?>
            <?php while ($jadwal = mysqli_fetch_assoc($query_jadwal)) { ?>
              <p class="slot"><?= $jadwal['mulai'] ?>–<?= $jadwal['selesai'] ?> · <?= date('d-M-Y') ?></p>
              <p><?= $jadwal['topik'] ?></p>
              <p class="muted small"><?= $jadwal['nama_mk'] ?></p>
            <?php } ?>
          </div>
          <a class="btn btn-outline" href="jadwal_belajar/jadwalbelajar.php">Lihat jadwal belajar →</a>
        </div>
        <div class="card panel">
          <h3>Tugas per mata kuliah</h3>
          <ul class="course-list">
            <?php if (mysqli_num_rows($query_matkul) == 0) { ?>
              <li><span>Belum ada mata kuliah.</span></li>
            <?php } ?>
            <?php while ($matkul = mysqli_fetch_assoc($query_matkul)) { ?>
              <li>
                <strong style="font-weight:400"><?= $matkul['nama_mk'] ?></strong>
                <span><?= $matkul['total'] ?> tugas · <?= $matkul['selesai'] ?> selesai</span>
              </li>
            <?php } ?>
          </ul>
        </div>
      </section>

      <footer class="foot">
        <span>FR-06 · FR-07</span>
      </footer>
    </main>
  </div>
</body>

</html>