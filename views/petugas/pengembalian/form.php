<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/petugas/pengembalian" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Proses Pengembalian</h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Item Info Card -->
    <div class="info-card" style="background: #f8f9fa; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <div style="display: flex; gap: 12px;">
            <div style="width: 60px; height: 60px; background: #e9ecef; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <?php if (!empty($barang['gambar'])): ?>
                    <img src="/uploads/barang/<?= htmlspecialchars($barang['gambar']) ?>" 
                         alt="<?= htmlspecialchars($barang['nama_barang']) ?>"
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                <?php else: ?>
                    <i class="fas fa-box" style="font-size: 24px; color: #6c757d;"></i>
                <?php endif; ?>
            </div>
            <div style="flex: 1;">
                <h4 style="font-size: 16px; font-weight: 700; margin: 0 0 4px;"><?= htmlspecialchars($barang['nama_barang']) ?></h4>
                <p style="font-size: 12px; color: #6c757d; margin: 0;">
                    <i class="fas fa-layer-group"></i> <?= (int)$peminjaman['jumlah'] ?> unit
                </p>
                <p style="font-size: 12px; color: #6c757d; margin: 4px 0 0;">
                    <i class="fas fa-calendar"></i> Pinjam: <?= date('d M Y', strtotime($peminjaman['tanggal_pinjam'])) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <form action="/petugas/pengembalian/store" method="post" class="form-card">
        <input type="hidden" name="id" value="<?= (int)$peminjaman['id'] ?>">
        
        <div class="form-group">
            <label class="form-label">Kondisi Barang <span class="text-danger">*</span></label>
            <select name="kondisi_kembali" id="kondisi_kembali" class="form-select" required onchange="hitungTotalDenda()">
                <option value="">-- Pilih Kondisi --</option>
                <option value="baik">Baik</option>
                <option value="rusak ringan">Rusak Ringan (Denda Rp 50.000)</option>
                <option value="rusak berat">Rusak Berat (Denda Rp 100.000)</option>
            </select>
            <small class="form-hint">Pilih kondisi barang saat dikembalikan</small>
        </div>

        <?php
        $tanggalPinjam = new DateTime($peminjaman['tanggal_pinjam']);
        $tanggalSekarang = new DateTime();
        $selisihHari = $tanggalSekarang->diff($tanggalPinjam)->days;
        $hariTerlambat = max(0, $selisihHari - 7);
        $dendaTerlambat = $hariTerlambat * 5000;
        ?>

        <!-- Area Informasi Denda -->
        <div id="info-denda-wrapper">
            <?php if ($hariTerlambat > 0): ?>
                <div class="info-card" style="background: #fff3cd; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fas fa-exclamation-triangle" style="color: #b58100; font-size: 20px; margin-top: 2px;"></i>
                        <div style="font-size: 13px; color: #495057;">
                            <strong style="display: block; margin-bottom: 4px;">Keterlambatan</strong>
                            Barang terlambat <?= $hariTerlambat ?> hari.<br>
                            Denda Keterlambatan: <strong>Rp <span id="denda-terlambat-display"><?= number_format($dendaTerlambat, 0, ',', '.') ?></span></strong>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div id="info-tepat-waktu" class="info-card" style="background: #d1f4e0; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <i class="fas fa-check-circle" style="color: #0f7a3f; font-size: 20px; margin-top: 2px;"></i>
                        <div style="font-size: 13px; color: #495057;">
                            <strong style="display: block; margin-bottom: 4px;">Tepat Waktu</strong>
                            Barang dikembalikan tepat waktu.
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Container Denda Kerusakan (Awalnya Hidden) -->
            <div id="info-kerusakan" class="info-card" style="background: #f8d7da; border-radius: 12px; padding: 16px; margin-bottom: 20px; display: none;">
                <div style="display: flex; gap: 12px; align-items: flex-start;">
                    <i class="fas fa-tools" style="color: #842029; font-size: 20px; margin-top: 2px;"></i>
                    <div style="font-size: 13px; color: #842029;">
                        <strong style="display: block; margin-bottom: 4px;">Denda Kerusakan</strong>
                        Jenis: <span id="jenis-kerusakan">-</span><br>
                        Biaya: <strong>Rp <span id="denda-kerusakan-display">0</span></strong>
                    </div>
                </div>
            </div>

            <!-- Total Denda -->
            <div id="info-total-denda" class="info-card" style="background: #e2e3e5; border-radius: 12px; padding: 16px; margin-bottom: 20px; display: <?= ($dendaTerlambat > 0) ? 'block' : 'none' ?>;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong style="font-size: 14px; color: #383d41;">Total Denda yang Harus Dibayar:</strong>
                    <strong style="font-size: 16px; color: #dc3545;">Rp <span id="total-denda-display"><?= number_format($dendaTerlambat, 0, ',', '.') ?></span></strong>
                </div>
            </div>
        </div>

        <script>
            function hitungTotalDenda() {
                const dendaTerlambat = <?= $dendaTerlambat ?>;
                const selectKondisi = document.getElementById('kondisi_kembali');
                const kondisi = selectKondisi.value;
                
                let dendaKerusakan = 0;
                let textKerusakan = '-';
                
                if (kondisi === 'rusak ringan') {
                    dendaKerusakan = 50000;
                    textKerusakan = 'Rusak Ringan';
                } else if (kondisi === 'rusak berat') {
                    dendaKerusakan = 100000;
                    textKerusakan = 'Rusak Berat';
                }
                
                const totalDenda = dendaTerlambat + dendaKerusakan;
                
                // Update UI Kerusakan
                const divKerusakan = document.getElementById('info-kerusakan');
                if (dendaKerusakan > 0) {
                    divKerusakan.style.display = 'block';
                    document.getElementById('jenis-kerusakan').innerText = textKerusakan;
                    document.getElementById('denda-kerusakan-display').innerText = new Intl.NumberFormat('id-ID').format(dendaKerusakan);
                    
                    // Hide "Tepat Waktu" kalau ada kerusakan (karena jadi ada denda)
                    const divTepatWaktu = document.getElementById('info-tepat-waktu');
                    if (divTepatWaktu) divTepatWaktu.style.display = 'none';
                } else {
                    divKerusakan.style.display = 'none';
                    // Show "Tepat Waktu" lagi kalau tidak terlambat
                    const divTepatWaktu = document.getElementById('info-tepat-waktu');
                    if (divTepatWaktu && dendaTerlambat === 0) divTepatWaktu.style.display = 'block';
                }
                
                // Update UI Total
                const divTotal = document.getElementById('info-total-denda');
                if (totalDenda > 0) {
                    divTotal.style.display = 'block';
                    document.getElementById('total-denda-display').innerText = new Intl.NumberFormat('id-ID').format(totalDenda);
                } else {
                    divTotal.style.display = 'none';
                }
            }
        </script>

        <button type="submit" class="btn-submit">
            <i class="fas fa-check"></i> Proses Pengembalian
        </button>
        
        <a href="/petugas/pengembalian" class="btn-secondary">Batal</a>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>

