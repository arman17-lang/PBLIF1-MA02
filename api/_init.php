<?php

// require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json; charset=utf-8');

function response($data, $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail($message, $status = 400): void
{
    response(['error' => $message], $status);
}

function body(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        fail('Invalid JSON body', 400);
    }
    return $data;
}

function str_field(array $data, string $key): string
{
    return trim((string) ($data[$key] ?? ''));
}

function valid_data(string $dateFormat): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $dateFormat);
    return $date && $date->format('Y-m-d') === $dateFormat;
}

function valid_time(string $timeFormat): bool
{
    return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $timeFormat);
}

function matkul_exists(int $userId, string $kode_matkul): bool
{
    $stmt = db()->prepare('SELECT 1 FROM mata_kuliah WHERE user_id = ? AND matkul_code = ?');
    $stmt->execute([$userId, $kode_matkul]);
    return (bool) $stmt->fetchColumn();
}

// $user = current_user();
// if ($user === null) {
//     fail('Silahkan login kembali', 401);
// }
// $USER_ID = $user['user_id'];
$METHOD = $_SERVER['REQUEST_METHOD'];
$ID = isset($_GET['id']) ? (int) $_GET['id'] : null;