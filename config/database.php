<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'transitops';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(50) NOT NULL DEFAULT 'Dispatcher',
            status VARCHAR(20) NOT NULL DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            key_name VARCHAR(100) NOT NULL UNIQUE,
            key_value TEXT NULL
        )
    ");

    $pdo->exec("INSERT INTO settings (key_name, key_value) VALUES ('site_name', 'TransitOps') ON DUPLICATE KEY UPDATE key_value = VALUES(key_value)");
    $pdo->exec("INSERT INTO settings (key_name, key_value) VALUES ('theme', 'light') ON DUPLICATE KEY UPDATE key_value = VALUES(key_value)");

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute(['admin@transitops.com']);
    if ((int) $stmt->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            'Super Admin',
            'admin@transitops.com',
            password_hash('password', PASSWORD_DEFAULT),
            'Super Admin',
            'Active',
        ]);
    }
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
