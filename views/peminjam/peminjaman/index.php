<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/peminjam/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Riwayat Peminjaman</h1>
    </div>

    <!-- Denda Info Card -->
    <div class="info-card" style="background: #e8f4ff; border-radius: 12px; padding: 16px; margin-bottom: 16px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #0d6efd; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Informasi Denda</strong>
                Batas waktu: <strong>7 hari</strong>. Denda: <strong>Rp 5.000/hari</strong> setelah batas waktu. Denda akan dihitung otomatis saat pengembalian.
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="tabs">
        <a href="?filter=all" class="tab-item <?= !isset($_GET['filter']) || $_GET['filter'] === 'all' ? 'active' : '' ?>">Semua</a>
        <a href="?filter=dipinjam" class="tab-item <?= ($_GET['filter'] ?? '') === 'dipinjam' ? 'active' : '' ?>">Dipinjam</a>
        <a href="?filter=dikembalikan" class="tab-item <?= ($_GET['filter'] ?? '') === 'dikembalikan' ? 'active' : '' ?>">Dikembalikan</a>
    </div>

    <!-- Borrowing List -->
    <div class="borrowing-list">
        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <p>Belum ada riwayat peminjaman</p>
                <a href="/peminjam/peminjaman/create" class="btn-primary-sm">Ajukan Peminjaman</a>
            </div>
        <?php else: ?>
            <?php 
            $filter = $_GET['filter'] ?? 'all';
            foreach ($list as $row): 
                if ($filter !== 'all' && $row['status'] !== $filter) continue;
            ?>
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
                            <div class="denda-info">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>Terlambat <?= $hariTerlambat ?> hari</strong><br>
                                <i class="fas fa-money-bill-wave"></i> 
                                Denda yang akan dikenakan: <strong>Rp <?= number_format($dendaPerkiraan, 0, ',', '.') ?></strong>
                            </div>
                        <?php
                            } elseif ($selisihHari >= 5) {
                                $hariTersisa = 7 - $selisihHari;
                        ?>
                            <div class="denda-warning">
                                <i class="fas fa-clock"></i> 
                                <strong><?= $hariTersisa ?> hari lagi</strong> sampai batas waktu (7 hari)
                            </div>
                        <?php
                            }
                        }
                        
                        // Tampilkan tanggal kembali jika sudah dikembalikan
                        if ($row['status'] === 'dikembalikan' && !empty($row['tanggal_kembali'])) {
                        ?>
                            <p class="borrow-meta" style="margin-top: 4px;">
                                <span><i class="fas fa-calendar-check"></i> Kembali: <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span>
                            </p>
                        <?php
                        }
                        
                        // Tampilkan denda yang sudah dibayar jika sudah dikembalikan
                        if ($row['status'] === 'dikembalikan' && !empty($row['denda']) && $row['denda'] > 0) {
                        ?>
                            <div class="denda-paid">
                                <i class="fas fa-money-bill-wave"></i> 
                                Denda yang dibayar: <strong>Rp <?= number_format($row['denda'], 0, ',', '.') ?></strong>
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

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
