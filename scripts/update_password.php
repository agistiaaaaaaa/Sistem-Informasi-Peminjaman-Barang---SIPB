<?php
/**
 * Script untuk update password user dengan hash bcrypt
 * Usage: php scripts/update_password.php <username> <new_password>
 */

require_once __DIR__ . '/../config/config.php';

$config = require __DIR__ . '/../config/config.php';

if ($argc < 3) {
    echo "Usage: php scripts/update_password.php <username> <new_password>\n";
    exit(1);
}

$username = $argv[1];
$password = $argv[2];

try {
    $db = $config['db'];
    $pdo = new PDO($db['dsn'], $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("UPDATE users SET password = :p WHERE username = :u");
    $stmt->execute([':p' => $hash, ':u' => $username]);

    if ($stmt->rowCount() > 0) {
        echo "Password updated for user: $username\n";
        echo "Hash: $hash\n";
    } else {
        echo "User '$username' not found.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
