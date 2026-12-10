<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cegah halaman privat ditampilkan kembali dari cache browser
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . $base . 'login.php');
    exit;
}
