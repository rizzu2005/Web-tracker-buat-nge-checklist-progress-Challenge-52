<?php
// =========================================
// KONFIGURASI DATABASE - EDIT DI SINI KALAU BEDA SETTINGAN XAMPP LO
// =========================================
$DB_HOST = 'localhost';
$DB_NAME = 'challenge52_db';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP kosong

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal, cek dulu XAMPP-nya udah nyala belum: " . $e->getMessage());
}

session_start();
