<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<style>
/* Dashboard Styles */
.dashboard-welcome {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 28px 32px;
    color: #fff;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}

.dashboard-welcome::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.dashboard-welcome::after {
    content: '';
    position: absolute;
    bottom: -30%;
    right: 10%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-title {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}

.welcome-subtitle {
    font-size: 15px;
    opacity: 0.9;
    margin-bottom: 16px;
}

.welcome-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}

/* Stat Cards */
.stat-card-modern {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 1px solid #f1f3f5;
    height: 100%;
}

.stat-card-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
}

.stat-icon-modern {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 16px;
}

.stat-icon-modern.blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; }
.stat-icon-modern.green { background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; }
.stat-icon-modern.yellow { background: linear-gradient(135deg, #eab308, #ca8a04); color: #fff; }
.stat-icon-modern.red { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; }
.stat-icon-modern.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: #fff; }
.stat-icon-modern.cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); color: #fff; }

.stat-number-modern {
    font-size: 32px;
    font-weight: 800;
    color: #1a1d21;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-label-modern {
    font-size: 14px;
    color: #6c757d;
    font-weight: 500;
}

.stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 6px;
    margin-top: 12px;
}

.stat-trend.up { background: #dcfce7; color: #16a34a; }
.stat-trend.down { background: #fee2e2; color: #dc2626; }
.stat-trend.neutral { background: #f3f4f6; color: #6b7280; }

/* Section Card */
.section-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    border: 1px solid #f1f3f5;
    margin-bottom: 0;
    display: flex;
    flex-direction: column;
}

.section-card.has-scroll {
    height: 360px;
    overflow: hidden;
}

.section-header {
    padding: 20px 24px;
    border-bottom: 1px solid #f1f3f5;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-title {
    font-size: 16px;
    font-weight: 700;
    color: #1a1d21;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.section-body {
    padding: 20px 24px;
}

.section-body.scrollable {
    padding: 16px 16px 16px 24px;
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
}

/* Custom Scrollbar - Webkit (Chrome, Safari, Edge) */
.section-body.scrollable::-webkit-scrollbar {
    width: 8px;
}

.section-body.scrollable::-webkit-scrollbar-track {
    background: #e9ecef;
    border-radius: 4px;
}

.section-body.scrollable::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 4px;
}

.section-body.scrollable::-webkit-scrollbar-thumb:hover {
    background: #2563eb;
}

/* Firefox scrollbar */
@supports (scrollbar-width: thin) {
    .section-body.scrollable {
        scrollbar-width: thin;
        scrollbar-color: #3b82f6 #e9ecef;
    }
}

/* Transaction List */
.transaction-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid #f1f3f5;
}

.transaction-item:last-child {
    border-bottom: none;
}

.transaction-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    overflow: hidden;
    background: #f1f3f5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 18px;
    flex-shrink: 0;
}

.transaction-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.transaction-info {
    flex: 1;
    min-width: 0;
}

.transaction-title {
    font-size: 14px;
    font-weight: 600;
    color: #1a1d21;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.transaction-meta {
    font-size: 12px;
    color: #6c757d;
}

.transaction-meta i {
    margin-right: 4px;
}

.transaction-status {
    flex-shrink: 0;
}

/* Top Items */
.top-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 0;
    border-bottom: 1px solid #f1f3f5;
}

.top-item:last-child {
    border-bottom: none;
}

.top-rank {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
}

