<?php
$active = 'tarif';
$pageTitle = 'Tambah Tarif';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

if (isset($_POST['simpan'])) {
    $jenis = $_POST['jenis'];
    $tarif = $_POST['tarif'];

    $stmt = $conn->prepare("
        INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam)
        VALUES (:jenis_kendaraan, :tarif_per_jam)
    ");
    $stmt->execute([
        ':jenis_kendaraan' => $jenis,
        ':tarif_per_jam' => $tarif,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menambah tarif {$jenis} = Rp {$tarif}/jam");

    header("Location: tarif.php");
}
?>
    <h3>Tambah Tarif</h3>

    <form method="POST">
        <select name="jenis" class="form-control mb-2" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
            <option value="lainnya">Lainnya</option>
        </select>

        <input type="number" name="tarif" class="form-control mb-2" placeholder="Tarif per jam" required>

        <button name="simpan" class="btn btn-success">Simpan</button>
        <a href="tarif.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>