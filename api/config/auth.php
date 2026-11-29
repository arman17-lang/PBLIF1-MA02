<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}


function tanggal_id(?DateTimeInterface $date = null): string
{
    $date = $date ?? new DateTime();
    $day = [
        'Minggu',
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu'
    ];
    $month = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $day[(int) $date->format('w')] . ', ' . (int) $date->format('j') . ' ' . $month[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
}

function semester_akademik(?DateTimeInterface $date = null): string
{
    $date = $date ?? new DateTime();
    $year = (int) $date->format('Y');
    $month = (int) $date->format('n');
    if ($month >= 1 && $month <= 6) {
        return 'Genap ' . ($year - 1) . '/' . $year;
    } else {
        return 'Ganjil ' . $year . '/' . ($year + 1);
    }
}

function current_user(): ?array 
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->execute(['id' => $_SESSION['user_id']]);
            $user = $stmt->fetch() ?: null;
        }
    }
    return $user;
}

function required_login(string $root = ''): array
{
    $user = current_user();
    if ($user === null) {
        header('Location: ' . $root . 'login.php');
        exit;
    }
    return $user;
}