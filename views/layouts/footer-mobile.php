<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isActive = fn($path) => strpos($currentPath, $path) !== false ? 'active' : '';
$role = $_SESSION['user']['role'] ?? null;
?>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <?php if ($role === 'peminjam'): ?>
        <a href="/peminjam/dashboard" class="nav-item <?= $isActive('/peminjam/dashboard') ?>">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        <a href="/peminjam/barang" class="nav-item <?= $isActive('/peminjam/barang') ?>">
            <i class="fas fa-boxes"></i>
            <span>Barang</span>
        </a>
        <a href="/peminjam/peminjaman/create" class="nav-item nav-item-center">
            <div class="nav-center-btn">
                <i class="fas fa-plus"></i>
            </div>
            <span>Pinjam</span>
        </a>
        <a href="/peminjam/peminjaman" class="nav-item <?= $isActive('/peminjam/peminjaman') && !strpos($currentPath, 'create') ? 'active' : '' ?>">
            <i class="fas fa-clipboard-list"></i>
            <span>Riwayat</span>
        </a>
        <a href="/peminjam/profil" class="nav-item <?= $isActive('/peminjam/profil') ?>">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    <?php elseif ($role === 'petugas'): ?>
        <?php
        // Ambil jumlah yang belum diverifikasi untuk badge
        $menungguVerifikasiCount = 0;
        try {
            // Pastikan autoload sudah di-load
            if (!class_exists('\App\Models\Peminjaman')) {
                require_once __DIR__ . '/../../config/autoload.php';
            }
            $peminjamanModel = new \App\Models\Peminjaman();
            $menungguVerifikasiCount = count($peminjamanModel->getMenungguVerifikasi());
        } catch (\Exception $e) {
            // Ignore error jika model tidak bisa diakses
            $menungguVerifikasiCount = 0;
        }
        ?>
        <a href="/petugas/dashboard" class="nav-item <?= $isActive('/petugas/dashboard') ?>">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        <a href="/petugas/verifikasi" class="nav-item <?= $isActive('/petugas/verifikasi') ?>" style="position: relative;">
            <i class="fas fa-check-circle"></i>
            <span>Verifikasi</span>
            <?php if ($menungguVerifikasiCount > 0): ?>
                <span class="nav-badge" style="position: absolute; top: -2px; right: 8px; background: #dc3545; color: #fff; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; border: 2px solid #fff;">
                    <?= $menungguVerifikasiCount > 9 ? '9+' : $menungguVerifikasiCount ?>
                </span>
            <?php endif; ?>
        </a>
        <a href="/petugas/peminjaman/create" class="nav-item nav-item-center">
            <div class="nav-center-btn">
                <i class="fas fa-plus"></i>
            </div>
            <span>Tambah</span>
        </a>
        <a href="/petugas/pengembalian" class="nav-item <?= $isActive('/petugas/pengembalian') ?>">
            <i class="fas fa-undo-alt"></i>
            <span>Kembali</span>
        </a>
        <a href="/petugas/laporan" class="nav-item <?= $isActive('/petugas/laporan') ?>">
            <i class="fas fa-file-alt"></i>
            <span>Laporan</span>
        </a>
    <?php endif; ?>
</nav>

<?php if ($role === 'peminjam'): ?>
    <a href="/peminjam/peminjaman/create" class="desktop-fab" title="Pinjam">
        <i class="fas fa-plus"></i>
    </a>
<?php elseif ($role === 'petugas'): ?>
    <a href="/petugas/peminjaman/create" class="desktop-fab" title="Tambah">
        <i class="fas fa-plus"></i>
    </a>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Pull to refresh simulation
let touchStart = 0;
document.addEventListener('touchstart', e => touchStart = e.touches[0].clientY);
document.addEventListener('touchend', e => {
    if (window.scrollY === 0 && e.changedTouches[0].clientY - touchStart > 100) {
        location.reload();
    }
});
</script>
<?php include __DIR__ . '/../components/confirm-modal.php'; ?>
</body>
</html>

