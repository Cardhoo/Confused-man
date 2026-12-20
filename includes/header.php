<?php
/**
 * includes/header.php
 * ---------------------------------------------------------------
 * Bagian <head> + tag pembuka <body>.
 * Hanya memuat Bootstrap lokal dan CSS eksternal (tanpa CDN).
 *
 * Variabel opsional yang bisa di-set sebelum include:
 *   $pageTitle  : judul tab browser
 *   $activePage : id section aktif untuk navbar
 * ---------------------------------------------------------------
 */

require_once __DIR__ . '/../koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle  = $pageTitle  ?? 'Portofolio Tim — Web Pemrograman';
$activePage = $activePage ?? 'hero';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="Website portofolio kelompok mahasiswa mata kuliah Web Pemrograman. Empat anggota, satu ruang kerja.">

    <!-- Bootstrap 5 lokal + CSS eksternal milik sendiri -->
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
