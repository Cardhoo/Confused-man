<?php
/**
 * koneksi.php
 * ---------------------------------------------------------------
 * Koneksi database MySQLi + fungsi e() untuk escape output HTML.
 * Dipakai oleh semua halaman (beranda, registrasi, login, dashboard).
 * ---------------------------------------------------------------
 */

// Agar mysqli mengembalikan false saat gagal (pola dasar), bukan exception
mysqli_report(MYSQLI_REPORT_OFF);

$host    = 'localhost';
$user    = 'root';
$pass    = '';
$nama_db = 'portofolio_tim';

$conn = mysqli_connect($host, $user, $pass, $nama_db);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

/**
 * Escape output sebelum dicetak ke HTML (anti XSS).
 */
function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
