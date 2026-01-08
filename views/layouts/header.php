<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPB</title>
    <!-- UI modern -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
</head>
<?php
$role = $_SESSION['user']['role'] ?? null;
$bodyClass = 'hold-transition sidebar-mini sidebar-no-expand';
if ($role === 'admin') {
    $bodyClass .= ' mobile-body';
}
?>
<body class="<?= $bodyClass ?>">
<?php include __DIR__ . '/../components/page-loader.php'; ?>
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-light bg-white border-bottom shadow-sm">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="navbar-text fw-semibold">SIPB</span>
        </li>
    </ul>
</nav>

