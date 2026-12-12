<?php
// Dipakai oleh semua endpoint api/*.php
require_once __DIR__ . '/../config/helper.php';

header('Content-Type: application/json; charset=utf-8');

function response($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $message, int $status = 400): void
{
    response(['error' => $message], $status);
}

// Error database yang tidak tertangkap dikembalikan sebagai JSON, bukan halaman HTML.
set_exception_handler(function (Throwable $e) {
    if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
        fail('Data yang sama sudah ada di database.', 409);
    }
    fail('Terjadi kesalahan pada server: ' . $e->getMessage(), 500);
});

// Isi body JSON dari fetch().
function body(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function str_field(array $data, string $key): string
{
    return trim((string) ($data[$key] ?? ''));
}

function valid_date(string $dateFormat): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $dateFormat);
    return $date && $date->format('Y-m-d') === $dateFormat;
}

function matkul_exists(int $id_mk): bool
{
    $stmt = db()->prepare('SELECT 1 FROM mata_kuliah WHERE id_mk = ?');
    $stmt->execute([$id_mk]);
    return (bool) $stmt->fetchColumn();
}

$METHOD = $_SERVER['REQUEST_METHOD'];
$ID = isset($_GET['id']) ? (int) $_GET['id'] : null;
