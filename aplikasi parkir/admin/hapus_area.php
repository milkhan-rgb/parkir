<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmtArea = $conn->prepare("SELECT nama_area FROM tb_area_parkir WHERE id_area = :id LIMIT 1");
$stmtArea->execute([':id' => $id]);
$rowArea = $stmtArea->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("DELETE FROM tb_area_parkir WHERE id_area = :id");
$stmt->execute([':id' => $id]);
if ($rowArea) {
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menghapus area parkir {$rowArea['nama_area']}");
}

header("Location: area.php");
?>