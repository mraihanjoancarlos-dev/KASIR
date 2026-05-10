<?php
// ============================================
// KONFIGURASI DATABASE
// Sesuaikan dengan konfigurasi server Anda
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // ganti dengan username MySQL Anda
define('DB_PASS', '');            // ganti dengan password MySQL Anda
define('DB_NAME', 'gudang_motor');
define('DB_CHARSET', 'utf8mb4');

// Koneksi PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die(json_encode([
        'status'  => 'error',
        'message' => 'Koneksi database gagal: ' . $e->getMessage()
    ]));
}

// ============================================
// KONFIGURASI APLIKASI
// ============================================
define('APP_NAME', 'GudangMoto');
define('APP_VERSION', '1.0.0');
define('CURRENCY', 'Rp');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Helper: Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: Cek Login
function cekLogin() {
    if (!isset($_SESSION['admin_id'])) {
        redirect('../index.php');
    }
}

// Helper: Generate Kode Transaksi
function generateNoTransaksi($prefix) {
    return $prefix . '-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
}

// Helper: Sanitize Input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}
?>
