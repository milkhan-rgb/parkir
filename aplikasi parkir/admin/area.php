<?php
$active = 'area';
$pageTitle = 'Data Area Parkir';
include '_layout_top.php';
include '../koneksi.php';

$stmt = $conn->query("SELECT * FROM tb_area_parkir");
?>
    <h3>Data Area Parkir</h3>

    <a href="tambah_area.php" class="btn btn-success mb-3">Tambah Area</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>No</th>
            <th>Nama Area</th>
            <th>Kapasitas</th>
            <th>Terisi</th>
            <th>Sisa Slot</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_area']; ?></td>
            <td><?= $row['kapasitas']; ?></td>
            <td><?= $row['terisi']; ?></td>
            <td><?= $row['kapasitas'] - $row['terisi']; ?></td>
            <td>
                <a href="edit_area.php?id=<?= $row['id_area']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus_area.php?id=<?= $row['id_area']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php include '_layout_bottom.php'; ?>