<?php
include '../koneksi.php';

// Ambil semua mata kuliah beserta jumlah tugas dan jadwalnya
$query = mysqli_query($koneksi, "SELECT m.*,
    (SELECT COUNT(*) FROM tugas t WHERE t.id_mk = m.id_mk) AS jumlah_tugas,
    (SELECT COUNT(*) FROM jadwal_belajar j WHERE j.id_mk = m.id_mk) AS jumlah_jadwal
    FROM mata_kuliah m ORDER BY m.kode_mk");
$daftar = [];
while ($data = mysqli_fetch_assoc($query)) {
    $daftar[] = $data;
}

// Mata kuliah yang dipilih lewat "Lihat" (?id=...). Detail hanya tampil kalau ada yang dipilih.
$id_dipilih = isset($_GET['id']) ? $_GET['id'] : null;
$dipilih = null;
foreach ($daftar as $matkul) {
    if ($matkul['id_mk'] == $id_dipilih) {
        $dipilih = $matkul;
    }
}
$tampil_tugas = isset($_GET['tugas']);

// Tugas milik mata kuliah yang dipilih
$tugas = [];
if ($dipilih) {
    $query_tugas = mysqli_query($koneksi, "SELECT id_tugas, judul, status FROM tugas WHERE id_mk = '$id_dipilih'");
    while ($satu_tugas = mysqli_fetch_assoc($query_tugas)) {
        $tugas[] = $satu_tugas;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mata kuliah · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/matakuliah.css">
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
        <a class="nav-item" href="../index.php">Dashboard</a>
        <a class="nav-item" href="../tugas/daftartugas.php">Daftar Tugas</a>
        <a class="nav-item active" href="matakuliah.php" aria-current="page">Mata kuliah</a>
        <a class="nav-item" href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item" href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-info">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2>Mata kuliah</h2>
          <p class="muted"><?= count($daftar) ?> mata kuliah terdaftar.</p>
        </div>
        <a href="formulirmatkul.php" class="btn btn-primary">+ Tambah mata kuliah</a>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th><th>Nama mata kuliah</th><th>Dosen</th><th>Jumlah tugas</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$daftar) { ?>
              <tr><td class="empty" colspan="5">Belum ada mata kuliah. Pilih "+ Tambah mata kuliah" untuk memulai.</td></tr>
            <?php } ?>
            <?php foreach ($daftar as $matkul) { ?>
              <tr class="<?= $dipilih && $matkul['id_mk'] == $dipilih['id_mk'] ? 'selected' : '' ?>">
                <td class="kode"><?= $matkul['kode_mk'] ?></td>
                <td><?= $matkul['nama_mk'] ?></td>
                <td><?= $matkul['dosen'] ?></td>
                <td><?= $matkul['jumlah_tugas'] ?></td>
                <td>
                  <a class="link" href="matakuliah.php?id=<?= $matkul['id_mk'] ?>">Lihat</a><span class="sep">·</span>
                  <a class="link" href="formulirmatkul.php?id=<?= $matkul['id_mk'] ?>">Edit</a><span class="sep">·</span>
                  <a class="link btn-hapus" href="hapusmatkul.php?id=<?= $matkul['id_mk'] ?>">Hapus</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <section class="panel">
        <?php if (!$dipilih) { ?>
          <p class="muted">Pilih "Lihat" pada salah satu mata kuliah untuk melihat detailnya.</p>
        <?php } else {
          // Hitung jumlah tugas per status, mis. "1 Dikerjakan, 2 Selesai"
          $per_status = [];
          foreach (['Belum Mulai', 'Dikerjakan', 'Selesai'] as $status) {
              $jumlah = 0;
              foreach ($tugas as $satu_tugas) {
                  if ($satu_tugas['status'] == $status) $jumlah++;
              }
              if ($jumlah > 0) $per_status[] = "$jumlah $status";
          }
          $judul_tugas = [];
          foreach ($tugas as $satu_tugas) {
              $judul_tugas[] = $satu_tugas['judul'];
          }
        ?>
          <h3>Detail mata kuliah · <?= $dipilih['nama_mk'] ?></h3>
          <div class="fields">
            <div><small>Kode mata kuliah</small><strong><?= $dipilih['kode_mk'] ?></strong></div>
            <div><small>Nama mata kuliah</small><strong><?= $dipilih['nama_mk'] ?></strong></div>
            <div><small>Dosen</small><strong><?= $dipilih['dosen'] ?></strong></div>
          </div>
          <p class="info">Tugas terkait: <?= $tugas ? implode(' · ', $judul_tugas) : 'Belum ada tugas' ?></p>
          <p class="info muted">
            <?= $tugas ? count($tugas) . ' tugas: ' . implode(', ', $per_status) : 'Belum ada tugas' ?>
            · <?= $dipilih['jumlah_jadwal'] ?> jadwal belajar terkait
          </p>

          <?php if ($tampil_tugas && $tugas) { ?>
            <ul class="task-list">
              <?php foreach ($tugas as $satu_tugas) { ?>
                <li><a href="../tugas/detailtugas.php?id=<?= $satu_tugas['id_tugas'] ?>"><?= $satu_tugas['judul'] ?></a><span class="tag"><?= $satu_tugas['status'] ?></span></li>
              <?php } ?>
            </ul>
          <?php } ?>

          <div class="actions">
            <a class="btn btn-primary" href="formulirmatkul.php?id=<?= $dipilih['id_mk'] ?>">Edit mata kuliah</a>
            <a class="btn btn-secondary btn-hapus" href="hapusmatkul.php?id=<?= $dipilih['id_mk'] ?>">Hapus mata kuliah</a>
            <?php if ($tampil_tugas) { ?>
              <a class="btn btn-secondary" href="matakuliah.php?id=<?= $dipilih['id_mk'] ?>">Sembunyikan tugas</a>
            <?php } else { ?>
              <a class="btn btn-secondary" href="matakuliah.php?id=<?= $dipilih['id_mk'] ?>&tugas=1">Lihat tugas terkait →</a>
            <?php } ?>
          </div>
        <?php } ?>
      </section>

      <footer class="foot">
        <span>FR-01</span>
      </footer>
    </main>
  </div>

  <script>
    // Konfirmasi sebelum menghapus mata kuliah
    document.querySelectorAll('.btn-hapus').forEach(link => {
      link.addEventListener('click', function (event) {
        if (!confirm('Hapus mata kuliah ini?')) {
          event.preventDefault(); // batal: link tidak dibuka
        }
      });
    });
  </script>
</body>
</html>
