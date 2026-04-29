<?php
// profile.php
require_once 'session_secure.php';
require_login(); // Pastikan user sudah login

// Ambil info dari session yang aman
$username = $_SESSION['username'];
$fullName = $_SESSION['full_name'];
$loginTime = date('d M Y H:i:s', $_SESSION['login_time']);
$lastActivity = date('d M Y H:i:s', $_SESSION['last_activity']);
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$ipAddress = $_SERVER['REMOTE_ADDR'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User | Secure System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="layout-wrapper">
        <!-- Sidebar Menu -->
        <aside class="sidebar">
            <div class="sidebar-title">Secure Menu</div>
            <a href="dashboard.php" class="btn btn-outline sidebar-btn">Dashboard</a>
            <a href="profile.php" class="btn btn-primary sidebar-btn">Profil Saya</a>
            <a href="logout.php" class="btn btn-danger sidebar-btn mt-4" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="glass-panel dashboard-panel">
                <div class="text-center mb-6">
                    <h2>Profil Pengguna</h2>
                    <p>Detail identitas dan sesi Anda saat ini.</p>
                </div>
                
                <div class="profile-card">
                    <div class="profile-item">
                        <span class="profile-label">Nama Lengkap</span>
                        <span class="profile-value"><?= htmlspecialchars($fullName) ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Username</span>
                        <span class="profile-value"><?= htmlspecialchars($username) ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Waktu Login</span>
                        <span class="profile-value"><?= $loginTime ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Aktivitas Terakhir</span>
                        <span class="profile-value"><?= $lastActivity ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">IP Address</span>
                        <span class="profile-value"><?= htmlspecialchars($ipAddress) ?></span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Browser Fingerprint</span>
                        <span class="profile-value" style="font-size: 0.8rem; word-break: break-all; margin-left: 1rem; text-align: right;">
                            <?= htmlspecialchars(substr($_SESSION['fingerprint'], 0, 32) . '...') ?>
                        </span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
