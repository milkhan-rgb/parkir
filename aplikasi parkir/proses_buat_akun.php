<?php
session_start();
include 'koneksi.php';

function redirect_error(string $message): void {
    echo "<script>
        alert(" . json_encode($message) . ");
        window.location='login.php';
    </script>";
    exit;
}

$admin_username = trim($_POST['admin_username'] ?? '');
$admin_password_lama = md5($_POST['admin_password'] ?? '');

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$username_baru = trim($_POST['username_baru'] ?? '');
$password_baru = md5($_POST['password_baru'] ?? '');
$konfirmasi_password_baru = md5($_POST['konfirmasi_password_baru'] ?? '');
$role_baru = trim($_POST['role_baru'] ?? '');

if ($admin_username === '' || $admin_password_lama === '' ||
    $nama_lengkap === '' || $username_baru === '' ||
    $password_baru === '' || $konfirmasi_password_baru === '' || $role_baru === ''
) {
    redirect_error('Semua field wajib diisi!');
}

$allowed_roles = ['admin', 'petugas', 'owner'];
if (!in_array($role_baru, $allowed_roles, true)) {
    redirect_error('Role baru tidak valid!');
}

if ($password_baru !== $konfirmasi_password_baru) {
    redirect_error('Konfirmasi password baru tidak sama!');
}

try {
    // Verifikasi admin
    $stmtAdmin = $conn->prepare("
        SELECT id_user
        FROM tb_user
        WHERE username = :username
          AND password = :password
          AND role = 'admin'
          AND status_aktif = 1
        LIMIT 1
    ");
    $stmtAdmin->execute([
        ':username' => $admin_username,
        ':password' => $admin_password_lama,
    ]);

    $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);
    if (!$admin) {
        redirect_error('Admin tidak terverifikasi atau password salah!');
    }

    // Insert akun baru
    $stmt = $conn->prepare("
        INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif)
        VALUES (:nama_lengkap, :username, :password, :role, 1)
    ");
    $stmt->execute([
        ':nama_lengkap' => $nama_lengkap,
        ':username' => $username_baru,
        ':password' => $password_baru,
        ':role' => $role_baru,
    ]);

    echo "<script>
        alert('Akun berhasil dibuat!');
        window.location='login.php';
    </script>";
    exit;
} catch (PDOException $e) {
    // Biasanya kode 23000 adalah constraint/unique violation
    if (isset($e->errorInfo[1]) && (string)$e->errorInfo[1] === '1062') {
        redirect_error('Username sudah digunakan!');
    }
    redirect_error('Gagal membuat akun: ' . $e->getMessage());
}
?>

