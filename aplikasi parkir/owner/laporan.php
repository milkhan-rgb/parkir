<?php
$active = 'laporan';
$pageTitle = 'Laporan Owner';
include '_layout_top.php';
include '../koneksi.php';

// filter tanggal
$mulai = $_GET['mulai'] ?? '';
$akhir = $_GET['akhir'] ?? '';

$whereSql = "WHERE t.status='keluar'";
$params = [];

if ($mulai && $akhir) {
    $whereSql .= " AND DATE(t.waktu_keluar) BETWEEN :mulai AND :akhir";
    $params[':mulai'] = $mulai;
    $params[':akhir'] = $akhir;
}

// ambil data
$stmt = $conn->prepare("
SELECT t.*, k.plat_nomor, a.nama_area 
FROM tb_transaksi t
JOIN tb_kendaraan k ON t.id_kendaraan=k.id_kendaraan
JOIN tb_area_parkir a ON t.id_area=a.id_area
$whereSql
ORDER BY t.waktu_keluar DESC
");
$stmt->execute($params);

// total pemasukan
$stmtTotal = $conn->prepare("
SELECT SUM(biaya_total) as total FROM tb_transaksi t $whereSql
");
$stmtTotal->execute($params);
$total = $stmtTotal->fetch(PDO::FETCH_ASSOC);

$periodeLabel = 'Semua periode';
if ($mulai && $akhir) {
    $periodeLabel = $mulai . ' s/d ' . $akhir;
}
?>
<style>
@media print {
    aside,
    .no-print {
        display: none !important;
    }
    main.col {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        padding: 0 !important;
        color: #000 !important;
        background: #fff !important;
    }
    .table {
        color: #000 !important;
    }
    .table th,
    .table td {
        border-color: #999 !important;
    }
}
</style>
<h3>Laporan Parkir</h3>
<p class="mb-1"><strong>Periode:</strong> <?= htmlspecialchars($periodeLabel); ?></p>

<form method="GET" class="row mb-3 no-print">
    <div class="col">
        <input type="date" name="mulai" class="form-control" value="<?= $mulai ?>">
    </div>
    <div class="col">
        <input type="date" name="akhir" class="form-control" value="<?= $akhir ?>">
    </div>
    <div class="col">
        <button class="btn btn-success">Filter</button>
    </div>
</form>

<h5>Total Pemasukan: Rp <?= number_format($total['total'] ?? 0); ?></h5>

<table class="table table-dark table-striped mt-3">
<tr>
<th>Plat</th>
<th>Area</th>
<th>Masuk</th>
<th>Keluar</th>
<th>Durasi</th>
<th>Biaya</th>
</tr>

<?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
<td><?= $row['plat_nomor']; ?></td>
<td><?= $row['nama_area']; ?></td>
<td><?= $row['waktu_masuk']; ?></td>
<td><?= $row['waktu_keluar']; ?></td>
<td><?= $row['durasi_jam']; ?> Jam</td>
<td>Rp <?= number_format($row['biaya_total']); ?></td>
</tr>
<?php } ?>

</table>

<div class="d-flex gap-2 no-print">
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>
<?php include '_layout_bottom.php'; ?>