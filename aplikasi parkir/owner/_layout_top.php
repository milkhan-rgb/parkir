<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit;
}

$active = $active ?? 'dashboard';
$pageTitle = $pageTitle ?? 'Owner';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($pageTitle); ?></title>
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
                    <div class="small text-white-50">Owner</div>
                </div>
            </div>

            <div class="small text-white-50 mb-2">Halo, <?= htmlspecialchars((string)($_SESSION['nama'] ?? '')); ?></div>

            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link <?= $active === 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                <a class="nav-link <?= $active === 'laporan' ? 'active' : ''; ?>" href="laporan.php">Laporan</a>
                <hr class="border-secondary my-2">
                <a class="nav-link text-danger" href="../logout.php">Logout</a>
            </nav>
        </aside>

        <main class="col p-4">
