<?php
$active = 'tarif';
$pageTitle = 'Edit Tarif';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM tb_tarif WHERE id_tarif = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: tarif.php");
    exit;
}

if (isset($_POST['update'])) {
    $jenis = $_POST['jenis'];
    $tarif = $_POST['tarif'];

    $stmtUpdate = $conn->prepare("
        UPDATE tb_tarif
        SET jenis_kendaraan = :jenis_kendaraan,
            tarif_per_jam = :tarif_per_jam
        WHERE id_tarif = :id
    ");
    $stmtUpdate->execute([
        ':jenis_kendaraan' => $jenis,
        ':tarif_per_jam' => $tarif,
        ':id' => $id,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Mengubah tarif id {$id} menjadi {$jenis} = Rp {$tarif}/jam");

    header("Location: tarif.php");
}
?>
    <h3>Edit Tarif</h3>

    <form method="POST">
        <select name="jenis" class="form-control mb-2">
            <option value="motor" <?= $row['jenis_kendaraan']=='motor'?'selected':''; ?>>Motor</option>
            <option value="mobil" <?= $row['jenis_kendaraan']=='mobil'?'selected':''; ?>>Mobil</option>
            <option value="lainnya" <?= $row['jenis_kendaraan']=='lainnya'?'selected':''; ?>>Lainnya</option>
        </select>

        <input type="number" name="tarif" value="<?= $row['tarif_per_jam']; ?>" class="form-control mb-2">

        <button name="update" class="btn btn-warning">Update</button>
        <a href="tarif.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>