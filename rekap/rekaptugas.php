<?php
include '../koneksi.php';

// Jumlah tugas per mata kuliah dan status.
// LEFT JOIN supaya mata kuliah yang belum punya tugas tetap muncul (dengan angka 0).
$query = mysqli_query($koneksi, "SELECT m.nama_mk,
    SUM(CASE WHEN t.status = 'Belum Mulai' THEN 1 ELSE 0 END) AS belum,
    SUM(CASE WHEN t.status = 'Dikerjakan' THEN 1 ELSE 0 END) AS dikerjakan,
    SUM(CASE WHEN t.status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
    COUNT(t.id_tugas) AS total
    FROM mata_kuliah m
    LEFT JOIN tugas t ON t.id_mk = m.id_mk
    GROUP BY m.id_mk, m.nama_mk, m.kode_mk
    ORDER BY m.kode_mk");

// Simpan per baris sekaligus hitung total keseluruhan
$rekap = [];
$jumlah = ['Belum Mulai' => 0, 'Dikerjakan' => 0, 'Selesai' => 0];
$total = 0;
while ($data = mysqli_fetch_assoc($query)) {
  $rekap[] = $data;
  $jumlah['Belum Mulai'] += $data['belum'];
  $jumlah['Dikerjakan'] += $data['dikerjakan'];
  $jumlah['Selesai'] += $data['selesai'];
  $total += $data['total'];
}

// Kelas warna batang untuk tiap status
$kelas_batang = ['Belum Mulai' => 'light', 'Dikerjakan' => 'mid', 'Selesai' => ''];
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
        <a class="nav-item" href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item active" href="rekaptugas.php" aria-current="page">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <h2 class="page-title first">Rekap tugas</h2>
      <p class="page-desc">
        Ringkasan seluruh <?= $total ?> tugas pada <?= count($rekap) ?> mata kuliah.
      </p>

      <!-- Kartu ringkasan -->
      <div class="stats">
        <div class="stat">
          <p class="label">Total tugas</p>
          <p class="value"><?= $total ?></p>
        </div>
        <?php foreach ($jumlah as $status => $jumlah_tugas) { ?>
          <div class="stat">
            <p class="label"><?= $status ?></p>
            <p class="value"><?= $jumlah_tugas ?></p>
          </div>
        <?php } ?>
      </div>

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
            <tbody>
              <?php foreach ($rekap as $baris) { ?>
                <tr>
                  <td><?= $baris['nama_mk'] ?></td>
                  <td class="num"><?= $baris['belum'] ?></td>
                  <td class="num"><?= $baris['dikerjakan'] ?></td>
                  <td class="num"><?= $baris['selesai'] ?></td>
                  <td class="num"><?= $baris['total'] ?></td>
                  <td><a href="../tugas/daftartugas.php?matkul=<?= urlencode($baris['nama_mk']) ?>">Lihat tugas →</a></td>
                </tr>
              <?php } ?>
            </tbody>
            <tfoot>
              <tr>
                <th>Total</th>
                <th class="num"><?= $jumlah['Belum Mulai'] ?></th>
                <th class="num"><?= $jumlah['Dikerjakan'] ?></th>
                <th class="num"><?= $jumlah['Selesai'] ?></th>
                <th class="num"><?= $total ?></th>
                <th></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </section>

      <div class="two-col">
        <section class="box">
          <h3>Distribusi status</h3>
          <div class="bars">
            <?php foreach ($jumlah as $status => $jumlah_tugas) { ?>
              <div class="bar-row">
                <span><?= $status ?></span>
                <div class="bar-track">
                  <div class="bar-fill <?= $kelas_batang[$status] ?>"
                    style="width: <?= $total ? $jumlah_tugas / $total * 100 : 0 ?>%"></div>
                </div>
                <span class="bar-val"><?= $jumlah_tugas ?></span>
              </div>
            <?php } ?>
          </div>
          <p class="hint">Panjang batang menunjukkan jumlah tugas.</p>
        </section>

        <section class="box">
          <h3>Progres penyelesaian</h3>
          <?php $selesai = $jumlah['Selesai']; ?>
          <div class="progress" role="progressbar" aria-label="Progres penyelesaian tugas" aria-valuemin="0"
            aria-valuemax="100" aria-valuenow="<?= round($total ? $selesai / $total * 100 : 0) ?>">
            <div class="progress-fill" style="width: <?= $total ? $selesai / $total * 100 : 0 ?>%"></div>
          </div>
        </section>
      </div>

      <footer class="foot">
        <span>FR-07</span>
      </footer>
    </main>
  </div>
</body>

</html>