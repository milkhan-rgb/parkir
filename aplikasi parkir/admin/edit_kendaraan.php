<?php
$active = 'kendaraan';
$pageTitle = 'Edit Kendaraan';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM tb_kendaraan WHERE id_kendaraan = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: kendaraan.php?status=Data tidak ditemukan");
    exit;
}

if (isset($_POST['update'])) {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $warna = $_POST['warna'];
    $pemilik = $_POST['pemilik'];

    $stmtUpdate = $conn->prepare("
        UPDATE tb_kendaraan
        SET plat_nomor = :plat_nomor,
            jenis_kendaraan = :jenis_kendaraan,
            warna = :warna,
            pemilik = :pemilik
        WHERE id_kendaraan = :id
    ");
    $stmtUpdate->execute([
        ':plat_nomor' => $plat,
        ':jenis_kendaraan' => $jenis,
        ':warna' => $warna,
        ':pemilik' => $pemilik,
        ':id' => $id,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Mengubah kendaraan id {$id} menjadi {$plat} ({$jenis})");

    header("Location: kendaraan.php?status=Data berhasil diupdate");
}
?>
    <h3>Edit Kendaraan</h3>

    <form method="POST">
        <input type="text" name="plat" value="<?= $row['plat_nomor']; ?>" class="form-control mb-2" required>

        <select name="jenis" class="form-control mb-2">
            <option value="motor" <?= $row['jenis_kendaraan']=='motor'?'selected':''; ?>>Motor</option>
            <option value="mobil" <?= $row['jenis_kendaraan']=='mobil'?'selected':''; ?>>Mobil</option>
        </select>

        <input type="text" name="warna" value="<?= $row['warna']; ?>" class="form-control mb-2" required>
        <input type="text" name="pemilik" value="<?= $row['pemilik']; ?>" class="form-control mb-2" required>

        <button name="update" class="btn btn-warning">Update</button>
        <a href="kendaraan.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>