.top-rank.gold { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #fff; }
.top-rank.silver { background: linear-gradient(135deg, #9ca3af, #6b7280); color: #fff; }
.top-rank.bronze { background: linear-gradient(135deg, #d97706, #b45309); color: #fff; }
.top-rank.normal { background: #f1f3f5; color: #6c757d; }

.top-item-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    overflow: hidden;
    background: #f1f3f5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 16px;
    flex-shrink: 0;
}

.top-item-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.top-item-info {
    flex: 1;
    min-width: 0;
}

.top-item-name {
    font-size: 14px;
    font-weight: 600;
    color: #1a1d21;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.top-item-category {
    font-size: 12px;
    color: #6c757d;
}

.top-item-count {
    text-align: right;
    flex-shrink: 0;
}

.top-item-count strong {
    display: block;
    font-size: 16px;
    font-weight: 700;
    color: #1a1d21;
}

.top-item-count small {
    font-size: 11px;
    color: #6c757d;
}

/* Empty State */
.empty-state-mini {
    text-align: center;
    padding: 32px 16px;
    color: #6c757d;
}

.empty-state-mini i {
    font-size: 32px;
    margin-bottom: 12px;
    opacity: 0.5;
}

.empty-state-mini p {
    margin: 0;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-welcome {
        padding: 20px;
    }
    
    .welcome-title {
        font-size: 22px;
    }
    
    .stat-number-modern {
        font-size: 24px;
    }
    
    .stat-label-modern {
        font-size: 12px;
    }
    
    .stat-icon-modern {
        width: 44px;
        height: 44px;
        font-size: 20px;
        margin-bottom: 12px;
    }
    
    .stat-card-modern {
        padding: 16px;
    }
}
</style>

<div class="content-header">
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="dashboard-welcome">
            <div class="welcome-content">
                <h1 class="welcome-title">
                    <?php
                    $hour = (int) date('H');
                    $greeting = 'Selamat Malam';
                    if ($hour >= 5 && $hour < 12) $greeting = 'Selamat Pagi';
                    elseif ($hour >= 12 && $hour < 15) $greeting = 'Selamat Siang';
                    elseif ($hour >= 15 && $hour < 18) $greeting = 'Selamat Sore';
                    echo $greeting;
                    ?>, <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Admin') ?>! 👋
                </h1>
                <p class="welcome-subtitle">Selamat datang di Dashboard SIPB. Kelola sistem peminjaman barang dengan mudah.</p>
                <span class="welcome-date">
                    <i class="fas fa-calendar-alt"></i>
                    <?= strftime('%A, %d %B %Y') ?: date('l, d F Y') ?>
                </span>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="row g-3 mb-4">
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number-modern"><?= $totalUser ?></div>
                    <div class="stat-label-modern">Total User</div>
                </div>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern green">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-number-modern"><?= $totalBarang ?></div>
                    <div class="stat-label-modern">Total Barang</div>
                </div>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern yellow">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-number-modern"><?= $pinjamAktif ?></div>
                    <div class="stat-label-modern">Peminjaman Aktif</div>
                </div>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern red">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number-modern"><?= $keterlambatan ?></div>
                    <div class="stat-label-modern">Keterlambatan</div>
                </div>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern purple">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-number-modern"><?= $menungguVerifikasi ?></div>
                    <div class="stat-label-modern">Menunggu Verifikasi</div>
                </div>
            </div>
            <div class="col-4 col-md-4 col-lg-2">
                <div class="stat-card-modern">
                    <div class="stat-icon-modern cyan">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number-modern"><?= $totalPengembalian ?></div>
                    <div class="stat-label-modern">Total Dikembalikan</div>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Recent Transactions -->
            <div class="col-lg-8 d-flex">
                <div class="section-card has-scroll w-100">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-history"></i>
                            Transaksi Terbaru
                        </h3>
                        <a href="/admin/laporan/peminjaman" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="section-body scrollable">
                        <?php if (empty($recentTransactions)): ?>
                            <div class="empty-state-mini">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada transaksi</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentTransactions as $row): ?>
                                <div class="transaction-item">
                                    <div class="transaction-icon">
                                        <?php if (!empty($row['gambar'])): ?>
                                            <img src="/uploads/barang/<?= htmlspecialchars($row['gambar']) ?>" alt="">
                                        <?php else: ?>
                                            <i class="fas fa-box"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="transaction-info">
                                        <div class="transaction-title"><?= htmlspecialchars($row['nama_barang']) ?></div>
                                        <div class="transaction-meta">
                                            <i class="fas fa-user"></i> <?= htmlspecialchars($row['nama_peminjam'] ?? 'User') ?>
                                            &bull;
                                            <i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?>
                                            &bull;
                                            <i class="fas fa-layer-group"></i> <?= (int)$row['jumlah'] ?> unit
                                        </div>
                                    </div>
                                    <div class="transaction-status">
                                        <?php
                                        $statusClass = match($row['status']) {
                                            'menunggu_verifikasi' => 'bg-warning',
                                            'dipinjam' => 'bg-info',
                                            'dikembalikan' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                        $statusText = match($row['status']) {
                                            'menunggu_verifikasi' => 'Menunggu',
                                            'dipinjam' => 'Dipinjam',
                                            'dikembalikan' => 'Kembali',
                                            default => $row['status']
                                        };
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Barang Sering Dipinjam -->
            <div class="col-lg-4 d-flex">
                <div class="section-card has-scroll w-100">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-fire"></i>
                            Barang Sering Dipinjam
                        </h3>
                    </div>
                    <div class="section-body scrollable">
                        <?php if (empty($topBarang)): ?>
                            <div class="empty-state-mini">
                                <i class="fas fa-box-open"></i>
                                <p>Belum ada data</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($topBarang as $index => $item): ?>
                                <div class="top-item">
                                    <div class="top-rank <?= match($index) { 0 => 'gold', 1 => 'silver', 2 => 'bronze', default => 'normal' } ?>">
                                        <?= $index + 1 ?>
                                    </div>
                                    <div class="top-item-icon">
                                        <?php if (!empty($item['gambar'])): ?>
                                            <img src="/uploads/barang/<?= htmlspecialchars($item['gambar']) ?>" alt="">
                                        <?php else: ?>
                                            <i class="fas fa-box"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="top-item-info">
                                        <div class="top-item-name"><?= htmlspecialchars($item['nama_barang']) ?></div>
                                        <div class="top-item-category"><?= htmlspecialchars($item['kategori'] ?? '-') ?></div>
                                    </div>
                                    <div class="top-item-count">
                                        <strong><?= (int)$item['total_pinjam'] ?>x</strong>
                                        <small>dipinjam</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-scroll animation for dashboard cards
document.addEventListener('DOMContentLoaded', function() {
    const scrollables = document.querySelectorAll('.section-body.scrollable');
    
    scrollables.forEach(function(container) {
        let scrollDirection = 1; // 1 = down, -1 = up
        let isHovered = false;
        let animationId = null;
        const scrollSpeed = 0.5; // pixels per frame
        const pauseAtEnd = 2000; // pause 2 seconds at top/bottom
        let isPaused = false;
        
        function autoScroll() {
            if (isHovered || isPaused) {
                animationId = requestAnimationFrame(autoScroll);
                return;
            }
            
            const maxScroll = container.scrollHeight - container.clientHeight;
            
            // Skip if no scroll needed
            if (maxScroll <= 0) {
                return;
            }
            
            container.scrollTop += scrollSpeed * scrollDirection;
            
            // Check if reached bottom
            if (container.scrollTop >= maxScroll) {
                scrollDirection = -1;
                isPaused = true;
                setTimeout(() => { isPaused = false; }, pauseAtEnd);
            }
            
            // Check if reached top
            if (container.scrollTop <= 0) {
                scrollDirection = 1;
                isPaused = true;
                setTimeout(() => { isPaused = false; }, pauseAtEnd);
            }
            
            animationId = requestAnimationFrame(autoScroll);
        }
        
        // Pause on hover
        container.addEventListener('mouseenter', function() {
            isHovered = true;
        });
        
        container.addEventListener('mouseleave', function() {
            isHovered = false;
        });
        
        // Start auto-scroll after a short delay
        setTimeout(function() {
            autoScroll();
        }, 1500);
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
