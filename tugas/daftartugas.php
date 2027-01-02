<?php
include '../koneksi.php';

// Ambil nilai filter dari URL (form method="GET")
$cari = isset($_GET['q']) ? trim($_GET['q']) : '';
$matkul = isset($_GET['matkul']) ? $_GET['matkul'] : '';
$filter_deadline = isset($_GET['tgl']) ? $_GET['tgl'] : '';      // today, week, month, exact
$tanggal_deadline = isset($_GET['hari']) ? $_GET['hari'] : '';   // dipakai kalau tgl = exact
$status = isset($_GET['status']) ? $_GET['status'] : '';
$urut = isset($_GET['urut']) ? $_GET['urut'] : 'aktif';
$halaman = isset($_GET['hal']) ? (int) $_GET['hal'] : 1;
$per_halaman = 8;
$daftar_status = ['Belum Mulai', 'Dikerjakan', 'Selesai'];

// Susun WHERE sesuai filter yang diisi
$where = "WHERE 1=1";
if ($cari != '') {
  $where .= " AND t.judul LIKE '%" . mysqli_real_escape_string($koneksi, $cari) . "%'";
}
if ($matkul != '') {
  $where .= " AND m.nama_mk = '$matkul'";
}
if ($filter_deadline == 'today') {
  $where .= " AND t.deadline = CURDATE()";
} elseif ($filter_deadline == 'week') {
  $where .= " AND t.deadline BETWEEN CURDATE() AND CURDATE() + INTERVAL 7 DAY";
} elseif ($filter_deadline == 'month') {
  $where .= " AND YEAR(t.deadline) = YEAR(CURDATE()) AND MONTH(t.deadline) = MONTH(CURDATE())";
} elseif ($filter_deadline == 'exact' && $tanggal_deadline != '') {
  $where .= " AND t.deadline = '$tanggal_deadline'";
}
$from = "FROM tugas t JOIN mata_kuliah m ON m.id_mk = t.id_mk";

// Jumlah tugas per status (untuk tombol status), sebelum filter status diterapkan
$jumlah_status = ['Belum Mulai' => 0, 'Dikerjakan' => 0, 'Selesai' => 0];
$query_status = mysqli_query($koneksi, "SELECT t.status, COUNT(*) AS jumlah $from $where GROUP BY t.status");
while ($baris = mysqli_fetch_assoc($query_status)) {
  $jumlah_status[$baris['status']] = $baris['jumlah'];
}
$jumlah_semua = array_sum($jumlah_status);

// Terapkan filter status
if ($status != '') {
  $where .= " AND t.status = '$status'";
}

// Urutan
if ($urut == 'jauh') {
  $order = "t.deadline DESC";
} elseif ($urut == 'prioritas') {
  $order = "FIELD(t.prioritas, 'Tinggi', 'Sedang', 'Rendah'), t.deadline";
} elseif ($urut == 'judul') {
  $order = "t.judul";
} else {
  // Tugas aktif dahulu (deadline terdekat), lalu yang selesai (terbaru dahulu)
  $order = "t.status = 'Selesai', CASE WHEN t.status = 'Selesai' THEN NULL ELSE t.deadline END, t.deadline DESC";
}

// Halaman
$query_total = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah $from $where");
$total = mysqli_fetch_assoc($query_total)['jumlah'];
$jumlah_halaman = max(1, ceil($total / $per_halaman));
$halaman = max(1, min($halaman, $jumlah_halaman));
$mulai = ($halaman - 1) * $per_halaman;

$query = mysqli_query($koneksi, "SELECT t.*, m.nama_mk $from $where ORDER BY $order LIMIT $mulai, $per_halaman");

// Pilihan mata kuliah untuk filter
$query_matkul = mysqli_query($koneksi, "SELECT nama_mk FROM mata_kuliah ORDER BY nama_mk");

// Total seluruh tugas di database (untuk pesan "Belum ada tugas")
$query_semua = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tugas");
$total_semua_tugas = mysqli_fetch_assoc($query_semua)['jumlah'];

// Ringkasan filter yang aktif
$ringkasan = [];
if ($cari != '')
  $ringkasan[] = "Judul: “" . $cari . "”";
if ($matkul != '')
  $ringkasan[] = "Mata kuliah: $matkul";
if ($status != '')
  $ringkasan[] = "Status: $status";
if ($filter_deadline == 'today')
  $ringkasan[] = "Deadline: Hari ini";
