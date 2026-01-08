<?php include __DIR__ . '/../layouts/header.php'; ?>
<div class="content-wrapper d-flex align-items-center justify-content-center" style="min-height: 60vh;">
    <div class="text-center">
        <i class="fas fa-ban fa-4x text-danger mb-3"></i>
        <h4 class="mb-2">Akses Ditolak</h4>
        <p class="text-muted">Anda tidak memiliki izin untuk halaman ini.</p>
        <?php $role = $_SESSION['user']['role'] ?? ''; ?>
        <a class="btn btn-primary" href="/<?= $role ? 'peminjaman' : '' ?>">Kembali</a>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

