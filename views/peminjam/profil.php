<?php include __DIR__ . '/../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <?php 
            $fotoProfil = $_SESSION['user']['foto_profil'] ?? null;
            if (!empty($fotoProfil)) {
                // Cek apakah file ada
                $publicPath = realpath(__DIR__ . '/../../public');
                $fotoPath = $publicPath ? $publicPath . '/uploads/profil/' . $fotoProfil : null;
                $fotoExists = $fotoPath && file_exists($fotoPath) && is_readable($fotoPath);
                $fotoUrl = '/uploads/profil/' . htmlspecialchars($fotoProfil);
            } else {
                $fotoExists = false;
                $fotoUrl = '';
            }
            ?>
            <?php if ($fotoExists): ?>
                <img src="<?= $fotoUrl ?>?v=<?= time() ?>" 
                     alt="Foto Profil" 
                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                     onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <i class="fas fa-user" style="display: none;"></i>
            <?php else: ?>
                <i class="fas fa-user"></i>
            <?php endif; ?>
        </div>
        <h2 class="profile-name"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'User') ?></h2>
        <p class="profile-role">Peminjam</p>
    </div>

    <!-- Stats -->
    <div class="stats-container">
        <div class="stat-card stat-active">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $activeCount ?? 0 ?></span>
                <span class="stat-label">Dipinjam</span>
            </div>
        </div>
        <div class="stat-card stat-done">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $returnedCount ?? 0 ?></span>
                <span class="stat-label">Dikembalikan</span>
            </div>
        </div>
    </div>

    <!-- Menu List -->
    <div class="menu-list">
        <a href="/peminjam/peminjaman" class="menu-item">
            <i class="fas fa-clipboard-list"></i>
            <span>Riwayat Peminjaman</span>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>
        <a href="/peminjam/barang" class="menu-item">
            <i class="fas fa-boxes"></i>
            <span>Lihat Barang</span>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>
    </div>

    <!-- Account Menu -->
    <h3 style="font-size: 14px; font-weight: 600; margin: 24px 0 12px; color: #6c757d;">Akun</h3>
    <div class="menu-list">
        <a href="/peminjam/profil/edit" class="menu-item">
            <i class="fas fa-user-edit"></i>
            <span>Edit Profil</span>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>
        <a href="/logout" class="menu-item danger">
            <i class="fas fa-sign-out-alt"></i>
            <span>Keluar dari Akun</span>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>
    </div>

    <!-- App Info -->
    <div style="text-align: center; margin-top: 32px; padding-bottom: 20px;">
        <img src="/assets/LOGO SIPB.png" alt="SIPB" style="height: 40px; opacity: 0.6;">
        <p style="font-size: 11px; color: #adb5bd; margin-top: 8px;">Sistem Informasi Peminjaman Barang<br>Versi 1.0</p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer-mobile.php'; ?>

