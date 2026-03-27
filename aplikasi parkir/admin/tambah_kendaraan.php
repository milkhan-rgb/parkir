<?php
$active = 'kendaraan';
$pageTitle = 'Tambah Kendaraan';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

if (isset($_POST['simpan'])) {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $warna = $_POST['warna'];
    $pemilik = $_POST['pemilik'];

    if ($plat == "" || $jenis == "" || $warna == "" || $pemilik == "") {
        echo "<script>alert('Semua field wajib diisi!')</script>";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik)
            VALUES (:plat_nomor, :jenis_kendaraan, :warna, :pemilik)
        ");
        $stmt->execute([
            ':plat_nomor' => $plat,
            ':jenis_kendaraan' => $jenis,
            ':warna' => $warna,
            ':pemilik' => $pemilik,
        ]);
        log_aktivitas($conn, (int)$_SESSION['id_user'], "Menambah kendaraan {$plat} ({$jenis})");

        header("Location: kendaraan.php?status=Data berhasil ditambahkan");
    }
}
?>
    <h3>Tambah Kendaraan</h3>

    <form method="POST">
        <input type="text" name="plat" class="form-control mb-2" placeholder="Plat Nomor" required>
        
        <select name="jenis" class="form-control mb-2" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="motor">Motor</option>
            <option value="mobil">Mobil</option>
        </select>

        <input type="text" name="warna" class="form-control mb-2" placeholder="Warna" required>
        <input type="text" name="pemilik" class="form-control mb-2" placeholder="Nama Pemilik" required>

        <button name="simpan" class="btn btn-success">Simpan</button>
        <a href="kendaraan.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>