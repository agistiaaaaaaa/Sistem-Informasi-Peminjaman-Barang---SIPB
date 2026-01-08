<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>SIPB - Peminjam</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="/assets/css/mobile.css">
</head>
<?php
$role = $_SESSION['user']['role'] ?? null;
$bodyClass = 'mobile-body';
if ($role === 'peminjam' || $role === 'petugas') {
    $bodyClass .= ' show-bottom-nav-desktop';
}
?>
<body class="<?= $bodyClass ?>">
<?php include __DIR__ . '/../components/page-loader.php'; ?>

