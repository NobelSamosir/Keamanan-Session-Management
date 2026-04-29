<?php
// dashboard.php
require_once 'session_secure.php';

// Memastikan user sudah login. Jika belum akan dialihkan ke login.php
require_login(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Secure System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="layout-wrapper">
        <!-- Sidebar Menu -->
        <aside class="sidebar">
            <div class="sidebar-title">Secure Menu</div>
            <a href="dashboard.php" class="btn btn-primary sidebar-btn">Dashboard</a>
            <a href="profile.php" class="btn btn-outline sidebar-btn">Profil Saya</a>
            <a href="logout.php" class="btn btn-danger sidebar-btn mt-4" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="glass-panel dashboard-panel">
                <div class="text-center mb-6">
                    <h2>Welcome to Secure Dashboard</h2>
                    <p>Halo, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>!</p>
                </div>
                
                <div class="alert alert-success mb-6">
                    <strong>Status:</strong> Anda terlindungi dari Session Hijacking, Fixation, dan Sidejacking.
                </div>
                
                <div class="profile-card">
                    <h3>Apa itu Session Management?</h3>
                    <p class="mt-4">
                        <strong>Session Management</strong> adalah mekanisme untuk mengelola sesi interaksi user dengan aplikasi secara aman. Karena protokol HTTP tidak menyimpan status (<em>stateless</em>), sistem ini bertugas mengenali Anda secara berkelanjutan setelah login.
                        <br><br>
                        Tanpa manajemen yang baik, *Attacker* dapat membajak identitas Anda. Sistem ini mencegah hal tersebut dengan mengunci cookie melalui flag <strong>HttpOnly & SameSite</strong>, selalu memperbarui ID (<strong>Regenerate ID</strong>), serta memastikan bahwa perangkat Anda sah dengan <strong>Browser Fingerprint</strong>.
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
