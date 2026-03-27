<?php
$active = 'dashboard';
$pageTitle = 'Dashboard Admin';
include '_layout_top.php';
include '../koneksi.php';

$stmtRekap = $conn->query("
    SELECT
        COALESCE(SUM(CASE
            WHEN status = 'keluar' AND DATE(waktu_keluar) = CURDATE() THEN biaya_total
            ELSE 0
        END), 0) AS pendapatan_hari_ini,
        SUM(CASE
            WHEN DATE(waktu_masuk) = CURDATE() THEN 1
            ELSE 0
        END) AS kendaraan_masuk_hari_ini,
        COALESCE(SUM(CASE
            WHEN status = 'keluar'
             AND waktu_keluar >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
             AND waktu_keluar < DATE_FORMAT(CURDATE(), '%Y-%m-01')
            THEN biaya_total
            ELSE 0
        END), 0) AS pendapatan_bulan_lalu,
        SUM(CASE
            WHEN waktu_masuk >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
             AND waktu_masuk < DATE_FORMAT(CURDATE(), '%Y-%m-01')
            THEN 1
            ELSE 0
        END) AS kendaraan_masuk_bulan_lalu
    FROM tb_transaksi
");
$rekap = $stmtRekap->fetch(PDO::FETCH_ASSOC);
?>

    <h3>Dashboard Admin</h3>
    <p>Selamat datang, <?= $_SESSION['nama']; ?></p>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title mb-2">Recap Hari Ini</h5>
                    <div>Pendapatan: <strong>Rp <?= number_format((int)($rekap['pendapatan_hari_ini'] ?? 0)); ?></strong></div>
                    <div>Total Kendaraan Masuk: <strong><?= (int)($rekap['kendaraan_masuk_hari_ini'] ?? 0); ?></strong></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title mb-2">Recap Bulan Lalu</h5>
                    <div>Pendapatan: <strong>Rp <?= number_format((int)($rekap['pendapatan_bulan_lalu'] ?? 0)); ?></strong></div>
                    <div>Total Kendaraan Masuk: <strong><?= (int)($rekap['kendaraan_masuk_bulan_lalu'] ?? 0); ?></strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Manajemen User</h5>
                <a href="user.php" class="btn btn-light btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Tarif Parkir</h5>
                <a href="tarif.php" class="btn btn-light btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Area Parkir</h5>
                <a href="area.php" class="btn btn-light btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Kendaraan</h5>
                <a href="kendaraan.php" class="btn btn-light btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Log Aktivitas</h5>
                <a href="log.php" class="btn btn-light btn-sm">Masuk</a>
            </div>
        </div>
    </div>

<?php include '_layout_bottom.php'; ?>