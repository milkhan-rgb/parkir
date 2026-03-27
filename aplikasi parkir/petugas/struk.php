<?php
include '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("
SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area
FROM tb_transaksi t
JOIN tb_kendaraan k ON t.id_kendaraan=k.id_kendaraan
JOIN tb_area_parkir a ON t.id_area=a.id_area
WHERE t.id_parkir = :id
LIMIT 1
");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "Data struk tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Struk Parkir</title>

<style>
body {
    font-family: monospace;
    width: 300px;
    margin: auto;
}
.center {
    text-align: center;
}
hr {
    border: 1px dashed black;
}
</style>

</head>

<body onload="window.print()">

<div class="center">
    <h3>PARKIR APP</h3>
    <p>Terima Kasih</p>
</div>

<hr>

<p>Plat : <?= $data['plat_nomor']; ?></p>
<p>Jenis : <?= $data['jenis_kendaraan']; ?></p>
<p>Area : <?= $data['nama_area']; ?></p>

<hr>

<p>Masuk : <?= $data['waktu_masuk']; ?></p>
<p>Keluar : <?= $data['waktu_keluar']; ?></p>

<hr>

<p>Durasi : <?= $data['durasi_jam']; ?> Jam</p>
<p>Biaya : Rp <?= number_format($data['biaya_total']); ?></p>

<hr>

<div class="center">
    <p>~ SIMPAN STRUK INI ~</p>
</div>

</body>
</html>