<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/petugas/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Daftar Peminjaman</h1>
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
                <p>Belum ada data peminjaman</p>
                <a href="/petugas/peminjaman/create" class="btn-primary-sm">Input Peminjaman</a>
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
                    </div>
                    <div class="borrow-status">
                        <?php if ($row['status'] === 'dipinjam'): ?>
                            <a href="/petugas/pengembalian?id=<?= (int)$row['id'] ?>" class="btn-return-sm">
                                <i class="fas fa-undo-alt"></i> Kembalikan
                            </a>
                        <?php else: ?>
                            <span class="status-badge status-done">Kembali</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.btn-return-sm {
    display: inline-block;
    padding: 6px 12px;
    background: #198754;
    color: #fff;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}
.btn-return-sm:hover {
    background: #157347;
    color: #fff;
}
</style>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
