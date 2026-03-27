<?php
$host = "localhost";
$db   = "parkir_app";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // timezone
    date_default_timezone_set('Asia/Jakarta');

} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>