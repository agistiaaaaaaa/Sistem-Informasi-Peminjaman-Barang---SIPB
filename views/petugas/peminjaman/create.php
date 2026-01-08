<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/petugas/peminjaman" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Input Peminjaman</h1>
    </div>

    <!-- Form -->
    <form action="/petugas/peminjaman/store" method="post" class="form-card">
        <div class="form-group">
            <label class="form-label">Pilih Peminjam <span class="text-danger">*</span></label>
            <select name="peminjam_id" id="peminjamSelect" class="form-select" required>
                <option value="">-- Pilih Peminjam --</option>
                <?php foreach ($peminjam as $p): ?>
                    <option value="<?= (int)$p['id'] ?>">
                        <?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="form-hint">Pilih peminjam yang akan meminjam barang</small>
        </div>

        <div class="form-group">
            <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
            <select name="barang_kode" id="barangSelect" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                    <?php if ($b['stok'] > 0): ?>
                    <option value="<?= htmlspecialchars($b['kode_barang']) ?>" 
                            data-stok="<?= (int)$b['stok'] ?>"
                            data-nama="<?= htmlspecialchars($b['nama_barang']) ?>">
                        <?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= (int)$b['stok'] ?>)
                    </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
            <small class="form-hint">Hanya menampilkan barang yang tersedia</small>
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah yang Dipinjam <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" id="jumlahInput" class="form-control" min="1" required placeholder="Masukkan jumlah" value="1">
            <small class="form-hint" id="stokHint">Maksimal sesuai stok yang tersedia</small>
        </div>

        <div class="form-group">
            <label class="form-label">Keperluan (Opsional)</label>
            <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Praktikum, Acara, dll">
            <small class="form-hint">Tuliskan penggunaan barang jika diperlukan</small>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Peminjaman
        </button>
        
        <a href="/petugas/peminjaman" class="btn-secondary">Batal</a>
    </form>

    <!-- Info Card -->
    <div class="info-card" style="background: #e8f4ff; border-radius: 12px; padding: 16px; margin-top: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #0d6efd; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Informasi</strong>
                Pastikan stok barang mencukupi sebelum menyimpan. Stok akan otomatis berkurang setelah peminjaman tersimpan.
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('barangSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stok = parseInt(selectedOption.dataset.stok) || 0;
    const nama = selectedOption.dataset.nama || '';
    const jumlahInput = document.getElementById('jumlahInput');
    const stokHint = document.getElementById('stokHint');
    
    if (stok > 0) {
        jumlahInput.max = stok;
        jumlahInput.value = Math.min(parseInt(jumlahInput.value) || 1, stok);
        stokHint.textContent = `Maksimal: ${stok} unit (Stok tersedia: ${stok})`;
        stokHint.style.color = '#198754';
    } else {
        jumlahInput.max = '';
        stokHint.textContent = 'Barang tidak tersedia';
        stokHint.style.color = '#dc3545';
    }
});

document.querySelector('form').addEventListener('submit', function(e) {
    const barangSelect = document.getElementById('barangSelect');
    const jumlahInput = document.getElementById('jumlahInput');
    const selectedOption = barangSelect.options[barangSelect.selectedIndex];
    const stok = parseInt(selectedOption.dataset.stok) || 0;
    const jumlah = parseInt(jumlahInput.value) || 0;
    
    if (jumlah > stok) {
        e.preventDefault();
        alert(`Jumlah melebihi stok yang tersedia! Stok tersedia: ${stok} unit`);
        jumlahInput.focus();
        return false;
    }
    
    if (jumlah < 1) {
        e.preventDefault();
        alert('Jumlah minimal 1 unit');
        jumlahInput.focus();
        return false;
    }
});
</script>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
