<?php include __DIR__ . '/../../layouts/header.php'; ?>
<?php include __DIR__ . '/../../layouts/sidebar.php'; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">Laporan Pengembalian</h4>
            <small class="text-muted">Daftar pengembalian dan kondisi.</small>
        </div>
    </div>
</div>

<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$activeTab = function(string $prefix) use ($path) { return str_starts_with($path, $prefix) ? 'active' : ''; };
?>
<div class="mobile-app" style="margin-top:-8px;">
    <div class="tabs">
        <a href="/admin/laporan/peminjaman" class="tab-item <?= $activeTab('/admin/laporan/peminjaman') ?>">Peminjaman</a>
        <a href="/admin/laporan/pengembalian" class="tab-item <?= $activeTab('/admin/laporan/pengembalian') ?>">Pengembalian</a>
        <a href="/admin/laporan/keterlambatan" class="tab-item <?= $activeTab('/admin/laporan/keterlambatan') ?>">Keterlambatan</a>
    </div>
    <div style="height:8px;"></div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <!-- Filter Section -->
            <div class="card-header bg-white border-bottom">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small text-muted mb-1">Cari Peminjam/Barang</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Ketik nama peminjam atau barang..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search me-1"></i> Filter
                        </button>
                        <a href="/admin/laporan/pengembalian" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Tanggal Kembali</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($list)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                                    Belum ada data pengembalian
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($list as $row): ?>
                                <?php 
                                $transaksiCount = isset($row['transaksi_count']) ? (int)$row['transaksi_count'] : 1;
                                $ids = $row['ids'] ?? (string)$row['id'];
                                ?>
                                <tr>
                                    <td><?= $row['tanggal_kembali'] ? date('d M Y H:i', strtotime($row['tanggal_kembali'])) . ' WITA' : '-' ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_barang']) ?>
                                        <?php if ($transaksiCount > 1): ?>
                                            <br><small class="text-muted"><i class="fas fa-layer-group me-1"></i><?= $transaksiCount ?>x transaksi</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= (int) $row['jumlah'] ?> unit</strong>
                                        <?php if ($transaksiCount > 1): ?>
                                            <br><small class="text-success"><i class="fas fa-check-circle me-1"></i>Total digabung</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['kondisi_kembali'] ?? '-') ?></td>
                                    <td><span class="badge bg-success">Dikembalikan</span></td>
                                    <td class="text-end d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailPengembalianModal"
                                            data-barang="<?= htmlspecialchars($row['nama_barang']) ?>"
                                            data-peminjam="<?= htmlspecialchars($row['nama_peminjam'] ?? 'User #' . $row['peminjam_id']) ?>"
                                            data-tanggal-pinjam="<?= date('d M Y H:i', strtotime($row['tanggal_pinjam'])) ?> WITA"
                                            data-tanggal-kembali="<?= $row['tanggal_kembali'] ? date('d M Y H:i', strtotime($row['tanggal_kembali'])) . ' WITA' : '-' ?>"
                                            data-jumlah="<?= (int)$row['jumlah'] ?> unit<?= $transaksiCount > 1 ? ' (dari ' . $transaksiCount . ' transaksi)' : '' ?>"
                                            data-keperluan="<?= htmlspecialchars($row['keperluan'] ?? 'Tidak ada catatan') ?>"
                                            data-kondisi="<?= htmlspecialchars($row['kondisi_kembali'] ?? '-') ?>"
                                            data-denda="<?= isset($row['denda']) ? 'Rp ' . number_format((float)$row['denda'], 0, ',', '.') : '-' ?>">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete('/admin/laporan/delete', {ids: '<?= $ids ?>', type: 'pengembalian'}, 'Hapus Data Pengembalian', 'Apakah Anda yakin ingin menghapus <?= $transaksiCount > 1 ? $transaksiCount . ' transaksi' : 'data' ?> pengembalian ini?<br><strong><?= htmlspecialchars($row['nama_barang']) ?></strong><br>Total: <?= (int)$row['jumlah'] ?> unit<br><br>Tindakan ini tidak dapat dibatalkan.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        <?php if ($total > 0): ?>
                            Menampilkan <?= min(($currentPage - 1) * 5 + 1, $total) ?> - <?= min($currentPage * 5, $total) ?> dari <?= $total ?> data
                        <?php else: ?>
                            Tidak ada data
                        <?php endif; ?>
                    </small>
                    <?php if (isset($totalPages) && $totalPages > 1): ?>
                        <div class="d-flex gap-2">
                            <?php 
                            $queryParams = $_GET;
                            unset($queryParams['page']);
                            $queryString = http_build_query($queryParams);
                            $queryPrefix = $queryString ? '&' : '';
                            ?>
                            <?php if ($currentPage > 1): ?>
                                <a href="?page=<?= $currentPage - 1 ?><?= $queryPrefix . $queryString ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-chevron-left"></i> Sebelumnya
                                </a>
                            <?php endif; ?>
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="?page=<?= $currentPage + 1 ?><?= $queryPrefix . $queryString ?>" class="btn btn-sm btn-primary">
                                    Selanjutnya <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<!-- Detail Pengembalian Modal -->
<div class="modal fade" id="detailPengembalianModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-undo-alt text-primary me-2"></i>Detail Pengembalian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="detail-row"><span>Barang</span><strong id="pgBarang">-</strong></div>
                <div class="detail-row"><span>Peminjam</span><strong id="pgPeminjam">-</strong></div>
                <div class="detail-row"><span>Tanggal Pinjam</span><strong id="pgTanggalPinjam">-</strong></div>
                <div class="detail-row"><span>Tanggal Kembali</span><strong id="pgTanggalKembali">-</strong></div>
                <div class="detail-row"><span>Jumlah</span><strong id="pgJumlah">-</strong></div>
                <div class="detail-row"><span>Keperluan</span><strong id="pgKeperluan">-</strong></div>
                <div class="detail-row"><span>Kondisi Kembali</span><strong id="pgKondisi">-</strong></div>
                <div class="detail-row"><span>Denda</span><strong id="pgDenda">-</strong></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f1f3f5;
}
.detail-row:last-child {
    border-bottom: none;
}
.detail-row span:first-child {
    color: #6c757d;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('detailPengembalianModal');
    if (!modalEl) return;

    modalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;

        document.getElementById('pgBarang').textContent = button.getAttribute('data-barang') || '-';
        document.getElementById('pgPeminjam').textContent = button.getAttribute('data-peminjam') || '-';
        document.getElementById('pgTanggalPinjam').textContent = button.getAttribute('data-tanggal-pinjam') || '-';
        document.getElementById('pgTanggalKembali').textContent = button.getAttribute('data-tanggal-kembali') || '-';
        document.getElementById('pgJumlah').textContent = button.getAttribute('data-jumlah') || '-';
        document.getElementById('pgKeperluan').textContent = button.getAttribute('data-keperluan') || '-';
        document.getElementById('pgKondisi').textContent = button.getAttribute('data-kondisi') || '-';
        document.getElementById('pgDenda').textContent = button.getAttribute('data-denda') || '-';
    });
});
</script>
