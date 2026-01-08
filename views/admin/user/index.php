<?php include __DIR__ . '/../../layouts/header.php'; ?>
<?php include __DIR__ . '/../../layouts/sidebar.php'; ?>

<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Manajemen User</h4>
            <small class="text-muted">Kelola akun dan role.</small>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-add-user">
            <i class="fas fa-plus me-1"></i> Tambah User
        </button>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</hth>
                            <th class="text-end">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <?php 
                                        $fotoProfil = $u['foto_profil'] ?? null;
                                        ?>
                                        <?php if (!empty($fotoProfil)): ?>
                                            <img src="/uploads/profil/<?= htmlspecialchars($fotoProfil) ?>?v=<?= time() ?>" 
                                                 alt="Foto Profil" 
                                                 style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;"
                                                 onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #e9ecef; display: none; align-items: center; justify-content: center; color: #6c757d; font-size: 14px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php else: ?>
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 14px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($u['nama']) ?></span>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($u['role']) ?></span></td>
                                <td class="text-end d-flex justify-content-end gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-edit"
                                        data-id="<?= (int) $u['id'] ?>"
                                        data-nama="<?= htmlspecialchars($u['nama']) ?>"
                                        data-role="<?= htmlspecialchars($u['role']) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-edit-user"
                                    >
                                        <i class="fas fa-edit me-1"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete('/admin/user/delete', {id: <?= (int)$u['id'] ?>}, 'Hapus User', 'Apakah Anda yakin ingin menghapus user ini?<br><strong><?= htmlspecialchars($u['nama']) ?></strong><br>Username: <?= htmlspecialchars($u['username']) ?><br>Role: <?= htmlspecialchars($u['role']) ?><br><br>Tindakan ini tidak dapat dibatalkan.')">
                                        <i class="fas fa-trash me-1"></i>
                                        <span>Hapus</span>
                                    </button>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modal-add-user" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/admin/user/store" method="post">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama</label>
                        <input name="nama" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Username</label>
                        <input name="username" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="peminjam">Peminjam</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modal-edit-user" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-edit-user" action="/admin/user/update" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama</label>
                        <input name="nama" id="edit-nama" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Username</label>
                        <input name="username" id="edit-username" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" id="edit-role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="peminjam">Peminjam</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Password (isi jika ingin ganti)</label>
                        <input name="password" id="edit-password" type="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editId = document.getElementById('edit-id');
    const editNama = document.getElementById('edit-nama');
    const editUsername = document.getElementById('edit-username');
    const editRole = document.getElementById('edit-role');
    const editPassword = document.getElementById('edit-password');

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            editId.value = btn.dataset.id;
            editNama.value = btn.dataset.nama;
            editUsername.value = btn.dataset.username || '';
            editRole.value = btn.dataset.role;
            editPassword.value = '';
        });
    });
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

