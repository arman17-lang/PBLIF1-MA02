<?php

require __DIR__ . '/_init.php';

const PRIORITAS = ['Rendah', 'Sedang', 'Tinggi'];
const STATUS = ['Belum Mulai', 'Dikerjakan', 'Selesai'];

const SELECT_TUGAS = 'SELECT t.id_tugas, t.id_mk, m.kode_mk, m.nama_mk, t.judul, t.prioritas, t.status,
                             t.tgl_diberikan, t.deadline, t.catatan
                      FROM tugas t
                      JOIN mata_kuliah m ON m.id_mk = t.id_mk';

function ambil_tugas(int $id): ?array
{
    $stmt = db()->prepare(SELECT_TUGAS . ' WHERE t.id_tugas = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// Tabel tugas punya UNIQUE KEY pada id_mk: satu mata kuliah hanya boleh punya satu tugas.
function matkul_punya_tugas_lain(int $id_mk, ?int $id_tugas): bool
{
    $stmt = db()->prepare('SELECT 1 FROM tugas WHERE id_mk = ? AND id_tugas <> ?');
    $stmt->execute([$id_mk, $id_tugas ?? 0]);
    return (bool) $stmt->fetchColumn();
}

// Gabungkan data lama (atau default) dengan field yang dikirim, lalu cek isinya.
function isian_tugas(array $tugas, ?int $id): array
{
    $input = body();
    foreach (['judul', 'prioritas', 'status', 'tgl_diberikan', 'deadline', 'catatan'] as $key) {
        if (array_key_exists($key, $input)) {
            $tugas[$key] = trim((string) $input[$key]);
        }
    }
    if (array_key_exists('id_mk', $input)) {
        $tugas['id_mk'] = (int) $input['id_mk'];
    }
    $tugas['catatan'] = ($tugas['catatan'] ?? '') === '' ? null : $tugas['catatan'];

    if (!$tugas['judul']) {
        fail('Judul tugas wajib diisi.', 400);
    }
    if (mb_strlen($tugas['judul']) > 150) {
        fail('Judul tugas maksimal 150 karakter.', 400);
    }
    if (!$tugas['id_mk']) {
        fail('Mata kuliah wajib dipilih.', 400);
    }
    if (!matkul_exists($tugas['id_mk'])) {
        fail('Mata kuliah tidak ditemukan.', 400);
    }
    if (matkul_punya_tugas_lain($tugas['id_mk'], $id)) {
        fail('Mata kuliah ini sudah memiliki tugas. Database hanya mengizinkan satu tugas per mata kuliah.', 409);
    }
    if (!in_array($tugas['prioritas'], PRIORITAS, true)) {
        fail('Prioritas tidak valid.', 400);
    }
    if (!in_array($tugas['status'], STATUS, true)) {
        fail('Status tidak valid.', 400);
    }
    if (!valid_date($tugas['tgl_diberikan'])) {
        fail('Tanggal diberikan wajib diisi.', 400);
    }
    if (!valid_date($tugas['deadline'])) {
        fail('Deadline wajib diisi.', 400);
    }
    if ($tugas['deadline'] < $tugas['tgl_diberikan']) {
        fail('Deadline harus sama atau setelah tanggal diberikan.', 400);
    }
    return $tugas;
}

switch ($METHOD) {
    case 'GET':
        if ($ID === null) {
            $stmt = db()->query(SELECT_TUGAS . ' ORDER BY t.deadline, t.id_tugas');
            response($stmt->fetchAll());
        }
        $tugas = ambil_tugas($ID);
        if (!$tugas) {
            fail('Tugas tidak ditemukan.', 404);
        }
        $stmt = db()->prepare("SELECT id_jadwal, topik, tanggal,
                                      TIME_FORMAT(jam_mulai, '%H:%i') AS jam_mulai,
                                      TIME_FORMAT(jam_selesai, '%H:%i') AS jam_selesai
                               FROM jadwal_belajar WHERE id_mk = ?
                               ORDER BY tanggal, jam_mulai");
        $stmt->execute([$tugas['id_mk']]);
        $tugas['jadwal'] = $stmt->fetchAll();
        response($tugas);

    case 'POST':
        $tugas = isian_tugas([
            'id_mk' => 0,
            'judul' => '',
            'prioritas' => 'Sedang',
            'status' => 'Belum Mulai',
            'tgl_diberikan' => date('Y-m-d'),
            'deadline' => '',
            'catatan' => null,
        ], null);
        $stmt = db()->prepare('INSERT INTO tugas (id_mk, judul, prioritas, status, tgl_diberikan, deadline, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$tugas['id_mk'], $tugas['judul'], $tugas['prioritas'], $tugas['status'], $tugas['tgl_diberikan'], $tugas['deadline'], $tugas['catatan']]);
        response(ambil_tugas((int) db()->lastInsertId()), 201);

    case 'PUT':
        if ($ID === null) {
            fail('ID tugas wajib disertakan.', 400);
        }
        $lama = ambil_tugas($ID);
        if (!$lama) {
            fail('Tugas tidak ditemukan.', 404);
        }
        $data = isian_tugas($lama, $ID);
        $stmt = db()->prepare('UPDATE tugas SET id_mk = ?, judul = ?, prioritas = ?, status = ?, tgl_diberikan = ?, deadline = ?, catatan = ? WHERE id_tugas = ?');
        $stmt->execute([$data['id_mk'], $data['judul'], $data['prioritas'], $data['status'], $data['tgl_diberikan'], $data['deadline'], $data['catatan'], $ID]);
        response(ambil_tugas($ID));

    case 'DELETE':
        if ($ID === null) {
            fail('ID tugas wajib disertakan.', 400);
        }
        if (!ambil_tugas($ID)) {
            fail('Tugas tidak ditemukan.', 404);
        }
        $stmt = db()->prepare('DELETE FROM tugas WHERE id_tugas = ?');
        $stmt->execute([$ID]);
        response(['message' => 'Tugas berhasil dihapus.']);

    default:
        fail('Metode HTTP tidak didukung.', 405);
}
