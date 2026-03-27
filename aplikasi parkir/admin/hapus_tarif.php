<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmtTarif = $conn->prepare("SELECT jenis_kendaraan FROM tb_tarif WHERE id_tarif = :id LIMIT 1");
$stmtTarif->execute([':id' => $id]);
$rowTarif = $stmtTarif->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("DELETE FROM tb_tarif WHERE id_tarif = :id");
$stmt->execute([':id' => $id]);
if ($rowTarif) {
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menghapus tarif {$rowTarif['jenis_kendaraan']}");
}

header("Location: tarif.php");
?>