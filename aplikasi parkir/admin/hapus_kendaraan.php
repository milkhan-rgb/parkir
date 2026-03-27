<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmtK = $conn->prepare("SELECT plat_nomor FROM tb_kendaraan WHERE id_kendaraan = :id LIMIT 1");
$stmtK->execute([':id' => $id]);
$rowK = $stmtK->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("DELETE FROM tb_kendaraan WHERE id_kendaraan = :id");
$stmt->execute([':id' => $id]);
if ($rowK) {
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menghapus kendaraan {$rowK['plat_nomor']}");
}

header("Location: kendaraan.php?status=Data berhasil dihapus");
?>