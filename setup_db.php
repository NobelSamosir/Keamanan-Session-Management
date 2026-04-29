<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';

try {
    // Connect without database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS keamanan_session_db");
    $pdo->exec("USE keamanan_session_db");
    
    // Create Users Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Insert dummy user if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        // Hash password: password123
        $hash = password_hash('password123', PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, ?)");
        $insert->execute(['admin', $hash, 'Administrator System']);
        echo "Database 'keamanan_session_db' dan dummy user 'admin' (password: password123) berhasil dibuat.<br>";
    } else {
        echo "Database siap digunakan. Dummy user 'admin' sudah tersedia.<br>";
    }
} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
