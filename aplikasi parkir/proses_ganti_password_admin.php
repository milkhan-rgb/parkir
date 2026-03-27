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
$admin_password_lama = md5($_POST['admin_password_lama'] ?? '');
$admin_password_baru = md5($_POST['admin_password_baru'] ?? '');
$admin_konfirmasi_password_baru = md5($_POST['admin_konfirmasi_password_baru'] ?? '');

if ($admin_username === '' || $admin_password_lama === '' ||
    $admin_password_baru === '' || $admin_konfirmasi_password_baru === '') {
    redirect_error('Semua field wajib diisi!');
}

if ($admin_password_baru !== $admin_konfirmasi_password_baru) {
    redirect_error('Konfirmasi password baru tidak sama!');
}

try {
    // Verifikasi admin (harus pakai password lama yang benar)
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
        redirect_error('Admin tidak terverifikasi atau password lama salah!');
    }

    $stmt = $conn->prepare("
        UPDATE tb_user
        SET password = :password
        WHERE id_user = :id_user
          AND role = 'admin'
          AND status_aktif = 1
    ");
    $stmt->execute([
        ':password' => $admin_password_baru,
        ':id_user' => $admin['id_user'],
    ]);

    echo "<script>
        alert('Password admin berhasil diperbarui!');
        window.location='login.php';
    </script>";
    exit;
} catch (PDOException $e) {
    redirect_error('Gagal mengganti password: ' . $e->getMessage());
}
?>

