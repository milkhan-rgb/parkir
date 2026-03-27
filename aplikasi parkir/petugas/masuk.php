<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

$stmtArea = $conn->query("SELECT * FROM tb_area_parkir");

if (isset($_POST['simpan'])) {
    $plat = trim($_POST['plat'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $warna = trim($_POST['warna'] ?? '');
    $pemilik = trim($_POST['pemilik'] ?? '');
    $area_id = (int)($_POST['area'] ?? 0);

    if ($plat === '' || $jenis === '' || $warna === '' || $pemilik === '' || $area_id <= 0) {
        header("Location: dashboard.php?error=Semua field wajib diisi");
        exit;
    }

    $allowedJenis = ['motor', 'mobil'];
    if (!in_array($jenis, $allowedJenis, true)) {
        header("Location: dashboard.php?error=Jenis kendaraan tidak valid");
        exit;
    }

    // validasi area + sisa slot
    $stmtAreaCheck = $conn->prepare("
        SELECT id_area, kapasitas, terisi
        FROM tb_area_parkir
        WHERE id_area = :id_area
        LIMIT 1
    ");
    $stmtAreaCheck->execute([':id_area' => $area_id]);
    $areaRow = $stmtAreaCheck->fetch(PDO::FETCH_ASSOC);
    if (!$areaRow) {
        header("Location: dashboard.php?error=Area parkir tidak ditemukan");
        exit;
    }
    $sisa = (int)$areaRow['kapasitas'] - (int)$areaRow['terisi'];
    if ($sisa <= 0) {
        header("Location: dashboard.php?error=Slot area parkir sudah penuh");
        exit;
    }

    // simpan kendaraan
    $stmtK = $conn->prepare("
        INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik)
        VALUES (:plat_nomor, :jenis_kendaraan, :warna, :pemilik)
    ");
    $stmtK->execute([
        ':plat_nomor' => $plat,
        ':jenis_kendaraan' => $jenis,
        ':warna' => $warna,
        ':pemilik' => $pemilik,
    ]);
    $id_kendaraan = (int)$conn->lastInsertId();

    // ambil tarif
    $stmtT = $conn->prepare("
        SELECT id_tarif
        FROM tb_tarif
        WHERE jenis_kendaraan = :jenis_kendaraan
        LIMIT 1
    ");
    $stmtT->execute([':jenis_kendaraan' => $jenis]);
    $tarif = $stmtT->fetch(PDO::FETCH_ASSOC);
    $id_tarif = (int)($tarif['id_tarif'] ?? 0);
    if ($id_tarif <= 0) {
        header("Location: dashboard.php?error=Tarif untuk jenis kendaraan belum diatur");
        exit;
    }

    // simpan transaksi
    $stmtTrx = $conn->prepare("
        INSERT INTO tb_transaksi
            (id_kendaraan, waktu_masuk, waktu_keluar, id_tarif, durasi_jam, biaya_total, status, id_user, id_area)
        VALUES
            (:id_kendaraan, NOW(), NULL, :id_tarif, 0, 0, 'masuk', :id_user, :id_area)
    ");
    $stmtTrx->execute([
        ':id_kendaraan' => $id_kendaraan,
        ':id_tarif' => $id_tarif,
        ':id_user' => (int)($_SESSION['id_user'] ?? 0),
        ':id_area' => $area_id,
    ]);
    $idParkir = (int)$conn->lastInsertId();
    $kodeParkir = 'KP-' . str_pad((string)$idParkir, 6, '0', STR_PAD_LEFT);

    // update area
    $stmtU = $conn->prepare("
        UPDATE tb_area_parkir
        SET terisi = terisi + 1
        WHERE id_area = :id_area
    ");
    $stmtU->execute([':id_area' => $area_id]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Kendaraan masuk: {$plat} ke area ID {$area_id} (kode {$kodeParkir})");

    header("Location: struk_masuk.php?id={$idParkir}");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Masuk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .sidebar { width: 260px; }
    @media (min-width: 992px) {
        .sidebar { position: sticky; top: 0; height: 100vh; }
    }
    .sidebar .nav-link { color: rgba(255,255,255,.85); }
    .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
    .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.12); }
</style>
</head>
<body class="bg-dark text-white">

<div class="container-fluid">
    <div class="row g-0">
        <aside class="col-12 col-lg-auto sidebar bg-black border-end border-secondary p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="fw-semibold">PARKIR APP</div>
                    <div class="small text-white-50">Petugas</div>
                </div>
            </div>

            <div class="small text-white-50 mb-2">Halo, <?= $_SESSION['nama']; ?></div>

            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link active" href="masuk.php">Kendaraan Masuk</a>
                <a class="nav-link" href="keluar.php">Kendaraan Keluar</a>
                <a class="nav-link" href="data_kendaraan.php">Data Kendaraan</a>
                <hr class="border-secondary my-2">
                <a class="nav-link text-danger" href="../logout.php">Logout</a>
            </nav>
        </aside>

        <main class="col p-4">
            <h3 class="mb-3">Kendaraan Masuk</h3>

            <div class="card bg-secondary text-white" style="max-width: 720px;">
                <div class="card-body">
                    <form method="POST">
                        <input type="text" name="plat" class="form-control mb-2" placeholder="Plat" required>

                        <select name="jenis" class="form-control mb-2" required>
                            <option value="motor">Motor</option>
                            <option value="mobil">Mobil</option>
                        </select>

                        <input type="text" name="warna" class="form-control mb-2" placeholder="Warna" required>
                        <input type="text" name="pemilik" class="form-control mb-2" placeholder="Pemilik" required>

                        <select name="area" class="form-control mb-3" required>
                            <?php while($a = $stmtArea->fetch(PDO::FETCH_ASSOC)) { ?>
                                <option value="<?= $a['id_area']; ?>">
                                    <?= $a['nama_area']; ?> (Sisa: <?= $a['kapasitas']-$a['terisi']; ?>)
                                </option>
                            <?php } ?>
                        </select>

                        <button name="simpan" class="btn btn-light">Simpan</button>
                        <a href="dashboard.php" class="btn btn-outline-light">Kembali</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>