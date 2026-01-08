<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Data Barang</h4>
                <small class="text-muted">Kelola barang dan kategori.</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Kondisi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($barang as $b): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['kode_barang']) ?></td>
                                        <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                                        <td><?= htmlspecialchars($b['nama_kategori'] ?? '-') ?></td>
                                        <td><?= (int) $b['stok'] ?></td>
                                        <td><?= htmlspecialchars($b['kondisi']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Tambah Barang</h5>
                        <form action="/barang/store" method="post" class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Kode Barang</label>
                                <input name="kode_barang" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Barang</label>
                                <input name="nama_barang" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="">--Pilih--</option>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= (int) $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stok" class="form-control" min="0" value="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kondisi</label>
                                <input name="kondisi" class="form-control" value="baik">
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                                <a href="/barang" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

