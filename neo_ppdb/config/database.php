<?php
// config/database.php
// Koneksi database terpusat. Setelah di-require, variabel $pdo siap dipakai.

const DB_HOST = 'localhost';
const DB_NAMA = 'db_ppdb';
const DB_USER = 'root';   // bawaan XAMPP
const DB_PASS = '';       // bawaan XAMPP: kosong

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAMA . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error jadi exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
        ]
    );
} catch (PDOException $e) {
    // Detail error hanya masuk ke log server, tidak ditampilkan ke pengguna.
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Terjadi gangguan pada sistem. Silakan coba beberapa saat lagi.');
}