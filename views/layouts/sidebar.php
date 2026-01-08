<?php
$role = $_SESSION['user']['role'] ?? null;
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isActive = fn(string $prefix) => str_starts_with($path, $prefix) ? 'active' : '';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/" class="brand-link" style="background: linear-gradient(90deg, #0d6efd, #5a8dee);">
        <img src="/assets/LOGO SIPB.png" alt="SIPB Logo" class="brand-image">
    </a>
    <div class="sidebar d-flex flex-column" style="height: calc(100vh - 56px);">
        <nav class="mt-2 flex-grow-1">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item">
                        <a href="/admin/dashboard" class="nav-link <?= $isActive('/admin/dashboard') ?>">
                            <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
                        </a>
                        <span class="sidebar-tooltip">Dashboard</span>
                    </li>
                    <li class="nav-header text-uppercase text-muted mt-2">Manajemen</li>
                    <li class="nav-item">
                        <a href="/admin/user" class="nav-link <?= $isActive('/admin/user') ?>">
                            <i class="nav-icon fas fa-users-cog"></i><p>User</p>
                        </a>
                        <span class="sidebar-tooltip">User</span>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/barang" class="nav-link <?= $isActive('/admin/barang') ?>">
                            <i class="nav-icon fas fa-box"></i><p>Barang & Kategori</p>
                        </a>
                        <span class="sidebar-tooltip">Barang & Kategori</span>
                    </li>
                    <li class="nav-header text-uppercase text-muted mt-2">Laporan</li>
                    <li class="nav-item">
                        <a href="/admin/laporan/peminjaman" class="nav-link <?= $isActive('/admin/laporan/peminjaman') ?>">
                            <i class="nav-icon fas fa-file-alt"></i><p>Peminjaman</p>
                        </a>
                        <span class="sidebar-tooltip">Laporan Peminjaman</span>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/laporan/pengembalian" class="nav-link <?= $isActive('/admin/laporan/pengembalian') ?>">
                            <i class="nav-icon fas fa-undo-alt"></i><p>Pengembalian</p>
                        </a>
                        <span class="sidebar-tooltip">Laporan Pengembalian</span>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/laporan/keterlambatan" class="nav-link <?= $isActive('/admin/laporan/keterlambatan') ?>">
                            <i class="nav-icon fas fa-clock"></i><p>Keterlambatan</p>
                        </a>
                        <span class="sidebar-tooltip">Laporan Keterlambatan</span>
                    </li>
                <?php elseif ($role === 'petugas'): ?>
                    <li class="nav-item">
                        <a href="/petugas/dashboard" class="nav-link <?= $isActive('/petugas/dashboard') ?>">
                            <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
                        </a>
                        <span class="sidebar-tooltip">Dashboard</span>
                    </li>
                    <li class="nav-header text-uppercase text-muted mt-2">Operasional</li>
                    <li class="nav-item">
                        <a href="/petugas/peminjaman" class="nav-link <?= $isActive('/petugas/peminjaman') ?>">
                            <i class="nav-icon fas fa-hand-holding"></i><p>Peminjaman</p>
                        </a>
                        <span class="sidebar-tooltip">Peminjaman</span>
                    </li>
                <?php elseif ($role === 'peminjam'): ?>
                    <li class="nav-item">
                        <a href="/peminjam/dashboard" class="nav-link <?= $isActive('/peminjam/dashboard') ?>">
                            <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
                        </a>
                        <span class="sidebar-tooltip">Dashboard</span>
                    </li>
                    <li class="nav-item">
                        <a href="/peminjam/peminjaman" class="nav-link <?= $isActive('/peminjam/peminjaman') ?>">
                            <i class="nav-icon fas fa-clipboard-list"></i><p>Peminjaman Saya</p>
                        </a>
                        <span class="sidebar-tooltip">Peminjaman Saya</span>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="/" class="nav-link <?= $isActive('/') ?>">
                            <i class="nav-icon fas fa-home"></i><p>Home</p>
                        </a>
                        <span class="sidebar-tooltip">Home</span>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <!-- Logout di bawah -->
        <div class="sidebar-logout pb-3">
            <ul class="nav nav-pills nav-sidebar flex-column">
                <li class="nav-item">
                    <a href="/logout" class="nav-link text-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i><p>Keluar</p>
                    </a>
                    <span class="sidebar-tooltip">Keluar</span>
                </li>
            </ul>
        </div>
    </div>
</aside>
<div class="content-wrapper p-3">
