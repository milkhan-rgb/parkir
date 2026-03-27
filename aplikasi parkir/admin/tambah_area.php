<?php
$active = 'area';
$pageTitle = 'Tambah Area';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kapasitas = $_POST['kapasitas'];

    $stmt = $conn->prepare("
        INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi)
        VALUES (:nama_area, :kapasitas, 0)
    ");
    $stmt->execute([
        ':nama_area' => $nama,
        ':kapasitas' => $kapasitas,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menambah area parkir {$nama} (kapasitas {$kapasitas})");

    header("Location: area.php");
}
?>
    <h3>Tambah Area Parkir</h3>

    <form method="POST">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Area" required>
        <input type="number" name="kapasitas" class="form-control mb-2" placeholder="Kapasitas" required>

        <button name="simpan" class="btn btn-success">Simpan</button>
        <a href="area.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>