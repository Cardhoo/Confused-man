<?php
/**
 * logout.php
 * ---------------------------------------------------------------
 * Hapus session lalu arahkan kembali ke halaman login.
 * ---------------------------------------------------------------
 */

session_start();
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
