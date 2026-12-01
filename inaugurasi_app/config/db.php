<?php
// Konfigurasi koneksi database. Sesuaikan dengan MySQL di komputer masing-masing.
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'inaugurasi_statistika';
const DB_PORT = 3306;

// Error query dilempar sebagai exception supaya bisa ditangkap try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi ke database gagal. Periksa pengaturan di config/db.php dan pastikan database '
        . htmlspecialchars(DB_NAME) . ' sudah dibuat. Detail: ' . htmlspecialchars($e->getMessage()));
}
