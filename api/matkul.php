<?php
require __DIR__ . '/_init.php';

const SELECT_MATKUL = 'SELECT m.id_mk, m.kode_mk, m.nama_mk, m.dosen,
                              (SELECT COUNT(*) FROM tugas t WHERE t.id_mk = m.id_mk) AS jumlah_tugas,
                              (SELECT COUNT(*) FROM jadwal_belajar j WHERE j.id_mk = m.id_mk) AS jumlah_jadwal
                       FROM mata_kuliah m';

function ambil_matkul(int $id): ?array
{
    $stmt = db()->prepare(SELECT_MATKUL . ' WHERE m.id_mk = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function isian_matkul(): array
{
    $input = body();
    $matkul = [
        'kode_mk' => trim((string) ($input['kode_mk'] ?? '')),
        'nama_mk' => trim((string) ($input['nama_mk'] ?? '')),
        'dosen' => trim((string) ($input['dosen'] ?? '')) ?: '-',
    ];
    if (!$matkul['kode_mk'] || !$matkul['nama_mk'] || !$matkul['dosen']) {
        fail('Semua field wajib diisi', 400);
    }
    $stmt = db()->prepare('SELECT nama_mk FROM mata_kuliah WHERE kode_mk = ? AND id_mk <> ?');
    $stmt->execute([$matkul['kode_mk'], $id ?? 0]);
    if ($duplicate = $stmt->fetchColumn())
        fail("Kode {$matkul['kode_mk']} sudah digunakan oleh $duplicate.");
    return $matkul;
}

switch ($METHOD) {
    case 'GET':
        if ($ID === null) {
            $stmt = db()->query(SELECT_MATKUL . " ORDER BY m.kode_mk");
            response($stmt->fetchAll());
        }
        $matkul = ambil_matkul($ID);
        if (!$matkul) {
            fail('Mata kuliah tidak ditemukan', 404);
        }
        response($matkul);

    case 'POST':
        $matkul = isian_matkul();
        $stmt = db()->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, dosen) VALUES (?, ?, ?)");
        $stmt->execute([$matkul['kode_mk'], $matkul['nama_mk'], $matkul['dosen']]);
        response(['message' => 'Mata kuliah berhasil ditambahkan', 'id_matkul' => db()->lastInsertId()], 201);

    case 'PUT':
        if ($ID === null) {
            fail('ID mata kuliah wajib disertakan', 400);
        }
        $matkul = ambil_matkul($ID);
        if (!$matkul) {
            fail('Mata kuliah tidak ditemukan', 404);
        }
        $data = isian_matkul();
        $stmt = db()->prepare("UPDATE mata_kuliah SET kode_mk = ?, nama_mk = ?, dosen = ? WHERE id_mk = ?");
        $stmt->execute([$data['kode_mk'], $data['nama_mk'], $data['dosen'], $ID]);
        response(['message' => 'Mata kuliah berhasil diperbarui']);

    case 'DELETE':
        if ($ID === null) {
            fail('ID mata kuliah wajib disertakan', 400);
        }
        $matkul = ambil_matkul($ID);
        if (!$matkul) {
            fail('Mata kuliah tidak ditemukan', 404);
        }
        $stmt = db()->prepare("DELETE FROM mata_kuliah WHERE id_mk = ?");
        $stmt->execute([$ID]);
        response(['message' => true]);

    default:
        fail('Metode HTTP tidak didukung.', 405);
}