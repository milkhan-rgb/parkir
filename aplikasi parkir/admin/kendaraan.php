<?php
$active = 'kendaraan';
$pageTitle = 'Data Kendaraan';
include '_layout_top.php';
include '../koneksi.php';

$stmt = $conn->query("SELECT * FROM tb_kendaraan");
?>
    <h3>Data Kendaraan</h3>

    <a href="tambah_kendaraan.php" class="btn btn-success mb-3">Tambah Kendaraan</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Warna</th>
            <th>Pemilik</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['plat_nomor']; ?></td>
            <td><?= $row['jenis_kendaraan']; ?></td>
            <td><?= $row['warna']; ?></td>
            <td><?= $row['pemilik']; ?></td>
            <td>
                <a href="edit_kendaraan.php?id=<?= $row['id_kendaraan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <button onclick="hapus(<?= $row['id_kendaraan']; ?>)" class="btn btn-danger btn-sm">Hapus</button>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function hapus(id) {
    Swal.fire({
        title: 'Yakin?',
        text: "Data akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = "hapus_kendaraan.php?id=" + id;
        }
    })
}
</script>

<?php if(isset($_GET['status'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $_GET['status']; ?>'
});
</script>
<?php endif; ?>

<?php include '_layout_bottom.php'; ?>