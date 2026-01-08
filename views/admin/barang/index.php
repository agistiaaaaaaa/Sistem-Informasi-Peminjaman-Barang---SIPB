<?php include __DIR__ . '/../../layouts/header.php'; ?>
<?php include __DIR__ . '/../../layouts/sidebar.php'; ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Data Barang</h4>
                <small class="text-muted">Kelola barang dan kategori.</small>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBarangModal">
                <i class="fas fa-plus me-1"></i>Tambah Barang
            </button>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">Gambar</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Kondisi</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($barang)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                    Belum ada data barang
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($barang as $b): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($b['gambar'])): ?>
                                            <img src="/uploads/barang/<?= htmlspecialchars($b['gambar']) ?>" 
                                                 alt="<?= htmlspecialchars($b['nama_barang']) ?>" 
                                                 class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 50px;">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><code><?= htmlspecialchars($b['kode_barang']) ?></code></td>
                                    <td><strong><?= htmlspecialchars($b['nama_barang']) ?></strong></td>
                                    <td><?= htmlspecialchars($b['nama_kategori'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge <?= $b['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                            <?= (int) $b['stok'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= htmlspecialchars($b['kondisi']) ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editBarangModal"
                                                data-kode="<?= htmlspecialchars($b['kode_barang']) ?>"
                                                data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                                                data-kategori="<?= (int) $b['kategori'] ?>"
                                                data-stok="<?= (int) $b['stok'] ?>"
                                                data-kondisi="<?= htmlspecialchars($b['kondisi']) ?>"
                                                data-gambar="<?= htmlspecialchars($b['gambar'] ?? '') ?>"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteBarangModal"
                                                data-kode="<?= htmlspecialchars($b['kode_barang']) ?>"
                                                data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="addBarangModal" tabindex="-1" aria-labelledby="addBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBarangModalLabel">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Tambah Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/admin/barang/store" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input name="nama_barang" class="form-control" required placeholder="Masukkan nama barang">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int) $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" min="0" value="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Barang</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Barang -->
<div class="modal fade" id="editBarangModal" tabindex="-1" aria-labelledby="editBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBarangModalLabel">
                    <i class="fas fa-edit text-warning me-2"></i>Edit Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/admin/barang/update" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="kode_barang" id="editKodeBarang">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Barang</label>
                        <input type="text" id="editKodeBarangDisplay" class="form-control" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input name="nama_barang" id="editNamaBarang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" id="editKategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int) $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" id="editStok" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kondisi</label>
                            <select name="kondisi" id="editKondisi" class="form-select">
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Baru (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                        <div id="currentImagePreview" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Barang -->
<div class="modal fade" id="deleteBarangModal" tabindex="-1" aria-labelledby="deleteBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteBarangModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>Hapus Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/admin/barang/delete" method="post">
                <div class="modal-body">
                    <input type="hidden" name="kode_barang" id="deleteKodeBarang">
                    <p class="mb-0">Apakah Anda yakin ingin menghapus barang:</p>
                    <p class="fw-bold text-danger" id="deleteNamaBarang"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Modal
    var editModal = document.getElementById('editBarangModal');
    editModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('editKodeBarang').value = button.dataset.kode;
        document.getElementById('editKodeBarangDisplay').value = button.dataset.kode;
        document.getElementById('editNamaBarang').value = button.dataset.nama;
        document.getElementById('editKategori').value = button.dataset.kategori;
        document.getElementById('editStok').value = button.dataset.stok;
        document.getElementById('editKondisi').value = button.dataset.kondisi;
        
        var preview = document.getElementById('currentImagePreview');
        if (button.dataset.gambar) {
            preview.innerHTML = '<img src="/uploads/barang/' + button.dataset.gambar + '" class="img-thumbnail" style="max-height: 80px;">';
        } else {
            preview.innerHTML = '<span class="text-muted small">Tidak ada gambar</span>';
        }
    });

    // Delete Modal
    var deleteModal = document.getElementById('deleteBarangModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('deleteKodeBarang').value = button.dataset.kode;
        document.getElementById('deleteNamaBarang').textContent = button.dataset.nama;
    });
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
