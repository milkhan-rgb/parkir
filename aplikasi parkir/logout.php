<?php
session_start();
include 'koneksi.php';
include 'log_helper.php';

if (isset($_SESSION['id_user'])) {
    $role = (string)($_SESSION['role'] ?? '-');
    log_aktivitas($conn, (int)$_SESSION['id_user'], 'Logout dari sistem sebagai ' . $role);
}

session_destroy();
header("Location: login.php");
?>