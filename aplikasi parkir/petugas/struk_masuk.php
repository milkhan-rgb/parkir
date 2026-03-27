<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("
    SELECT t.id_parkir, t.waktu_masuk, k.plat_nomor, k.jenis_kendaraan, a.nama_area, u.nama_lengkap
    FROM tb_transaksi t
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN tb_area_parkir a ON t.id_area = a.id_area
    JOIN tb_user u ON t.id_user = u.id_user
    WHERE t.id_parkir = :id
    LIMIT 1
");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "Data struk masuk tidak ditemukan.";
    exit;
}

$kodeParkir = 'KP-' . str_pad((string)$data['id_parkir'], 6, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html>
<head>
<title>Struk Masuk</title>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<style>
body { font-family: monospace; width: 340px; margin: auto; }
.center { text-align: center; }
hr { border: 1px dashed black; }
#barcode { width: 100%; }
.actions { display: flex; gap: 8px; justify-content: center; margin-top: 10px; }
.btn { padding: 8px 10px; border: 0; cursor: pointer; border-radius: 4px; }
.btn-print { background: #111; color: #fff; }
.btn-back { background: #ccc; color: #111; text-decoration: none; display: inline-block; }
@media print {
  .actions { display: none; }
}
</style>
</head>
<body>

<div class="center">
    <h3>PARKIR APP</h3>
    <p>STRUK MASUK</p>
</div>

<hr>
<p>Kode Parkir : <strong><?= $kodeParkir; ?></strong></p>
<p>Plat       : <?= $data['plat_nomor']; ?></p>
<p>Jenis      : <?= $data['jenis_kendaraan']; ?></p>
<p>Area       : <?= $data['nama_area']; ?></p>
<p>Masuk      : <?= $data['waktu_masuk']; ?></p>
<p>Petugas    : <?= $data['nama_lengkap']; ?></p>
<hr>



<div class="actions">
    <button class="btn btn-print" onclick="window.print()">Cetak Struk</button>
    <a class="btn btn-back" href="dashboard.php">Kembali</a>
</div>

</body>
</html>

