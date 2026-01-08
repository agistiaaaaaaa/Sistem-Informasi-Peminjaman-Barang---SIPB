<?php
// CLI helper: php scripts/insert_user.php "Nama User" username password role

$args = $argv;
array_shift($args);
if (count($args) < 4) {
    fwrite(STDERR, "Usage: php scripts/insert_user.php \"Nama\" username password role\n");
    exit(1);
}

[$nama, $username, $password, $role] = $args;

$config = require __DIR__ . '/../config/config.php';
$db = $config['db'];

$pdo = new PDO(
    $db['dsn'],
    $db['user'],
    $db['pass'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare(
    "INSERT INTO users (nama, username, password, role) VALUES (:n, :u, :p, :r)"
);
$stmt->execute([
    ':n' => $nama,
    ':u' => $username,
    ':p' => $hash,
    ':r' => $role,
]);

echo "Inserted user {$username} with role {$role}\n";

