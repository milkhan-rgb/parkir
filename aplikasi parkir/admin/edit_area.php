<?php
$active = 'area';
$pageTitle = 'Edit Area';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM tb_area_parkir WHERE id_area = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: area.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kapasitas = $_POST['kapasitas'];

    $stmtUpdate = $conn->prepare("
        UPDATE tb_area_parkir
        SET nama_area = :nama_area,
            kapasitas = :kapasitas
        WHERE id_area = :id
    ");
    $stmtUpdate->execute([
        ':nama_area' => $nama,
        ':kapasitas' => $kapasitas,
        ':id' => $id,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Mengubah area id {$id} menjadi {$nama} (kapasitas {$kapasitas})");

    header("Location: area.php");
}
?>
    <h3>Edit Area Parkir</h3>

    <form method="POST">
        <input type="text" name="nama" value="<?= $row['nama_area']; ?>" class="form-control mb-2">
        <input type="number" name="kapasitas" value="<?= $row['kapasitas']; ?>" class="form-control mb-2">

        <button name="update" class="btn btn-warning">Update</button>
        <a href="area.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>