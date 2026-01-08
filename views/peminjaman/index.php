<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Daftar Peminjaman</h4>
                <small class="text-muted">Pantau status dan kembalikan barang</small>
            </div>
            <a href="/peminjaman/create" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($list as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                                <td><?= (int) $row['jumlah'] ?></td>
                                <td>
                                    <span class="badge-status <?= $row['status']; ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($row['status'] === 'dipinjam'): ?>
                                        <form action="/peminjaman/return" method="post" class="d-inline-flex gap-2 align-items-center">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <input type="text" name="kondisi_kembali" class="form-control form-control-sm" placeholder="Kondisi" required>
                                            <button class="btn btn-sm btn-primary">
                                                <i class="fas fa-undo-alt me-1"></i>Kembalikan
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <small class="text-muted">Selesai</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
