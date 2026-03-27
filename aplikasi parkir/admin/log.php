<?php
$active = 'log';
$pageTitle = 'Log Aktivitas';
include '_layout_top.php';
include '../koneksi.php';

$mulai = $_GET['mulai'] ?? '';
$akhir = $_GET['akhir'] ?? '';
$keyword = trim($_GET['keyword'] ?? '');

$where = [];
$params = [];

if ($mulai !== '' && $akhir !== '') {
    $where[] = "DATE(l.waktu_aktivitas) BETWEEN :mulai AND :akhir";
    $params[':mulai'] = $mulai;
    $params[':akhir'] = $akhir;
}

if ($keyword !== '') {
    $where[] = "(u.nama_lengkap LIKE :keyword OR l.aktivitas LIKE :keyword)";
    $params[':keyword'] = '%' . $keyword . '%';
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$stmt = $conn->prepare("
    SELECT
        l.*,
        u.nama_lengkap,
        CASE
            WHEN l.aktivitas LIKE 'Login ke sistem%' THEN (
                SELECT MIN(l2.waktu_aktivitas)
                FROM tb_log_aktivitas l2
                WHERE l2.id_user = l.id_user
                  AND l2.aktivitas LIKE 'Logout dari sistem%'
                  AND l2.waktu_aktivitas >= l.waktu_aktivitas
            )
            ELSE NULL
        END AS waktu_logout
    FROM tb_log_aktivitas l
    LEFT JOIN tb_user u ON l.id_user = u.id_user
    $whereSql
    ORDER BY l.waktu_aktivitas DESC
");
$stmt->execute($params);
?>

<h3>Log Aktivitas</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-3">
        <input type="date" name="mulai" class="form-control" value="<?= htmlspecialchars($mulai); ?>">
    </div>
    <div class="col-12 col-md-3">
        <input type="date" name="akhir" class="form-control" value="<?= htmlspecialchars($akhir); ?>">
    </div>
    <div class="col-12 col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Cari user/aktivitas" value="<?= htmlspecialchars($keyword); ?>">
    </div>
    <div class="col-12 col-md-2 d-grid">
        <button class="btn btn-success">Filter</button>
    </div>
</form>

<table class="table table-dark table-striped">
<tr>
<th>User</th>
<th>Aktivitas</th>
<th>Waktu Aktivitas</th>
<th>Waktu Logout</th>
</tr>

<?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
<td><?= $row['nama_lengkap'] ?? 'Tidak diketahui'; ?></td>
<td><?= $row['aktivitas']; ?></td>
<td><?= $row['waktu_aktivitas']; ?></td>
<td><?= $row['waktu_logout'] ?? '-'; ?></td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Kembali</a>
<?php include '_layout_bottom.php'; ?>
