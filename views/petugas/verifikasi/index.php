<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['toast_reject']) || isset($_SESSION['toast_success'])): ?>
        <script>
        (function() {
            const toastMessage = <?= json_encode($_SESSION['toast_reject'] ?? $_SESSION['toast_success'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            const toastType = <?= isset($_SESSION['toast_reject']) ? "'success'" : "'success'"; ?>;
            function fireToast() {
                if (typeof showToast === 'function') {
                    showToast(toastMessage, toastType);
                } else {
                    setTimeout(fireToast, 100);
                }
            }
            document.addEventListener('DOMContentLoaded', fireToast);
        })();
        </script>
        <?php unset($_SESSION['toast_reject'], $_SESSION['toast_success']); ?>
    <?php endif; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <a href="/petugas/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Verifikasi Peminjaman</h1>
    </div>

    <!-- Info Card -->
    <div class="info-card" style="background: #fff3cd; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #b58100; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Verifikasi Peminjaman</strong>
                Pastikan stok barang mencukupi sebelum memverifikasi. Setelah diverifikasi, stok akan otomatis berkurang.
            </div>
        </div>
    </div>

    <!-- Borrowing List -->
    <div class="borrowing-list">
        <?php if (empty($list)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Tidak ada peminjaman yang menunggu verifikasi</p>
                <a href="/petugas/dashboard" class="btn-primary-sm">Kembali ke Dashboard</a>
            </div>
        <?php else: ?>
            <?php foreach ($list as $row): ?>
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
                            <span><i class="fas fa-calendar"></i> <?= date('d M Y H:i', strtotime($row['tanggal_pinjam'])) ?> WITA</span>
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
                        <?php
                        // Cek stok tersedia
                        $stokTersedia = $row['stok'] ?? 0;
                        $jumlahPinjam = (int)$row['jumlah'];
                        if ($stokTersedia < $jumlahPinjam):
                        ?>
                            <p class="borrow-meta" style="margin-top: 4px; color: #dc3545;">
                                <span><i class="fas fa-exclamation-triangle"></i> Stok tidak mencukupi (Stok: <?= $stokTersedia ?>)</span>
                            </p>
                        <?php else: ?>
                            <p class="borrow-meta" style="margin-top: 4px; color: #198754;">
                                <span><i class="fas fa-check-circle"></i> Stok tersedia (<?= $stokTersedia ?> unit)</span>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="borrow-status" style="display: flex; flex-direction: column; gap: 6px;">
                        <?php if ($stokTersedia >= $jumlahPinjam): ?>
                            <form action="/petugas/verifikasi/approve" method="post" style="margin: 0;">
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                <button type="submit" class="btn-verify-sm" style="width: 100%;">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            </form>
                        <?php endif; ?>
                        <button type="button"
                                class="btn-detail-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModal"
                                data-barang="<?= htmlspecialchars($row['nama_barang']) ?>"
                                data-tanggal="<?= date('d M Y H:i', strtotime($row['tanggal_pinjam'])) ?> WITA"
                                data-peminjam="<?= htmlspecialchars($row['nama_peminjam'] ?? 'User #' . $row['peminjam_id']) ?>"
                                data-jumlah="<?= (int)$row['jumlah'] ?> unit"
                                data-stok="<?= $stokTersedia ?> unit"
                                data-status="Menunggu Verifikasi"
                                data-keperluan="<?= htmlspecialchars($row['keperluan'] ?? 'Tidak ada catatan') ?>">
                            <i class="fas fa-info-circle"></i> Detail
                        </button>
                        <button type="button" class="btn-reject-sm" style="width: 100%;" 
                                onclick="confirmReject('/petugas/verifikasi/reject', {id: <?= (int)$row['id'] ?>}, 'Tolak Peminjaman', 'Apakah Anda yakin ingin menolak peminjaman ini?<br><strong><?= htmlspecialchars($row['nama_barang']) ?></strong><br>Peminjam: <?= htmlspecialchars($row['nama_peminjam'] ?? 'User #' . $row['peminjam_id']) ?><br>Jumlah: <?= (int)$row['jumlah'] ?> unit<br><br>Peminjaman yang ditolak akan dihapus dari sistem.')">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px;">
            <div class="modal-header" style="border: none;">
                <h5 class="modal-title"><i class="fas fa-info-circle text-primary me-2"></i>Detail Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="detail-row">
                    <span>Barang</span>
                    <strong id="detailBarang">-</strong>
                </div>
                <div class="detail-row">
                    <span>Peminjam</span>
                    <strong id="detailPeminjam">-</strong>
                </div>
                <div class="detail-row">
                    <span>Tanggal Pinjam</span>
                    <strong id="detailTanggal">-</strong>
                </div>
                <div class="detail-row">
                    <span>Jumlah</span>
                    <strong id="detailJumlah">-</strong>
                </div>
                <div class="detail-row">
                    <span>Stok Tersedia</span>
                    <strong id="detailStok">-</strong>
                </div>
                <div class="detail-row">
                    <span>Keperluan</span>
                    <strong id="detailKeperluan">-</strong>
                </div>
                <div class="detail-row">
                    <span>Status</span>
                    <span class="badge bg-warning text-dark" id="detailStatus">Menunggu Verifikasi</span>
                </div>
            </div>
            <div class="modal-footer" style="border: none;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var detailModal = document.getElementById('detailModal');
    if (detailModal) {
        detailModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) return;

            document.getElementById('detailBarang').textContent = button.getAttribute('data-barang') || '-';
            document.getElementById('detailPeminjam').textContent = button.getAttribute('data-peminjam') || '-';
            document.getElementById('detailTanggal').textContent = button.getAttribute('data-tanggal') || '-';
            document.getElementById('detailJumlah').textContent = button.getAttribute('data-jumlah') || '-';
            document.getElementById('detailStok').textContent = button.getAttribute('data-stok') || '-';
            document.getElementById('detailKeperluan').textContent = button.getAttribute('data-keperluan') || '-';
            document.getElementById('detailStatus').textContent = button.getAttribute('data-status') || 'Menunggu Verifikasi';
        });
    }
});
</script>

<style>
.btn-verify-sm {
    display: inline-block;
    padding: 8px 14px;
    background: #198754;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}
.btn-verify-sm:hover {
    background: #157347;
    color: #fff;
}
.btn-detail-sm {
    display: inline-block;
    padding: 8px 14px;
    background: #0d6efd;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}
.btn-detail-sm:hover {
    background: #0b5ed7;
    color: #fff;
}
.btn-reject-sm {
    display: inline-block;
    padding: 8px 14px;
    background: #dc3545;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}
.btn-reject-sm:hover {
    background: #bb2d3b;
    color: #fff;
}
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f1f3f5;
    font-size: 14px;
}
.detail-row:last-child {
    border-bottom: none;
}
.detail-row span:first-child {
    color: #6c757d;
}
</style>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>

