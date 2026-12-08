<?php
require_once __DIR__ . '/db.php';

// Escape untuk output HTML.
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// "Minggu, 29 November 2026"
function tanggal_id(?DateTimeInterface $d = null): string
{
    $d = $d ?? new DateTime();
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $hari[(int) $d->format('w')] . ', ' . (int) $d->format('j') . ' ' . $bulan[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
}

// Semester ganjil: Agustus–Januari, genap: Februari–Juli.
function semester_akademik(?DateTimeInterface $d = null): string
{
    $d = $d ?? new DateTime();
    $y = (int) $d->format('Y');
    $m = (int) $d->format('n');
    if ($m >= 8)
        return "Semester ganjil $y/" . ($y + 1);
    if ($m === 1)
        return 'Semester ganjil ' . ($y - 1) . "/$y";
    return 'Semester genap ' . ($y - 1) . "/$y";
}
 