if ($filter_deadline == 'week')
  $ringkasan[] = "Deadline: 7 hari ke depan";
if ($filter_deadline == 'month')
  $ringkasan[] = "Deadline: Bulan ini";
if ($filter_deadline == 'exact' && $tanggal_deadline != '')
  $ringkasan[] = "Deadline: " . date('d-M-Y', strtotime($tanggal_deadline));

// Buat link yang tetap membawa filter sekarang, hanya mengubah sebagian nilai
function link_filter($ubah)
{
  return 'daftartugas.php?' . http_build_query(array_merge($_GET, $ubah));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar tugas · Aplikasi daftar tugas dan belajar mahasiswa</title>
  <link rel="stylesheet" href="../css/daftartugas.css">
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
        <a class="nav-item active" href="daftartugas.php" aria-current="page">Daftar Tugas</a>
        <a class="nav-item" href="../mata_kuliah/matakuliah.php">Mata kuliah</a>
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
          <h2>Daftar tugas</h2>
          <p class="muted">Cari, filter, dan kelola seluruh tugas kuliahmu.</p>
        </div>
        <a href="formulirtugas.php" class="btn btn-primary">+ Tambah tugas</a>
      </div>

      <form id="filter" class="filters" method="GET" action="daftartugas.php" aria-label="Pencarian dan filter">
        <input type="hidden" name="status" value="<?= $status ?>">
        <div class="filter-grid">
          <label>Cari judul tugas
            <input name="q" type="search" value="<?= $cari ?>" placeholder="Masukkan judul tugas…" autocomplete="off">
          </label>
          <label>Mata kuliah
            <select name="matkul" class="auto-submit">
              <option value="">Semua mata kuliah</option>
              <?php while ($pilihan_matkul = mysqli_fetch_assoc($query_matkul)) { ?>
                <option value="<?= $pilihan_matkul['nama_mk'] ?>" <?= $pilihan_matkul['nama_mk'] == $matkul ? 'selected' : '' ?>><?= $pilihan_matkul['nama_mk'] ?></option>
              <?php } ?>
            </select>
          </label>
          <label>Deadline
            <select name="tgl" class="auto-submit">
              <option value="">Semua tanggal</option>
              <option value="today" <?= $filter_deadline == 'today' ? 'selected' : '' ?>>Hari ini</option>
              <option value="week" <?= $filter_deadline == 'week' ? 'selected' : '' ?>>7 hari ke depan</option>
              <option value="month" <?= $filter_deadline == 'month' ? 'selected' : '' ?>>Bulan ini</option>
              <option value="exact" <?= $filter_deadline == 'exact' ? 'selected' : '' ?>>Tanggal tertentu…</option>
            </select>
          </label>
          <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="daftartugas.php" class="btn btn-secondary">Reset</a>
          </div>
        </div>
        <?php if ($filter_deadline == 'exact') { ?>
          <label class="day-wrap">Pilih tanggal deadline
            <input name="hari" type="date" value="<?= $tanggal_deadline ?>" class="auto-submit">
          </label>
        <?php } ?>
        <div class="status-row">
          <span>Status:</span>
          <div class="chips">
            <a class="chip" href="<?= link_filter(['status' => '', 'hal' => 1]) ?>"
              aria-pressed="<?= $status == '' ? 'true' : 'false' ?>">Semua (<?= $jumlah_semua ?>)</a>
            <?php foreach ($daftar_status as $nama_status) { ?>
              <a class="chip" href="<?= link_filter(['status' => $nama_status, 'hal' => 1]) ?>"
                aria-pressed="<?= $status == $nama_status ? 'true' : 'false' ?>"><?= $nama_status ?>
                (<?= $jumlah_status[$nama_status] ?>)</a>
            <?php } ?>
          </div>
        </div>
      </form>

      <div class="result-bar">
        <strong><?= $total ?> tugas ditampilkan</strong>
        <label class="sort">Urutkan:
          <select name="urut" form="filter" class="auto-submit">
            <option value="aktif" <?= $urut == 'aktif' ? 'selected' : '' ?>>Tugas aktif dahulu, deadline terdekat</option>
            <option value="jauh" <?= $urut == 'jauh' ? 'selected' : '' ?>>Deadline terjauh</option>
            <option value="prioritas" <?= $urut == 'prioritas' ? 'selected' : '' ?>>Prioritas tertinggi</option>
            <option value="judul" <?= $urut == 'judul' ? 'selected' : '' ?>>Judul A–Z</option>
          </select>
        </label>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Judul tugas</th>
              <th>Mata kuliah</th>
              <th>Deadline</th>
              <th>Prioritas</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($total == 0 && $total_semua_tugas == 0) { ?>
              <tr>
                <td class="empty" colspan="6">
                  <p>Belum ada tugas.</p>
                  <p>Pilih “+ Tambah tugas” untuk memulai.</p>
                </td>
              </tr>
            <?php } elseif ($total == 0) { ?>
              <tr>
                <td class="empty" colspan="6">
                  <p>
                    <?= $cari != '' ? 'Pencarian: “' . $cari . '” · Tidak ada tugas ditemukan.' : 'Tidak ada tugas yang cocok dengan filter.' ?>
                  </p>
                  <p>Coba kata kunci lain atau reset pencarian dan filter.</p>
                  <a class="link" href="daftartugas.php">Reset pencarian dan filter →</a>
                </td>
              </tr>
            <?php } ?>
            <?php
            $judul_hasil = [];
            while ($data = mysqli_fetch_assoc($query)) {
              $judul_hasil[] = $data['judul'];
              ?>
              <tr>
                <td class="judul"><?= $data['judul'] ?></td>
                <td><?= $data['nama_mk'] ?></td>
                <td><?= date('d-M-Y', strtotime($data['deadline'])) ?></td>
                <td><?= $data['prioritas'] ?></td>
                <td><?= $data['status'] ?></td>
                <td>
                  <a class="link" href="detailtugas.php?id=<?= $data['id_tugas'] ?>">Lihat</a><span class="sep">·</span>
                  <a class="link" href="formulirtugas.php?id=<?= $data['id_tugas'] ?>">Edit</a><span class="sep">·</span>
                  <a class="link btn-hapus" href="hapustugas.php?id=<?= $data['id_tugas'] ?>">Hapus</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <div class="pager">
        <span>
          <?= $total ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($judul_hasil)) . " dari $total tugas" : 'Menampilkan 0 tugas' ?>
        </span>
        <div class="pages">
          <?php if ($halaman > 1) { ?>
            <a href="<?= link_filter(['hal' => $halaman - 1]) ?>">‹ Sebelumnya</a>
          <?php } else { ?>
            <span class="disabled">‹ Sebelumnya</span>
          <?php } ?>
          <?php for ($i = 1; $i <= $jumlah_halaman; $i++) { ?>
            <?php if ($i == $halaman) { ?>
              <span aria-current="page">[ <?= $i ?> ]</span>
            <?php } else { ?>
              <a href="<?= link_filter(['hal' => $i]) ?>"><?= $i ?></a>
            <?php } ?>
          <?php } ?>
          <?php if ($halaman < $jumlah_halaman) { ?>
            <a href="<?= link_filter(['hal' => $halaman + 1]) ?>">Berikutnya ›</a>
          <?php } else { ?>
            <span class="disabled">Berikutnya ›</span>
          <?php } ?>
        </div>
      </div>

      <section class="panel">
        <h3>Ringkasan pencarian dan filter</h3>
        <p class="info">
          <?php if (!$ringkasan) { ?>
            Tidak ada filter aktif. Menampilkan seluruh tugas (<?= $total_semua_tugas ?>).
          <?php } elseif ($total == 0) { ?>
            <?= implode(' · ', $ringkasan) ?> — tidak ada tugas ditemukan.
          <?php } else { ?>
            <?= implode(' · ', $ringkasan) ?> — <?= $total ?>
            hasil<?= $total <= 3 ? ': ' . implode(', ', $judul_hasil) : '' ?>.
          <?php } ?>
        </p>
      </section>

      <footer class="foot">
        <span>FR-02 · FR-04 · FR-05</span>
      </footer>
    </main>
  </div>

  <script>
    // Kirim form filter otomatis saat pilihan mata kuliah, deadline, tanggal, atau urutan diganti
    document.querySelectorAll('.auto-submit').forEach(input => {
      input.addEventListener('change', function () {
        document.getElementById('filter').submit();
      });
    });

    // Konfirmasi sebelum menghapus tugas
    document.querySelectorAll('.btn-hapus').forEach(link => {
      link.addEventListener('click', function (event) {
        if (!confirm('Yakin ingin menghapus tugas ini?')) {
          event.preventDefault(); // batal: link tidak dibuka
        }
      });
    });
  </script>
</body>

</html>