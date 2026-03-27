<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width: 420px;">
    <h4 class="text-center mb-3">Login Parkir</h4>

    <ul class="nav nav-tabs mb-3" id="loginTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-login" data-bs-toggle="tab" data-bs-target="#pane-login" type="button" role="tab" aria-controls="pane-login" aria-selected="true">Login</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-tambah-akun" data-bs-toggle="tab" data-bs-target="#pane-tambah-akun" type="button" role="tab" aria-controls="pane-tambah-akun" aria-selected="false">Tambah Akun</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-ganti-pass" data-bs-toggle="tab" data-bs-target="#pane-ganti-pass" type="button" role="tab" aria-controls="pane-ganti-pass" aria-selected="false">Ganti Password Admin</button>
        </li>
    </ul>

    <div class="tab-content" id="loginTabsContent">
        <div class="tab-pane fade show active" id="pane-login" role="tabpanel" aria-labelledby="tab-login">
            <form action="proses_login.php" method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>
        </div>

        <div class="tab-pane fade" id="pane-tambah-akun" role="tabpanel" aria-labelledby="tab-tambah-akun">
            <form action="proses_buat_akun.php" method="POST">
                <h6 class="mb-2">Verifikasi Admin</h6>
                <input type="text" name="admin_username" class="form-control mb-2" placeholder="Admin Username" required>
                <input type="password" name="admin_password" class="form-control mb-3" placeholder="Admin Password" required>

                <h6 class="mb-2">Data Akun Baru</h6>
                <input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap" required>
                <input type="text" name="username_baru" class="form-control mb-2" placeholder="Username Baru" required>
                <input type="password" name="password_baru" class="form-control mb-2" placeholder="Password Baru" required>
                <input type="password" name="konfirmasi_password_baru" class="form-control mb-3" placeholder="Konfirmasi Password" required>

                <select name="role_baru" class="form-select mb-3" required>
                    <option value="" selected disabled>Pilih Role</option>
                    <option value="admin">admin</option>
                    <option value="petugas">petugas</option>
                    <option value="owner">owner</option>
                </select>

                <button type="submit" class="btn btn-dark w-100">Buat Akun</button>
            </form>
        </div>

        <div class="tab-pane fade" id="pane-ganti-pass" role="tabpanel" aria-labelledby="tab-ganti-pass">
            <form action="proses_ganti_password_admin.php" method="POST">
                <h6 class="mb-2">Ganti Password Admin</h6>
                <input type="text" name="admin_username" class="form-control mb-2" placeholder="Admin Username" required>
                <input type="password" name="admin_password_lama" class="form-control mb-2" placeholder="Password Lama" required>
                <input type="password" name="admin_password_baru" class="form-control mb-2" placeholder="Password Baru" required>
                <input type="password" name="admin_konfirmasi_password_baru" class="form-control mb-3" placeholder="Konfirmasi Password Baru" required>

                <button type="submit" class="btn btn-dark w-100">Update Password</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>