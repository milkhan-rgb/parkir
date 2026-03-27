<?php
function log_aktivitas(PDO $conn, ?int $idUser, string $aktivitas): void
{
    try {
        $stmt = $conn->prepare("
            INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas)
            VALUES (:id_user, :aktivitas, NOW())
        ");
        $stmt->bindValue(':id_user', $idUser, $idUser === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':aktivitas', $aktivitas, PDO::PARAM_STR);
        $stmt->execute();
    } catch (Throwable $e) {
        // Jangan ganggu alur utama jika logging gagal.
    }
}

