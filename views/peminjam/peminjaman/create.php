<?php 
include __DIR__ . '/../../layouts/header-mobile.php';
$selectedBarang = $_GET['barang'] ?? '';

// Find selected barang details
$selectedItem = null;
if ($selectedBarang) {
    foreach ($barang as $b) {
        if ($b['kode_barang'] === $selectedBarang) {
            $selectedItem = $b;
            break;
        }
    }
}
?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="<?= $selectedBarang ? '/peminjam/barang' : '/peminjam/dashboard' ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Ajukan Peminjaman</h1>
    </div>

    <?php if ($selectedItem): ?>
    <!-- Selected Item Preview (from URL) -->
    <div class="selected-item-card">
        <div class="selected-item-image">
            <?php if (!empty($selectedItem['gambar'])): ?>
                <img src="/uploads/barang/<?= htmlspecialchars($selectedItem['gambar']) ?>" alt="<?= htmlspecialchars($selectedItem['nama_barang']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <i class="fas fa-box"></i>
            <?php endif; ?>
        </div>
        <div class="selected-item-info">
            <h4><?= htmlspecialchars($selectedItem['nama_barang']) ?></h4>
            <p class="item-code">Kode: <?= htmlspecialchars($selectedItem['kode_barang']) ?></p>
            <p class="item-category" style="font-size: 11px; color: #6c757d; margin: 4px 0;">
                Kategori: <?= htmlspecialchars($selectedItem['nama_kategori'] ?? 'Tanpa Kategori') ?>
            </p>
            <div style="display: flex; gap: 8px; align-items: center; margin-top: 6px;">
                <span class="stock-badge">Stok: <?= (int)$selectedItem['stok'] ?> unit</span>
                <span class="condition-badge" style="display: inline-block; padding: 4px 10px; background: #e8f4ff; color: #0d6efd; border-radius: 20px; font-size: 11px; font-weight: 600;">
                    Kondisi: <?= htmlspecialchars($selectedItem['kondisi'] ?? 'baik') ?>
                </span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hover Preview Card (Fixed position, appears on hover) -->
    <div id="hoverPreview" class="hover-preview-card" style="display: none;">
        <div class="hover-preview-image">
            <img id="hoverPreviewImage" src="" alt="Barang" style="display: none;">
            <i class="fas fa-box" id="hoverPreviewIcon"></i>
        </div>
        <div class="hover-preview-info">
            <h4 id="hoverPreviewNama">-</h4>
            <p class="item-code" id="hoverPreviewKode">-</p>
            <p class="item-category" id="hoverPreviewKategori">-</p>
            <div style="display: flex; gap: 8px; align-items: center; margin-top: 6px; flex-wrap: wrap;">
                <span class="stock-badge" id="hoverPreviewStok">Stok: -</span>
                <span class="condition-badge" id="hoverPreviewKondisi">-</span>
            </div>
        </div>
    </div>

    <!-- Selected Preview Card (Shown after selection) -->
    <div id="barangPreview" class="selected-item-card" style="display: none;">
        <div class="selected-item-image">
            <img id="previewImage" src="" alt="Barang" style="display: none;">
            <i class="fas fa-box" id="previewIcon"></i>
        </div>
        <div class="selected-item-info">
            <h4 id="previewNama">-</h4>
            <p class="item-code" id="previewKode">-</p>
            <p class="item-category" id="previewKategori" style="font-size: 11px; color: #6c757d; margin: 4px 0;">-</p>
            <div style="display: flex; gap: 8px; align-items: center; margin-top: 6px;">
                <span class="stock-badge" id="previewStok">Stok: -</span>
                <span class="condition-badge" id="previewKondisi" style="display: inline-block; padding: 4px 10px; background: #e8f4ff; color: #0d6efd; border-radius: 20px; font-size: 11px; font-weight: 600;">-</span>
            </div>
        </div>
    </div>

    <!-- Form -->
    <form action="/peminjam/peminjaman/store" method="post" class="form-card">
        <?php if ($selectedItem): ?>
            <input type="hidden" name="barang_kode" value="<?= htmlspecialchars($selectedBarang) ?>">
            <div class="form-group">
                <label class="form-label">Barang Dipilih</label>
                <div class="selected-display">
                    <i class="fas fa-check-circle text-success"></i>
                    <?= htmlspecialchars($selectedItem['nama_barang']) ?>
                </div>
            </div>
        <?php else: ?>
            <div class="form-group" id="barangSelectWrapper">
                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                
                <!-- Hidden select untuk form submission -->
                <select name="barang_kode" id="barangSelect" class="form-select" required style="display: none;">
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach ($barang as $b): ?>
                        <?php if ($b['stok'] > 0): ?>
                        <option value="<?= htmlspecialchars($b['kode_barang']) ?>">
                            <?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= (int)$b['stok'] ?>)
                        </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                
                <!-- Custom Dropdown -->
                <div class="custom-dropdown" id="customDropdown">
                    <div class="custom-dropdown-toggle" id="dropdownToggle">
                        <span id="dropdownText">-- Pilih Barang --</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="custom-dropdown-menu" id="dropdownMenu" style="display: none;">
                        <?php foreach ($barang as $b): ?>
                            <?php if ($b['stok'] > 0): ?>
                            <div class="custom-dropdown-item" 
                                 data-value="<?= htmlspecialchars($b['kode_barang']) ?>"
                                 data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                                 data-kode="<?= htmlspecialchars($b['kode_barang']) ?>"
                                 data-stok="<?= (int)$b['stok'] ?>"
                                 data-kategori="<?= htmlspecialchars($b['nama_kategori'] ?? 'Tanpa Kategori') ?>"
                                 data-kondisi="<?= htmlspecialchars($b['kondisi'] ?? 'baik') ?>"
                                 data-gambar="<?= !empty($b['gambar']) ? '/uploads/barang/' . htmlspecialchars($b['gambar']) : '' ?>">
                                <?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= (int)$b['stok'] ?>)
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label">Jumlah yang Dipinjam <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" id="jumlahInput" class="form-control" min="1" 
                   max="<?= $selectedItem ? (int)$selectedItem['stok'] : 100 ?>" 
                   required placeholder="Masukkan jumlah" value="1">
            <small class="form-hint" id="jumlahHint">
                <?php if ($selectedItem): ?>
                    Maksimal: <?= (int)$selectedItem['stok'] ?> unit
                <?php else: ?>
                    Pilih barang terlebih dahulu
                <?php endif; ?>
            </small>
        </div>

        <div class="form-group">
            <label class="form-label">Keperluan (Opsional)</label>
            <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Praktikum, Acara, dll">
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
        </button>
        
        <a href="<?= $selectedBarang ? '/peminjam/barang' : '/peminjam/dashboard' ?>" class="btn-secondary">Batal</a>
    </form>

    <!-- Info Card -->
    <div class="info-card" style="background: #e8f4ff; border-radius: 12px; padding: 16px; margin-top: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #0d6efd; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Informasi</strong>
                Peminjaman akan diproses oleh petugas. Pastikan barang yang dipinjam tersedia dan jumlah tidak melebihi stok.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const customDropdown = document.getElementById('customDropdown');
    const dropdownToggle = document.getElementById('dropdownToggle');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const dropdownText = document.getElementById('dropdownText');
    const dropdownItems = document.querySelectorAll('.custom-dropdown-item');
    const barangSelect = document.getElementById('barangSelect');
    const barangSelectWrapper = document.getElementById('barangSelectWrapper');
    const barangPreview = document.getElementById('barangPreview');
    const hoverPreview = document.getElementById('hoverPreview');
    const jumlahInput = document.getElementById('jumlahInput');
    const jumlahHint = document.getElementById('jumlahHint');
    
    let hoverTimeout;
    
    // Function to update preview
    function updatePreview(item, targetPreview, isHover = false) {
        if (!item) {
            if (isHover && targetPreview) {
                targetPreview.style.display = 'none';
            }
            return;
        }
        
        const nama = item.dataset.nama || '-';
        const kode = item.dataset.kode || '-';
        const stok = parseInt(item.dataset.stok || '0');
        const kategori = item.dataset.kategori || 'Tanpa Kategori';
        const kondisi = item.dataset.kondisi || 'baik';
        const gambar = item.dataset.gambar || '';
        
        if (targetPreview) {
            if (isHover) {
                targetPreview.style.display = 'block';
            } else {
                targetPreview.style.display = 'flex';
            }
            
            const previewNama = targetPreview.querySelector(isHover ? '#hoverPreviewNama' : '#previewNama');
            const previewKode = targetPreview.querySelector(isHover ? '#hoverPreviewKode' : '#previewKode');
            const previewKategori = targetPreview.querySelector(isHover ? '#hoverPreviewKategori' : '#previewKategori');
            const previewStok = targetPreview.querySelector(isHover ? '#hoverPreviewStok' : '#previewStok');
            const previewKondisi = targetPreview.querySelector(isHover ? '#hoverPreviewKondisi' : '#previewKondisi');
            const previewImage = targetPreview.querySelector(isHover ? '#hoverPreviewImage' : '#previewImage');
            const previewIcon = targetPreview.querySelector(isHover ? '#hoverPreviewIcon' : '#previewIcon');
            
            if (previewNama) previewNama.textContent = nama;
            if (previewKode) previewKode.textContent = 'Kode: ' + kode;
            if (previewKategori) previewKategori.textContent = 'Kategori: ' + kategori;
            if (previewStok) previewStok.textContent = 'Stok: ' + stok + ' unit';
            if (previewKondisi) previewKondisi.textContent = 'Kondisi: ' + kondisi;
            
            if (gambar && previewImage && previewIcon) {
                previewImage.src = gambar;
                previewImage.style.display = 'block';
                previewIcon.style.display = 'none';
            } else if (previewImage && previewIcon) {
                previewImage.style.display = 'none';
                previewIcon.style.display = 'block';
            }
        }
    }
    
    // Function untuk posisi hover preview
    function positionHoverPreview(item) {
        if (!item || !hoverPreview) return;
        
        const rect = item.getBoundingClientRect();
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
        
        // Posisi di kanan item
        hoverPreview.style.position = 'fixed';
        hoverPreview.style.top = (rect.top + scrollTop) + 'px';
        hoverPreview.style.left = (rect.right + scrollLeft + 15) + 'px';
        hoverPreview.style.zIndex = '10000';
        
        // Adjust jika keluar layar
        const previewRect = hoverPreview.getBoundingClientRect();
        if (previewRect.right > window.innerWidth) {
            hoverPreview.style.left = (rect.left + scrollLeft - previewRect.width - 15) + 'px';
        }
    }
    
    // Toggle dropdown
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            customDropdown.classList.toggle('active');
            dropdownMenu.style.display = customDropdown.classList.contains('active') ? 'block' : 'none';
        });
        
        // Hide preview saat dropdown tutup
        dropdownMenu.addEventListener('mouseleave', function() {
            hoverTimeout = setTimeout(function() {
                if (hoverPreview && !hoverPreview.matches(':hover')) {
                    hoverPreview.style.display = 'none';
                }
            }, 300);
        });
    }
    
    // Close dropdown saat click outside
    document.addEventListener('click', function(e) {
        if (customDropdown && !customDropdown.contains(e.target)) {
            customDropdown.classList.remove('active');
            if (dropdownMenu) dropdownMenu.style.display = 'none';
            if (hoverPreview) hoverPreview.style.display = 'none';
        }
    });
    
    // Handle item hover dan click
    dropdownItems.forEach(function(item) {
        // Hover untuk show preview
        item.addEventListener('mouseenter', function() {
            clearTimeout(hoverTimeout);
            updatePreview(item, hoverPreview, true);
            positionHoverPreview(item);
        });
        
        // Mouse leave untuk hide preview dengan delay
        item.addEventListener('mouseleave', function(e) {
            // Jangan hide jika mouse pindah ke preview card
            const relatedTarget = e.relatedTarget;
            if (hoverPreview && hoverPreview.contains(relatedTarget)) {
                return;
            }
            hoverTimeout = setTimeout(function() {
                if (hoverPreview && !hoverPreview.matches(':hover')) {
                    hoverPreview.style.display = 'none';
                }
            }, 200);
        });
        
        // Click untuk select
        item.addEventListener('click', function() {
            const value = item.dataset.value;
            const text = item.textContent.trim();
            
            // Update dropdown text
            if (dropdownText) dropdownText.textContent = text;
            
            // Update hidden select
            if (barangSelect) {
                barangSelect.value = value;
                barangSelect.dispatchEvent(new Event('change'));
            }
            
            // Update selected state
            dropdownItems.forEach(function(i) {
                i.classList.remove('selected');
            });
            item.classList.add('selected');
            
            // Close dropdown
            if (customDropdown) customDropdown.classList.remove('active');
            if (dropdownMenu) dropdownMenu.style.display = 'none';
            if (hoverPreview) hoverPreview.style.display = 'none';
            
            // Update selected preview
            updatePreview(item, barangPreview, false);
            
            // Update max jumlah dan hint
            const stok = parseInt(item.dataset.stok || '0');
            if (jumlahInput) {
                jumlahInput.max = stok;
                const currentValue = parseInt(jumlahInput.value) || 1;
                jumlahInput.value = Math.min(currentValue, stok);
                if (currentValue > stok) {
                    jumlahInput.value = stok > 0 ? 1 : 0;
                }
            }
            
            if (jumlahHint) {
                jumlahHint.textContent = 'Maksimal: ' + stok + ' unit';
            }
        });
    });
    
    // Handle change pada hidden select (untuk form validation)
    if (barangSelect) {
        barangSelect.addEventListener('change', function() {
            if (!this.value) {
                if (dropdownText) dropdownText.textContent = '-- Pilih Barang --';
                if (barangPreview) barangPreview.style.display = 'none';
                if (jumlahHint) {
                    jumlahHint.textContent = 'Pilih barang terlebih dahulu';
                }
                if (jumlahInput) {
                    jumlahInput.max = 100;
                }
                dropdownItems.forEach(function(i) {
                    i.classList.remove('selected');
                });
            }
        });
    }
    
    // Keep preview visible saat mouse di preview card
    if (hoverPreview) {
        hoverPreview.addEventListener('mouseenter', function() {
            clearTimeout(hoverTimeout);
        });
        
        hoverPreview.addEventListener('mouseleave', function() {
            hoverTimeout = setTimeout(function() {
                hoverPreview.style.display = 'none';
            }, 200);
        });
    }
});
</script>

