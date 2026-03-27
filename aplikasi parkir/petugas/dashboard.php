<?php
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
}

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

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .sidebar {
            width: 260px;
        }
        @media (min-width: 992px) {
            .sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
            }
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.12);
        }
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
                <a class="nav-link active" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="masuk.php">Kendaraan Masuk</a>
                <a class="nav-link" href="keluar.php">Kendaraan Keluar</a>
                <hr class="border-secondary my-2">
                <a class="nav-link text-danger" href="../logout.php">Logout</a>
            </nav>
        </aside>

        <main class="col p-4">
            <h3 class="mb-3">Dashboard Petugas</h3>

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

            <div class="row g-3">
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Kendaraan Masuk</div>
                            <a href="masuk.php" class="btn btn-light btn-sm">Input Kendaraan</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Kendaraan Keluar</div>
                            <a href="keluar.php" class="btn btn-light btn-sm">Proses Keluar</a>
                        </div>
                    </div>
                </div>
            </div>

<?php if (isset($_GET['status']) && $_GET['status'] !== ''): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil',
  text: <?= json_encode((string)$_GET['status']); ?>,
  <?php if (isset($_GET['thanks']) && (string)$_GET['thanks'] === '1'): ?>
  footer: 'Terimakasih telah berkunjung di sini',
  <?php endif; ?>
  timer: 1800,
  showConfirmButton: false
});
</script>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] !== ''): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal',
  text: <?= json_encode((string)$_GET['error']); ?>
});
</script>
<?php endif; ?>

</body>
</html>