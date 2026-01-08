<?php include __DIR__ . '/../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Header -->
    <div class="mobile-header">
        <div class="header-content">
            <div class="user-greeting">
                <span class="greeting-text">Halo,</span>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <h2 class="user-name"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Petugas') ?></h2>
                    <span class="role-badge role-petugas">
                        <i class="fas fa-user-shield"></i> Petugas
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
        <div class="stat-card stat-pending" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $menungguVerifikasi ?? 0 ?></span>
                <span class="stat-label">Menunggu Verifikasi</span>
            </div>
        </div>
        <div class="stat-card stat-active">
            <div class="stat-icon"><i class="fas fa-hand-holding"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $pinjamAktif ?? 0 ?></span>
                <span class="stat-label">Peminjaman Aktif</span>
            </div>
        </div>
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $keterlambatan ?? 0 ?></span>
                <span class="stat-label">Keterlambatan</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="section-title">
        <h3>Menu Cepat</h3>
    </div>
    <div class="quick-actions">
        <a href="/petugas/verifikasi" class="action-card" style="position: relative;">
            <div class="action-icon bg-warning"><i class="fas fa-check-circle"></i></div>
            <span class="action-label">Verifikasi</span>
            <?php if (($menungguVerifikasi ?? 0) > 0): ?>
                <span style="position: absolute; top: -4px; right: -4px; background: #dc3545; color: #fff; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold; border: 2px solid #fff; z-index: 10;"><?= $menungguVerifikasi ?></span>
            <?php endif; ?>
        </a>
        <a href="/petugas/peminjaman/create" class="action-card">
            <div class="action-icon bg-success"><i class="fas fa-plus-circle"></i></div>
            <span class="action-label">Input Pinjam</span>
        </a>
        <a href="/petugas/peminjaman" class="action-card">
            <div class="action-icon bg-primary"><i class="fas fa-clipboard-list"></i></div>
            <span class="action-label">Daftar Pinjam</span>
        </a>
        <a href="/petugas/pengembalian" class="action-card">
            <div class="action-icon bg-info"><i class="fas fa-undo-alt"></i></div>
            <span class="action-label">Pengembalian</span>
        </a>
    </div>

    <!-- Recent Transactions -->
    <div class="section-title">
        <h3>Transaksi Terakhir</h3>
        <?php if (!empty($recentTransactions) && count($recentTransactions) > 3): ?>
            <button type="button" class="btn-see-all" id="toggleTransactions" data-expanded="false">
                <span class="btn-text">Lihat Semua</span>
                <i class="fas fa-chevron-down btn-icon"></i>
            </button>
        <?php else: ?>
            <a href="/petugas/peminjaman" class="btn-see-all">
                <span class="btn-text">Kelola</span>
                <i class="fas fa-arrow-right btn-icon"></i>
            </a>
        <?php endif; ?>
    </div>
    
    <div class="borrowing-list">
        <?php if (empty($recentTransactions)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada transaksi</p>
                <a href="/petugas/peminjaman/create" class="btn-primary-sm">Input Peminjaman</a>
            </div>
        <?php else: ?>
            <?php foreach ($recentTransactions as $index => $row): ?>
                <div class="borrow-card <?= $index >= 3 ? 'extra-transaction' : '' ?>" <?= $index >= 3 ? 'style="display: none;"' : '' ?>>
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
                        <?php if (!empty($row['nama_peminjam'])): ?>
                            <p class="borrow-meta" style="margin-top: 4px;">
                                <span><i class="fas fa-user"></i> <?= htmlspecialchars($row['nama_peminjam']) ?></span>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="borrow-status">
                        <span class="status-badge <?= $row['status'] === 'dipinjam' ? 'status-active' : 'status-done' ?>">
                            <?= $row['status'] === 'dipinjam' ? 'Dipinjam' : 'Kembali' ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
/* Modern See All Button */
.btn-see-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border: 1px solid #cbd5e1;
    border-radius: 20px;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.btn-see-all:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border-color: #2563eb;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

.btn-see-all:active {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
}

.btn-see-all .btn-icon {
    font-size: 10px;
    transition: transform 0.3s ease;
}

.btn-see-all:hover .btn-icon {
    transform: translateX(2px);
}

.btn-see-all.expanded {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border-color: #2563eb;
    color: #fff;
}

.btn-see-all.expanded .btn-icon {
    transform: rotate(180deg);
}

.btn-see-all.expanded:hover .btn-icon {
    transform: rotate(180deg) translateY(2px);
}

/* Animation for extra transactions */
.extra-transaction {
    animation: slideDown 0.3s ease forwards;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.extra-transaction.hiding {
    animation: slideUp 0.2s ease forwards;
}

@keyframes slideUp {
    from {
        opacity: 1;
        transform: translateY(0);
    }
    to {
        opacity: 0;
        transform: translateY(-10px);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleTransactions');
    if (!toggleBtn) return;

    const extraItems = document.querySelectorAll('.extra-transaction');
    const btnText = toggleBtn.querySelector('.btn-text');
    
    toggleBtn.addEventListener('click', function() {
        const expanded = this.getAttribute('data-expanded') === 'true';
        
        if (expanded) {
            // Collapse - hide items with animation
            extraItems.forEach(item => {
                item.classList.add('hiding');
                setTimeout(() => {
                    item.style.display = 'none';
                    item.classList.remove('hiding');
                }, 200);
            });
            btnText.textContent = 'Lihat Semua';
            this.classList.remove('expanded');
        } else {
            // Expand - show items with animation
            extraItems.forEach((item, index) => {
                item.style.display = 'flex';
                item.style.animationDelay = (index * 0.05) + 's';
            });
            btnText.textContent = 'Sembunyikan';
            this.classList.add('expanded');
        }
        
        this.setAttribute('data-expanded', (!expanded).toString());
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer-mobile.php'; ?>
