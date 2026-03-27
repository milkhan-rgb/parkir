<?php
session_start();
include '../koneksi.php';
include '../log_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

$stmtList = $conn->query("
SELECT t.*, k.plat_nomor, a.nama_area, tf.tarif_per_jam 
FROM tb_transaksi t
JOIN tb_kendaraan k ON t.id_kendaraan=k.id_kendaraan
JOIN tb_area_parkir a ON t.id_area=a.id_area
JOIN tb_tarif tf ON t.id_tarif=tf.id_tarif
WHERE t.status='masuk'
");

$id = 0;
if (isset($_GET['keluar'])) {
    $id = (int)$_GET['keluar'];
} elseif (isset($_GET['kode'])) {
    $kodeInput = strtoupper(trim((string)$_GET['kode']));
    if (preg_match('/^KP-(\d+)$/', $kodeInput, $m)) {
        $id = (int)$m[1];
    } elseif (ctype_digit($kodeInput)) {
        $id = (int)$kodeInput;
    } else {
        header("Location: dashboard.php?error=Kode parkir tidak valid");
        exit;
    }
}

if ($id > 0) {
    if ($id <= 0) {
        header("Location: dashboard.php?error=ID transaksi tidak valid");
        exit;
    }

    $stmtTrx = $conn->prepare("
        SELECT t.*, tf.tarif_per_jam 
        FROM tb_transaksi t
        JOIN tb_tarif tf ON t.id_tarif=tf.id_tarif
        WHERE t.id_parkir = :id
        LIMIT 1
    ");
    $stmtTrx->execute([':id' => $id]);
    $trx = $stmtTrx->fetch(PDO::FETCH_ASSOC);

    if (!$trx) {
        header("Location: dashboard.php?error=Transaksi tidak ditemukan");
        exit;
    }
    if (($trx['status'] ?? '') !== 'masuk') {
        header("Location: dashboard.php?error=Transaksi sudah diproses");
        exit;
    }

    $masuk = strtotime($trx['waktu_masuk']);
    $keluar = time();

    $durasi = ceil(($keluar - $masuk)/3600);
    $biaya = $durasi * $trx['tarif_per_jam'];

    $stmtUpd = $conn->prepare("
        UPDATE tb_transaksi SET
            waktu_keluar=NOW(),
            durasi_jam=:durasi_jam,
            biaya_total=:biaya_total,
            status='keluar'
        WHERE id_parkir=:id
    ");
    $stmtUpd->execute([
        ':durasi_jam' => $durasi,
        ':biaya_total' => $biaya,
        ':id' => $id,
    ]);

    $stmtArea = $conn->prepare("
        UPDATE tb_area_parkir 
        SET terisi = terisi - 1
        WHERE id_area = :id_area
    ");
    $stmtArea->execute([':id_area' => (int)$trx['id_area']]);
    $kodeParkir = 'KP-' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Kendaraan keluar: {$kodeParkir}, biaya Rp {$biaya}");

    header("Location: dashboard.php?status=Kendaraan keluar&thanks=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Keluar</title>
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
                <a class="nav-link" href="masuk.php">Kendaraan Masuk</a>
                <a class="nav-link active" href="keluar.php">Kendaraan Keluar</a>
                <hr class="border-secondary my-2">
                <a class="nav-link text-danger" href="../logout.php">Logout</a>
            </nav>
        </aside>

        <main class="col p-4">
            <h3 class="mb-3">Kendaraan Keluar</h3>

            <form method="GET" class="row g-2 mb-3">
                <div class="col-12 col-md-8">
                    <input type="text" name="kode" class="form-control" placeholder="masukkan kode parkir (contoh: KP-000123)" autofocus>
                </div>
                <div class="col-12 col-md-4 d-grid">
                    <button class="btn btn-success">Proses Keluar</button>
                </div>
            </form>

            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped align-middle mb-0">
                            <tr>
                                <th>Kode Parkir</th>
                                <th>Plat</th>
                                <th>Area</th>
                                <th>Masuk</th>
                                <th class="text-end">Aksi</th>
                            </tr>

                            <?php while($row = $stmtList->fetch(PDO::FETCH_ASSOC)) { ?>
                            <tr>
                                <td>KP-<?= str_pad((string)$row['id_parkir'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?= $row['plat_nomor']; ?></td>
                                <td><?= $row['nama_area']; ?></td>
                                <td><?= $row['waktu_masuk']; ?></td>
                                <td class="text-end">
                                    <a href="?keluar=<?= $row['id_parkir']; ?>" class="btn btn-warning btn-sm">
                                        Keluar
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="dashboard.php" class="btn btn-outline-light">Kembali</a>
            </div>
        </main>
    </div>
</div>

</body>
</html>