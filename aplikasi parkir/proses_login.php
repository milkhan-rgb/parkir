<?php
session_start();
include 'koneksi.php';
include 'log_helper.php';

$username = $_POST['username'] ?? '';
$password = md5($_POST['password'] ?? '');

// cek user (PDO)
$stmt = $conn->prepare("SELECT * FROM tb_user 
    WHERE username = :username
    AND password = :password
    AND status_aktif = 1
    LIMIT 1");
$stmt->execute([
    ':username' => $username,
    ':password' => $password,
]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // simpan session
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['nama']    = $user['nama_lengkap'];
    $_SESSION['role']    = $user['role'];

    // simpan log aktivitas login
    log_aktivitas($conn, (int)$user['id_user'], 'Login ke sistem sebagai ' . $user['role']);

    // redirect berdasarkan role
    if ($user['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($user['role'] == 'petugas') {
        header("Location: petugas/dashboard.php");
        exit;
    } elseif ($user['role'] == 'owner') {
        header("Location: owner/dashboard.php");
        exit;
    } else {
        echo "<script>
            alert('Role tidak dikenali!');
            window.location='login.php';
        </script>";
        exit;
    }

} else {
    // login gagal tetap dicatat; id user bisa null jika username tidak ditemukan
    $stmtUser = $conn->prepare("SELECT id_user FROM tb_user WHERE username = :username LIMIT 1");
    $stmtUser->execute([':username' => $username]);
    $userRow = $stmtUser->fetch(PDO::FETCH_ASSOC);
    $idUser = isset($userRow['id_user']) ? (int)$userRow['id_user'] : null;
    log_aktivitas($conn, $idUser, 'Login gagal untuk username: ' . $username);

    echo "<script>
        alert('Login gagal!');
        window.location='login.php';
    </script>";
    exit;
}
?>