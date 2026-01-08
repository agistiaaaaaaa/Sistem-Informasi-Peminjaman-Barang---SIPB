<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/petugas/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Laporan</h1>
    </div>

    <!-- Info Card -->
    <div class="info-card" style="background: #e8f4ff; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #0d6efd; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Akses Terbatas</strong>
                Petugas hanya dapat melihat laporan. Tidak dapat mengubah atau menghapus data.
            </div>
        </div>
    </div>

    <!-- Filter Kalender -->
    <div class="filter-card" style="background: #fff; border-radius: 12px; padding: 16px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
            <i class="fas fa-calendar-alt" style="color: #0d6efd; font-size: 18px;"></i>
            <h3 style="font-size: 15px; font-weight: 600; margin: 0; color: #1a1d21;">Filter Periode</h3>
        </div>
        <form method="get" action="/petugas/laporan" id="filterForm" style="display: flex; flex-direction: column; gap: 12px;" onsubmit="this.querySelector('input[name=page]') && this.querySelector('input[name=page]').remove();">
            <input type="hidden" name="page" value="1">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #6c757d; margin-bottom: 6px;">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" id="tanggalDari" class="form-control" 
                           value="<?= htmlspecialchars($_GET['tanggal_dari'] ?? '') ?>" 
                           style="width: 100%; padding: 10px; border: 1px solid #eef1f6; border-radius: 8px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #6c757d; margin-bottom: 6px;">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" id="tanggalSampai" class="form-control" 
                           value="<?= htmlspecialchars($_GET['tanggal_sampai'] ?? '') ?>" 
                           style="width: 100%; padding: 10px; border: 1px solid #eef1f6; border-radius: 8px; font-size: 14px;">
                </div>
            </div>
            
            <!-- Filter Status -->
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #6c757d; margin-bottom: 6px;">Filter Status</label>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 6px; padding: 8px 12px; background: #f8f9fa; border: 2px solid <?= ($_GET['status'] ?? '') === 'dipinjam' ? '#0d6efd' : '#eef1f6' ?>; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500;">
                        <input type="radio" name="status" value="dipinjam" <?= ($_GET['status'] ?? '') === 'dipinjam' ? 'checked' : '' ?> style="margin: 0;">
                        <span style="color: <?= ($_GET['status'] ?? '') === 'dipinjam' ? '#0d6efd' : '#495057' ?>;">Dipinjam</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 8px 12px; background: #f8f9fa; border: 2px solid <?= ($_GET['status'] ?? '') === 'menunggu_verifikasi' ? '#ffc107' : '#eef1f6' ?>; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500;">
                        <input type="radio" name="status" value="menunggu_verifikasi" <?= ($_GET['status'] ?? '') === 'menunggu_verifikasi' ? 'checked' : '' ?> style="margin: 0;">
                        <span style="color: <?= ($_GET['status'] ?? '') === 'menunggu_verifikasi' ? '#ffc107' : '#495057' ?>;">Belum Diverifikasi</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 8px 12px; background: #f8f9fa; border: 2px solid <?= ($_GET['status'] ?? '') === 'dikembalikan' ? '#198754' : '#eef1f6' ?>; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500;">
                        <input type="radio" name="status" value="dikembalikan" <?= ($_GET['status'] ?? '') === 'dikembalikan' ? 'checked' : '' ?> style="margin: 0;">
                        <span style="color: <?= ($_GET['status'] ?? '') === 'dikembalikan' ? '#198754' : '#495057' ?>;">Dikembalikan</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 8px 12px; background: #f8f9fa; border: 2px solid <?= empty($_GET['status']) ? '#6c757d' : '#eef1f6' ?>; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500;">
                        <input type="radio" name="status" value="" <?= empty($_GET['status']) ? 'checked' : '' ?> style="margin: 0;">
                        <span style="color: <?= empty($_GET['status']) ? '#6c757d' : '#495057' ?>;">Semua</span>
                    </label>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-filter" style="flex: 1; padding: 10px; background: #0d6efd; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <?php if (!empty($_GET['tanggal_dari']) || !empty($_GET['tanggal_sampai']) || !empty($_GET['status'])): ?>
                    <a href="/petugas/laporan" class="btn-reset" style="padding: 10px 16px; background: #6c757d; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-times"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
            <?php if (!empty($_GET['tanggal_dari']) || !empty($_GET['tanggal_sampai']) || !empty($_GET['status'])): ?>
                <div style="padding: 10px; background: #f8f9fa; border-radius: 8px; font-size: 12px; color: #495057;">
                    <i class="fas fa-info-circle"></i> 
                    <?php if (!empty($_GET['tanggal_dari']) || !empty($_GET['tanggal_sampai'])): ?>
                        Menampilkan data dari 
                        <strong><?= !empty($_GET['tanggal_dari']) ? date('d M Y', strtotime($_GET['tanggal_dari'])) : 'awal' ?></strong> 
                        sampai 
                        <strong><?= !empty($_GET['tanggal_sampai']) ? date('d M Y', strtotime($_GET['tanggal_sampai'])) : 'akhir' ?></strong>
                        <?php if (!empty($_GET['status'])): ?><br><?php endif; ?>
                    <?php endif; ?>
                    <?php if (!empty($_GET['status'])): ?>
                        Status: <strong><?= match($_GET['status']) {
                            'dipinjam' => 'Dipinjam',
                            'menunggu_verifikasi' => 'Belum Diverifikasi',
                            'dikembalikan' => 'Dikembalikan',
                            default => 'Semua'
                        } ?></strong>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Report Cards -->
    <div class="stats-container">
        <div class="stat-card stat-active">
            <div class="stat-icon"><i class="fas fa-hand-holding"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $totalPeminjaman ?? 0 ?></span>
                <span class="stat-label">Total Peminjaman</span>
            </div>
        </div>
        <div class="stat-card stat-done">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $totalPengembalian ?? 0 ?></span>
                <span class="stat-label">Total Pengembalian</span>
            </div>
        </div>
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $totalKeterlambatan ?? 0 ?></span>
                <span class="stat-label">Keterlambatan</span>
            </div>
        </div>
    </div>

    <!-- Report List -->
    <div class="section-title">
        <h3>Detail Laporan</h3>
    </div>

    <div class="borrowing-list">
        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <p>Belum ada data laporan</p>
            </div>
        <?php else: ?>
            <?php foreach ($list as $row): 
                $transaksiCount = (int) ($row['transaksi_count'] ?? 1);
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
                            <span>
                                <i class="fas fa-layer-group"></i> <?= (int)$row['jumlah'] ?> unit
                                <?php if ($transaksiCount > 1): ?>
                                    <span class="tag-merged">Total dari <?= $transaksiCount ?> transaksi</span>
                                <?php endif; ?>
                            </span>
                        </p>
                        <?php if (!empty($row['nama_peminjam'])): ?>
                            <p class="borrow-meta" style="margin-top: 4px; display: flex; align-items: center; gap: 6px;">
                                <?php 
                                $fotoProfil = $row['foto_profil_peminjam'] ?? null;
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
                                         style="width: 20px; height: 20px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(0,0,0,0.1);"
                                         onerror="this.style.display='none';">
                                <?php endif; ?>
                                <span><i class="fas fa-user"></i> <?= htmlspecialchars($row['nama_peminjam']) ?></span>
                            </p>
                        <?php endif; ?>
                        <?php if ($row['status'] === 'dikembalikan' && !empty($row['tanggal_kembali'])): ?>
                            <p class="borrow-meta" style="margin-top: 4px;">
                                <span><i class="fas fa-calendar-check"></i> Kembali: <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($row['denda']) && $row['denda'] > 0): ?>
                            <p class="borrow-meta" style="margin-top: 4px; color: #dc3545;">
                                <span><i class="fas fa-money-bill-wave"></i> Denda: Rp <?= number_format($row['denda'], 0, ',', '.') ?></span>
                            </p>
                        <?php endif; ?>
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

    <!-- Pagination -->
    <?php if (isset($totalPages) && $totalPages > 1): ?>
        <div class="pagination-container" style="display: flex; justify-content: space-between; align-items: center; margin-top: 24px; padding: 16px; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 13px; color: #6c757d;">
                Halaman <?= $currentPage ?> dari <?= $totalPages ?>
                <br>
                <small>Menampilkan <?= count($list) ?> dari <?= $totalPeminjaman ?> data</small>
            </div>
            <div style="display: flex; gap: 8px;">
                <?php
                // Build query string untuk filter tanggal dan status
                $queryParams = [];
                if (!empty($_GET['tanggal_dari'])) {
                    $queryParams['tanggal_dari'] = $_GET['tanggal_dari'];
                }
                if (!empty($_GET['tanggal_sampai'])) {
                    $queryParams['tanggal_sampai'] = $_GET['tanggal_sampai'];
                }
                if (!empty($_GET['status'])) {
                    $queryParams['status'] = $_GET['status'];
                }
                $queryString = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
                ?>
                
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?><?= $queryString ?>" 
                       class="btn-pagination" 
                       style="padding: 10px 16px; background: #0d6efd; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-chevron-left"></i> Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="btn-pagination-disabled" 
                          style="padding: 10px 16px; background: #e9ecef; color: #adb5bd; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px; cursor: not-allowed;">
                        <i class="fas fa-chevron-left"></i> Sebelumnya
                    </span>
                <?php endif; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?><?= $queryString ?>" 
                       class="btn-pagination" 
                       style="padding: 10px 16px; background: #0d6efd; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                        Selanjutnya <i class="fas fa-chevron-right"></i>
                    </a>
                <?php else: ?>
                    <span class="btn-pagination-disabled" 
                          style="padding: 10px 16px; background: #e9ecef; color: #adb5bd; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px; cursor: not-allowed;">
                        Selanjutnya <i class="fas fa-chevron-right"></i>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.filter-card input[type="date"] {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.filter-card input[type="date"]:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.btn-filter:hover {
    background: #0a58ca !important;
}

.btn-reset:hover {
    background: #5a6268 !important;
}

.btn-pagination {
    transition: all 0.2s ease;
}

.btn-pagination:hover {
    background: #0a58ca !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
}

.tag-merged {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-left: 6px;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(13, 110, 253, 0.12);
    color: #0a58ca;
    font-size: 11px;
    font-weight: 600;
}

@media (max-width: 480px) {
    .filter-card > form > div:first-child {
        grid-template-columns: 1fr !important;
    }
    
    .pagination-container {
        flex-direction: column !important;
        gap: 16px !important;
        text-align: center !important;
    }
    
    .pagination-container > div:last-child {
        width: 100%;
        justify-content: center !important;
    }
    
    .btn-pagination, .btn-pagination-disabled {
        flex: 1;
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    const filterForm = document.getElementById('filterForm');
    
    // Validasi tanggal
    if (tanggalDari && tanggalSampai) {
        tanggalDari.addEventListener('change', function() {
            if (tanggalSampai.value && this.value > tanggalSampai.value) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir!');
                this.value = '';
            }
        });
        
        tanggalSampai.addEventListener('change', function() {
            if (tanggalDari.value && this.value < tanggalDari.value) {
                alert('Tanggal akhir tidak boleh lebih kecil dari tanggal mulai!');
                this.value = '';
            }
        });
    }
    
    // Set max date ke hari ini
    const today = new Date().toISOString().split('T')[0];
    if (tanggalDari) {
        tanggalDari.setAttribute('max', today);
    }
    if (tanggalSampai) {
        tanggalSampai.setAttribute('max', today);
    }
});
</script>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>

