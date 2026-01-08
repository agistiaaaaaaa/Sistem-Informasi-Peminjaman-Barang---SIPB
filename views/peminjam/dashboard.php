<?php include __DIR__ . '/../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Header -->
    <div class="mobile-header">
        <div class="header-content">
            <div class="user-greeting">
                <span class="greeting-text">Halo,</span>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <?php 
                    $fotoProfil = $_SESSION['user']['foto_profil'] ?? null;
                    if (!empty($fotoProfil)) {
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
                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.3);"
                             onerror="this.style.display='none';">
                    <?php endif; ?>
                    <h2 class="user-name"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Peminjam') ?></h2>
                    <span class="role-badge role-peminjam">
                        <i class="fas fa-user"></i> Peminjam
                    </span>
                </div>
            </div>
            <a href="/logout" class="btn-logout" title="Keluar">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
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

    <!-- Denda Info Card -->
    <div class="info-card" style="background: #fff3cd; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #b58100; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Kebijakan Denda</strong>
                Batas waktu peminjaman 7 hari. Denda keterlambatan: <strong>Rp 5.000/hari</strong>. 
                Denda kerusakan: <strong>Rp 50.000</strong> (Ringan) & <strong>Rp 100.000</strong> (Berat).
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="section-title">
        <h3>Menu Cepat</h3>
    </div>
    <div class="quick-actions">
        <a href="/peminjam/barang" class="action-card">
            <div class="action-icon bg-primary"><i class="fas fa-boxes"></i></div>
            <span class="action-label">Lihat Barang</span>
        </a>
        <a href="/peminjam/peminjaman/create" class="action-card">
            <div class="action-icon bg-success"><i class="fas fa-plus-circle"></i></div>
            <span class="action-label">Ajukan Pinjam</span>
        </a>
        <a href="/peminjam/peminjaman" class="action-card">
            <div class="action-icon bg-info"><i class="fas fa-history"></i></div>
            <span class="action-label">Riwayat</span>
        </a>
    </div>

    <!-- Recent Borrowings -->
    <div class="section-title">
        <h3>Peminjaman Terakhir</h3>
        <a href="/peminjam/peminjaman" class="see-all">Lihat Semua</a>
    </div>
    
    <div class="borrowing-list">
        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada peminjaman</p>
                <a href="/peminjam/peminjaman/create" class="btn-primary-sm">Ajukan Sekarang</a>
            </div>
        <?php else: ?>
            <?php $shown = 0; foreach ($list as $row): if ($shown >= 3) break; $shown++; ?>
                <div class="borrow-card">
                    <div class="borrow-icon">
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="/uploads/barang/<?= htmlspecialchars($row['gambar']) ?>" 
                                 alt="<?= htmlspecialchars($row['nama_barang']) ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-box"></i>
                        <?php endif; ?>
                    </div>
                    <div class="borrow-info">
                        <h4><?= htmlspecialchars($row['nama_barang']) ?></h4>
                        <p class="borrow-meta">
                            <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></span>
                            <span><i class="fas fa-layer-group"></i> <?= (int)$row['jumlah'] ?> unit</span>
                        </p>
                        <?php
                        // Hitung keterlambatan untuk peminjaman yang masih dipinjam
                        if ($row['status'] === 'dipinjam') {
                            $tanggalPinjam = new DateTime($row['tanggal_pinjam']);
                            $tanggalSekarang = new DateTime();
                            $selisihHari = $tanggalSekarang->diff($tanggalPinjam)->days;
                            
                            if ($selisihHari > 7) {
                                $hariTerlambat = $selisihHari - 7;
                                $dendaPerkiraan = $hariTerlambat * 5000;
                        ?>
                            <div class="denda-info" style="margin-top: 6px; font-size: 10px; padding: 6px 10px;">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>Terlambat <?= $hariTerlambat ?> hari</strong><br>
                                <i class="fas fa-money-bill-wave"></i> 
                                Denda: <strong>Rp <?= number_format($dendaPerkiraan, 0, ',', '.') ?></strong>
                            </div>
                        <?php
                            } elseif ($selisihHari >= 5) {
                                $hariTersisa = 7 - $selisihHari;
                        ?>
                            <div class="denda-warning" style="margin-top: 6px; font-size: 10px; padding: 6px 10px;">
                                <i class="fas fa-clock"></i> 
                                <strong><?= $hariTersisa ?> hari lagi</strong> batas waktu
                            </div>
                        <?php
                            }
                        }
                        
                        // Tampilkan denda yang sudah dibayar jika sudah dikembalikan
                        if ($row['status'] === 'dikembalikan' && !empty($row['denda']) && $row['denda'] > 0) {
                        ?>
                            <div class="denda-paid" style="margin-top: 6px; font-size: 10px; padding: 6px 10px;">
                                <i class="fas fa-money-bill-wave"></i> 
                                Denda: <strong>Rp <?= number_format($row['denda'], 0, ',', '.') ?></strong>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="borrow-status">
                        <?php
                        $statusClass = match($row['status']) {
                            'menunggu_verifikasi' => 'status-pending',
                            'dipinjam' => 'status-active',
                            'dikembalikan' => 'status-done',
                            default => 'status-active'
                        };
                        $statusText = match($row['status']) {
                            'menunggu_verifikasi' => 'Menunggu',
                            'dipinjam' => 'Dipinjam',
                            'dikembalikan' => 'Kembali',
                            default => $row['status']
                        };
                        ?>
                        <span class="status-badge <?= $statusClass ?>">
                            <?= htmlspecialchars($statusText) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer-mobile.php'; ?>
