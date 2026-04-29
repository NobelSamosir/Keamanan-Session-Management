<?php
// session_secure.php - INCLUDE DI SETIAP HALAMAN
// ============================================

// 1. Konfigurasi cookie session yang aman
// HttpOnly: Mencegah akses cookie via JavaScript (XSS)
ini_set('session.cookie_httponly', 1);

ini_set('session.use_only_cookies', 1);


ini_set('session.use_strict_mode', 1);
ini_set('session.use_trans_sid', 0);

// SameSite Flag: Mencegah pengiriman cookie ke situs lain (CSRF / Session Sidejacking)
ini_set('session.cookie_samesite', 'Strict');

// Cek HTTPS dan set Secure Flag jika menggunakan HTTPS
$is_https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
if ($is_https) {
    ini_set('session.cookie_secure', 1);
}

// Session Timeout: Set lifetime garbage collector ke 30 menit (1800 detik)
ini_set('session.gc_maxlifetime', 1800); 
session_start();

// 2. Cegah Session Fixation (regenerasi ID saat session baru dibuat)
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// 3. Session Timeout (Mati otomatis setelah 30 menit tidak aktif)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    // Session Expired
    session_unset();
    session_destroy();
    header('Location: login.php?msg=timeout');
    exit();
}
// Update last activity setiap kali halaman dimuat
$_SESSION['last_activity'] = time();

// 4. Fingerprint validation (User Agent & IP address)
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$user_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$fingerprint = hash('sha256', $user_agent . '|' . $user_ip);

if (isset($_SESSION['fingerprint'])) {
    if ($_SESSION['fingerprint'] !== $fingerprint) {
        // Terindikasi Session Hijacking / Sidejacking
        session_unset();
        session_destroy();
        die("<h1>Akses Ditolak</h1><p>Session tidak valid. Indikasi pencurian session terdeteksi.</p><a href='login.php'>Login kembali</a>");
    }
} else {
    // Set fingerprint saat pertama kali session dibuat
    $_SESSION['fingerprint'] = $fingerprint;
}

// --- Fungsi Bantuan (Helpers) ---

// Fungsi mengecek apakah user sudah login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Fungsi memproteksi halaman (redirect jika belum login)
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}
?>
