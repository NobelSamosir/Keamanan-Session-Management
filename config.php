<?php
// config.php - Database connection setup using PDO
$host = '127.0.0.1';
$db   = 'keamanan_session_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // Important to prevent SQL injection via emulation
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // We do not stop execution here because setup_db.php will include this 
    // before the database is created. The errors will be handled accordingly.
}
?>
