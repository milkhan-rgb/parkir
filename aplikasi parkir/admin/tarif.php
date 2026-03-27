<?php
$active = 'tarif';
$pageTitle = 'Data Tarif';
include '_layout_top.php';
include '../koneksi.php';

$stmt = $conn->query("SELECT * FROM tb_tarif");
?>
    <h3>Data Tarif Parkir</h3>

    <a href="tambah_tarif.php" class="btn btn-success mb-3">Tambah Tarif</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>No</th>
            <th>Jenis Kendaraan</th>
            <th>Tarif / Jam</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['jenis_kendaraan']; ?></td>
            <td>Rp <?= number_format($row['tarif_per_jam']); ?></td>
            <td>
                <a href="edit_tarif.php?id=<?= $row['id_tarif']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus_tarif.php?id=<?= $row['id_tarif']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php include '_layout_bottom.php'; ?>