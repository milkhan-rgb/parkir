<?php
$active = 'user';
$pageTitle = 'Tambah User';
include '_layout_top.php';
include '../koneksi.php';
include '../log_helper.php';

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    $stmt = $conn->prepare("
        INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif)
        VALUES (:nama_lengkap, :username, :password, :role, 1)
    ");
    $stmt->execute([
        ':nama_lengkap' => $nama,
        ':username' => $username,
        ':password' => $password,
        ':role' => $role,
    ]);
    log_aktivitas($conn, (int)$_SESSION['id_user'], "Menambah user baru: {$username} ({$role})");

    header("Location: user.php");
}
?>
    <h3>Tambah User</h3>

    <form method="POST">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

        <select name="role" class="form-control mb-2">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="owner">Owner</option>
        </select>

        <button name="simpan" class="btn btn-success">Simpan</button>
        <a href="user.php" class="btn btn-secondary">Kembali</a>
    </form>
<?php include '_layout_bottom.php'; ?>