<?php
include '../koneksi.php';

// Minggu yang ditampilkan: ?minggu=YYYY-MM-DD, dihitung mulai hari Senin. Default: minggu ini.
$acuan = isset($_GET['minggu']) && $_GET['minggu'] != '' ? $_GET['minggu'] : date('Y-m-d');
// Kalau isinya bukan tanggal (mis. ?minggu=abc), kembali ke minggu ini
if (strtotime($acuan) === false) {
  $acuan = date('Y-m-d');
}
$senin = date('Y-m-d', strtotime('monday this week', strtotime($acuan)));
$minggu = date('Y-m-d', strtotime("$senin +6 days"));
$senin_lalu = date('Y-m-d', strtotime("$senin -7 days"));
$senin_depan = date('Y-m-d', strtotime("$senin +7 days"));

// Label rentang, mis. "14-Dec-2026 s/d 20-Dec-2026"
$rentang = date('d-M-Y', strtotime($senin)) . ' s/d ' . date('d-M-Y', strtotime($minggu));

// Jadwal dalam minggu ini
$query = mysqli_query($koneksi, "SELECT j.*, m.nama_mk, m.kode_mk,
    TIME_FORMAT(j.jam_mulai, '%H.%i') AS mulai,
    TIME_FORMAT(j.jam_selesai, '%H.%i') AS selesai,
    TIMESTAMPDIFF(MINUTE, j.jam_mulai, j.jam_selesai) AS durasi
    FROM jadwal_belajar j JOIN mata_kuliah m ON m.id_mk = j.id_mk
    WHERE j.tanggal BETWEEN '$senin' AND '$minggu'
    ORDER BY j.tanggal, j.jam_mulai");
$daftar = [];
while ($data = mysqli_fetch_assoc($query)) {
  $daftar[] = $data;
}

// Sesi yang dipilih lewat "Lihat" (?id=...). Detail hanya tampil kalau ada yang dipilih.
$id_dipilih = isset($_GET['id']) ? $_GET['id'] : null;
$dipilih = null;
foreach ($daftar as $jadwal) {
  if ($jadwal['id_jadwal'] == $id_dipilih) {
    $dipilih = $jadwal;
  }
}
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
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <div class="page-head">
        <div>
          <h2 class="page-title">Jadwal belajar</h2>
          <p class="page-desc">Atur waktu belajar per topik dan mata kuliah.</p>
        </div>
        <a href="formulirjadwal.php?tanggal=<?= $senin <= date('Y-m-d') && date('Y-m-d') <= $minggu ? date('Y-m-d') : $senin ?>"
          class="btn btn-primary">+ Tambah jadwal</a>
      </div>

      <div class="toolbar">
        <div class="week-nav">
          <a class="btn btn-secondary btn-icon" href="jadwalbelajar.php?minggu=<?= $senin_lalu ?>"
            aria-label="Minggu sebelumnya">‹</a>
          <strong><?= $rentang ?></strong>
          <a class="btn btn-secondary btn-icon" href="jadwalbelajar.php?minggu=<?= $senin_depan ?>"
            aria-label="Minggu berikutnya">›</a>
          <a class="btn btn-secondary" href="jadwalbelajar.php">Hari ini</a>
        </div>
        <p class="meta">Tampilan daftar · <?= count($daftar) ?> sesi belajar</p>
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
          <tbody>
            <?php if (!$daftar) { ?>
              <tr>
                <td class="kosong" colspan="5">Belum ada sesi belajar minggu ini. Pilih + Tambah jadwal untuk membuat
                  sesi.</td>
              </tr>
            <?php } ?>
            <?php foreach ($daftar as $jadwal) { ?>
              <tr class="<?= $dipilih && $jadwal['id_jadwal'] == $dipilih['id_jadwal'] ? 'selected' : '' ?>">
                <td class="tgl"><?= date('d-M-Y', strtotime($jadwal['tanggal'])) ?></td>
                <td><?= $jadwal['mulai'] ?>–<?= $jadwal['selesai'] ?></td>
                <td><?= $jadwal['topik'] ?></td>
                <td><?= $jadwal['nama_mk'] ?></td>
                <td class="aksi">
                  <a class="link-btn"
                    href="jadwalbelajar.php?minggu=<?= $senin ?>&id=<?= $jadwal['id_jadwal'] ?>">Lihat</a><span
                    class="sep">·</span>
                  <a class="link-btn" href="formulirjadwal.php?id=<?= $jadwal['id_jadwal'] ?>">Edit</a><span
                    class="sep">·</span>
                  <a class="link-btn btn-hapus" href="hapusjadwal.php?id=<?= $jadwal['id_jadwal'] ?>">Hapus</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <section class="detail">
        <?php if (!$dipilih) { ?>
          <p class="kosong-detail">Pilih sesi dari daftar untuk melihat detail jadwal.</p>
        <?php } else { ?>
          <h3>Detail jadwal · <?= $dipilih['topik'] ?></h3>
          <dl class="detail-grid">
            <div>
              <dt>Hari / tanggal</dt>
              <dd><?= date('d-M-Y', strtotime($dipilih['tanggal'])) ?></dd>
            </div>
            <div>
              <dt>Waktu mulai–selesai</dt>
              <dd><?= $dipilih['mulai'] ?>–<?= $dipilih['selesai'] ?> (<?= $dipilih['durasi'] ?> menit)</dd>
            </div>
            <div>
              <dt>Mata kuliah</dt>
              <dd><?= $dipilih['nama_mk'] ?> (<?= $dipilih['kode_mk'] ?>)</dd>
            </div>
          </dl>
          <div class="actions">
            <a class="btn btn-primary" href="formulirjadwal.php?id=<?= $dipilih['id_jadwal'] ?>">Edit jadwal</a>
            <a class="btn btn-secondary btn-hapus" href="hapusjadwal.php?id=<?= $dipilih['id_jadwal'] ?>">Hapus jadwal</a>
          </div>
        <?php } ?>
      </section>

      <footer class="foot">
        <span>FR-03</span>
      </footer>
    </main>
  </div>

  <script>
    // Konfirmasi sebelum menghapus jadwal
    document.querySelectorAll('.btn-hapus').forEach(link => {
      link.addEventListener('click', function (event) {
        if (!confirm('Yakin ingin menghapus jadwal ini?')) {
          event.preventDefault(); // batal: link tidak dibuka
        }
      });
    });
  </script>
</body>

</html>