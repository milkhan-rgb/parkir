<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmtUser = $conn->prepare("SELECT username FROM tb_user WHERE id_user = :id LIMIT 1");
$stmtUser->execute([':id' => $id]);
$rowUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("DELETE FROM tb_user WHERE id_user = :id");
$stmt->execute([':id' => $id]);
if ($rowUser) {
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menghapus user: {$rowUser['username']}");
}

header("Location: user.php");
?>