<style>
.selected-item-card {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 12px;
    padding: 16px;
    display: flex;
    gap: 14px;
    align-items: center;
    margin-bottom: 20px;
    border: 2px solid #0d6efd;
    animation: slideDown 0.3s ease-out;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.selected-item-image {
    width: 70px;
    height: 70px;
    border-radius: 10px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.selected-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
}

.selected-item-image img[src] {
    display: block;
}
.selected-item-image i {
    font-size: 28px;
    color: #adb5bd;
}
.selected-item-info h4 {
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 4px;
    color: #1a1d21;
}
.selected-item-info .item-code {
    font-size: 11px;
    color: #6c757d;
    margin: 0 0 6px;
}
.stock-badge {
    display: inline-block;
    padding: 4px 10px;
    background: #d1f4e0;
    color: #0f7a3f;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.condition-badge {
    display: inline-block;
    padding: 4px 10px;
    background: #e8f4ff;
    color: #0d6efd;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.item-category {
    font-size: 11px;
    color: #6c757d;
    margin: 4px 0;
}

/* Custom Dropdown */
.custom-dropdown {
    position: relative;
    width: 100%;
}

.custom-dropdown-toggle {
    width: 100%;
    padding: 12px 16px;
    background: #fff;
    border: 1px solid #eef1f6;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: all 0.2s;
}

.custom-dropdown-toggle:hover {
    border-color: #0d6efd;
}

.custom-dropdown-toggle i {
    transition: transform 0.2s;
    color: #6c757d;
}

.custom-dropdown.active .custom-dropdown-toggle i {
    transform: rotate(180deg);
}

.custom-dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #eef1f6;
    border-radius: 8px;
    margin-top: 4px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.custom-dropdown-item {
    padding: 12px 16px;
    cursor: pointer;
    transition: background 0.2s;
    border-bottom: 1px solid #f5f7fb;
}

.custom-dropdown-item:last-child {
    border-bottom: none;
}

.custom-dropdown-item:hover {
    background: #f5f7fb;
}

.custom-dropdown-item.selected {
    background: #e8f4ff;
    color: #0d6efd;
    font-weight: 600;
}

/* Hover Preview Card */
.hover-preview-card {
    position: fixed;
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    z-index: 10000;
    min-width: 280px;
    max-width: 320px;
    border: 2px solid #0d6efd;
    animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hover-preview-image {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    background: #f5f7fb;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin: 0 auto 12px;
}

.hover-preview-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hover-preview-image i {
    font-size: 32px;
    color: #adb5bd;
}

.hover-preview-info {
    text-align: center;
}

.hover-preview-info h4 {
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #1a1d21;
}

.hover-preview-info .item-code {
    font-size: 11px;
    color: #6c757d;
    margin: 0 0 4px;
}

.hover-preview-info .item-category {
    font-size: 11px;
    color: #6c757d;
    margin: 4px 0;
}

/* Responsive untuk mobile */
@media (max-width: 768px) {
    .hover-preview-card {
        position: fixed;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%);
        max-width: 90%;
        z-index: 10001;
    }
    
    .custom-dropdown-menu {
        max-height: 250px;
    }
}
.selected-display {
    background: #d1f4e0;
    color: #0f7a3f;
    padding: 14px 16px;
    border-radius: 8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #6c757d;
}
.text-success {
    color: #198754 !important;
}
</style>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
