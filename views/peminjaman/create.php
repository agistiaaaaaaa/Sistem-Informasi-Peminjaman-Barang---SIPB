<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="content-header">
    <div class="container-fluid">
        <h4 class="mb-2">Tambah Peminjaman</h4>
        <p class="text-muted mb-0">Pastikan stok tersedia sebelum melakukan transaksi.</p>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <form action="/peminjaman/store" method="post" class="card card-body shadow-sm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Barang</label>
                    <select name="barang_kode" class="form-select" required>
                        <option value="">Pilih barang</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= htmlspecialchars($b['kode_barang']) ?>">
                                <?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= (int) $b['stok'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required placeholder="0">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-success"><i class="fas fa-save me-1"></i>Simpan</button>
                <a href="/peminjaman" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

