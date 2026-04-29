<?php
// login.php
require_once 'session_secure.php';

// Jika sudah login, redirect ke dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

require_once 'config.php';

$error = '';
$msg = $_GET['msg'] ?? '';
if ($msg === 'timeout') {
    $error = 'Sesi Anda telah berakhir karena tidak ada aktivitas (30 menit). Silakan login kembali.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        // 9. Validasi Login dengan Prepared Statement (mencegah SQL Injection)
        $stmt = $pdo->prepare("SELECT id, username, password, full_name FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        // Verifikasi password (mencegah Brute Force karena menggunakan hash yang kuat)
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            
            // Set data session user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['login_time'] = time();
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username atau password salah.';
        }
    } catch (PDOException $e) {
        $error = 'Terjadi kesalahan sistem.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login | Keamanan Elektronik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-panel">
        <div class="text-center mb-6">
            <h2>Secure System</h2>
            <p>Silakan login untuk melanjutkan.</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off" placeholder="admin">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="password123">
            </div>
            
            <button type="submit" class="btn btn-primary mt-4">Login Securely</button>
        </form>
    </div>
</body>
</html>
