<?php
$active = 'user';
$pageTitle = 'Data User';
include '_layout_top.php';
include '../koneksi.php';

$stmt = $conn->query("SELECT * FROM tb_user");
?>
    <h3>Data User</h3>

    <a href="tambah_user.php" class="btn btn-success mb-3">Tambah User</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_lengkap']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['role']; ?></td>
            <td><?= $row['status_aktif'] ? 'Aktif' : 'Nonaktif'; ?></td>
            <td>
                <a href="hapus_user.php?id=<?= $row['id_user']; ?>" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php include '_layout_bottom.php'; ?>