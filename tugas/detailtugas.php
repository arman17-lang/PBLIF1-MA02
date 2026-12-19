<?php
include '../koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$query = mysqli_query($koneksi, "SELECT t.*, m.nama_mk, m.kode_mk
    FROM tugas t JOIN mata_kuliah m ON m.id_mk = t.id_mk
    WHERE t.id_tugas = '$id'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
  echo "<script>alert('Tugas tidak ditemukan!'); window.location='daftartugas.php';</script>";
  exit;
}

// Jadwal belajar untuk mata kuliah tugas ini
$id_mk = $data['id_mk'];
$query_jadwal = mysqli_query($koneksi, "SELECT topik, tanggal,
    TIME_FORMAT(jam_mulai, '%H.%i') AS jam_mulai,
    TIME_FORMAT(jam_selesai, '%H.%i') AS jam_selesai
    FROM jadwal_belajar WHERE id_mk = '$id_mk' ORDER BY tanggal, jam_mulai");

// Hitung mundur: selisih hari dari hari ini ke deadline (negatif = terlambat)
$hari_ini = new DateTime('today');
$deadline = new DateTime($data['deadline']);
$sisa = (int) $hari_ini->diff($deadline)->format('%r%a');
$selesai = $data['status'] == 'Selesai';
$teks_deadline = 'Deadline ' . $deadline->format('d-M-Y') . '.';

if ($selesai) {
  $judul_hitung = 'Selesai';
  $kelas_hitung = 'done';
} elseif ($sisa < 0) {
  $judul_hitung = 'Terlambat ' . abs($sisa) . ' hari';
  $kelas_hitung = 'late';
} elseif ($sisa == 0) {
  $judul_hitung = 'Hari ini';
  $kelas_hitung = '';
} else {
  $judul_hitung = "$sisa hari lagi";
  $kelas_hitung = '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail tugas · <?= $data['judul'] ?></title>
  <link rel="stylesheet" href="../css/detailtugas.css">
  <link rel="stylesheet" href="../css/style.css">

</head>

<body>
  <header class="topbar">
    <div>
      <h1 class="app-title">Aplikasi daftar tugas dan belajar mahasiswa</h1>
      <p class="muted small">Ruang mahasiswa</p>
    </div>
    <div class="user">
      <strong>Peter Parker</strong>
      <span class="muted small">Informatika · Semester 3</span>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <p class="muted small side-label">Ruang mahasiswa</p>
      <nav>
        <a class="nav-item" href="../index.php">Dashboard</a>
        <a class="nav-item active" href="daftartugas.php">Daftar Tugas</a>
        <a class="nav-item" href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
        <a class="nav-item" href="../jadwal_belajar/jadwalbelajar.php">Jadwal Belajar</a>
        <a class="nav-item" href="../rekap/rekaptugas.php">Rekap</a>
      </nav>
      <div class="side-foot muted small">
        <p>Semester ganjil 2026/2027</p>
        <p><?= date('j F Y') ?></p>
      </div>
    </aside>

    <main class="content">
      <p class="breadcrumb muted small"><a href="daftartugas.php">Daftar tugas</a> / <?= $data['judul'] ?></p>
      <h2 class="page-title">Detail tugas</h2>
      <p class="muted">Seluruh informasi tugas dan rencana belajar terkait.</p>

      <div class="grid">
        <section class="card task-card">
          <div class="task-head">
            <h3><?= $data['judul'] ?></h3>
            <span class="badge" data-status="<?= $data['status'] ?>"><?= $data['status'] ?></span>
          </div>
          <hr>
          <dl class="meta">
            <div>
              <dt>Mata kuliah</dt>
              <dd><?= $data['nama_mk'] ?> (<?= $data['kode_mk'] ?>)</dd>
            </div>
            <div>
              <dt>Prioritas</dt>
              <dd><?= $data['prioritas'] ?></dd>
            </div>
            <div>
              <dt>Tanggal diberikan</dt>
              <dd><?= date('d-M-Y', strtotime($data['tgl_diberikan'])) ?></dd>
            </div>
            <div>
              <dt>Deadline</dt>
              <dd><?= date('d-M-Y', strtotime($data['deadline'])) ?></dd>
            </div>
          </dl>
          <div class="note">
            <p class="muted small">Catatan</p>
            <p><?= $data['catatan'] ? nl2br($data['catatan']) : '–' ?></p>
          </div>
          <div class="actions">
            <a class="btn primary" href="formulirtugas.php?id=<?= $data['id_tugas'] ?>">Edit tugas</a>
            <?php if ($data['status'] != 'Selesai') { ?>
              <a class="btn btn-selesai" href="selesaitugas.php?id=<?= $data['id_tugas'] ?>">✓ Tandai selesai</a>
            <?php } ?>
            <a class="btn btn-hapus" href="hapustugas.php?id=<?= $data['id_tugas'] ?>">Hapus tugas</a>
          </div>
        </section>

        <aside class="side-cards">
          <section class="card countdown <?= $kelas_hitung ?>">
            <h3><?= $judul_hitung ?></h3>
            <p><?= $teks_deadline ?> <?= $selesai ? 'Tugas sudah selesai.' : 'Tugas belum selesai.' ?></p>
          </section>

          <section class="card">
            <h3>Jadwal belajar terkait</h3>
            <div>
              <?php if (mysqli_num_rows($query_jadwal) == 0) { ?>
                <p class="muted small">Belum ada jadwal belajar untuk mata kuliah ini.</p>
              <?php } ?>
              <?php while ($jadwal = mysqli_fetch_assoc($query_jadwal)) { ?>
                <p class="strong"><?= $jadwal['topik'] ?></p>
                <p><?= date('d-M-Y', strtotime($jadwal['tanggal'])) ?></p>
                <p><?= $jadwal['jam_mulai'] ?>–<?= $jadwal['jam_selesai'] ?></p>
              <?php } ?>
            </div>
            <a class="btn" href="../jadwal_belajar/jadwalbelajar.php">Lihat jadwal →</a>
          </section>
        </aside>
      </div>

      <a class="btn back" href="daftartugas.php">← Kembali ke daftar tugas</a>

      <footer class="foot muted small">
        <span>FR-02</span>
      </footer>
    </main>
  </div>

  <script>
    // Konfirmasi sebelum menandai tugas selesai
    document.querySelectorAll('.btn-selesai').forEach(link => {
      link.addEventListener('click', function (event) {
        if (!confirm('Tandai tugas ini sudah selesai?')) {
          event.preventDefault(); // batal: link tidak dibuka
        }
      });
    });

    // Konfirmasi sebelum menghapus tugas
    document.querySelectorAll('.btn-hapus').forEach(link => {
      link.addEventListener('click', function (event) {
        if (!confirm('Hapus tugas ini? Tugas akan dihapus dan tidak bisa dikembalikan. Jadwal belajar terkait tetap tersimpan.')) {
          event.preventDefault(); // batal: link tidak dibuka
        }
      });
    });
  </script>
</body>

</html>