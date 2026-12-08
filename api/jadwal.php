<?php
require __DIR__ . '/_init.php';

const SELECT_JADWAL = "SELECT j.id_jadwal, j.id_mk, m.kode_mk, m.nama_mk,j.topik, j.tanggal, 
                            TIME_FORMAT(J.jam_mulai, '%H:%i') AS jam_mulai, 
                            TIME_FORMAT(J.jam_selesai, '%H:%i') AS jam_selesai
                        FROM jadwal_belajar j
                        JOIN mata_kuliah m ON m.id_mk = j.id_mk";


function ambil_jadwal(int $id): ?array
{
    $stmt = db()->prepare(SELECT_JADWAL . " WHERE j.id_jadwal = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function isian_jadwal(): array
{
    $input = body();
    $jadwal = [
        'id_mk' => (int) ($input['id_mk'] ?? 0),
        'topik' => trim((string) ($input['topik'] ?? '')),
        'tanggal' => trim((string) ($input['tanggal'] ?? '')),
        'jam_mulai' => trim((string) ($input['jam_mulai'] ?? '')),
        'jam_selesai' => trim((string) ($input['jam_selesai'] ?? '')),
    ];
    if (!$jadwal['id_mk'] || !$jadwal['topik'] || !$jadwal['tanggal'] || !$jadwal['jam_mulai'] || !$jadwal['jam_selesai']) {
        fail('Semua field wajib diisi', 400);
    }
    if ($jadwal['jam_mulai'] >= $jadwal['jam_selesai']) {
        fail('Jam mulai harus lebih awal dari jam selesai', 400);
    }
    return $jadwal;

}

switch ($METHOD) {
    case 'GET':
        if ($ID === null) {
            $stmt = db()->query(SELECT_JADWAL . " ORDER BY j.tanggal, j.jam_mulai");
            response($stmt->fetchAll());
        }
        $jadwal = ambil_jadwal($ID);
        if (!$jadwal) {
            fail('Jadwal tidak ditemukan', 404);
        }
        response($jadwal);
    case 'POST':
        $jadwal = isian_jadwal();
        $stmt = db()->prepare("INSERT INTO jadwal_belajar (id_mk, topik, tanggal, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$jadwal['id_mk'], $jadwal['topik'], $jadwal['tanggal'], $jadwal['jam_mulai'], $jadwal['jam_selesai']]);
        response(['message' => 'Jadwal berhasil ditambahkan', 'id_jadwal' => db()->lastInsertId()], 201);
    case 'PUT':
        if ($ID === null) {
            fail('ID jadwal wajib disertakan', 400);
        }
        $jadwal = ambil_jadwal($ID);
        if (!$jadwal) {
            fail('Jadwal tidak ditemukan', 404);
        }
        $data = isian_jadwal();
        $stmt = db()->prepare("UPDATE jadwal_belajar SET id_mk = ?, topik = ?, tanggal = ?, jam_mulai = ?, jam_selesai = ? WHERE id_jadwal = ?");
        $stmt->execute([$data['id_mk'], $data['topik'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'], $ID]);
        response(['message' => 'Jadwal berhasil diperbarui']);
    case 'DELETE':
        if ($ID === null) {
            fail('ID jadwal wajib disertakan', 400);
        }
        $jadwal = ambil_jadwal($ID);
        if (!$jadwal) {
            fail('Jadwal tidak ditemukan', 404);
        }
        $stmt = db()->prepare("DELETE FROM jadwal_belajar WHERE id_jadwal = ?");
        $stmt->execute([$ID]);
        response(['message' => true]);

    default:
        fail('Metode HTTP tidak didukung', 405);
}