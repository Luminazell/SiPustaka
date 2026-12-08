<?php

$host = '127.0.0.1';
$port = '3307';
$dbname = 'db_perpustakaan';
$username = 'root';
$password = ''; // Isi dengan password MySQL lokal masing-masing

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Koneksi database gagal. Periksa konfigurasi MySQL.");
}
