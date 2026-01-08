<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <!-- Page Header -->
    <div class="page-header">
        <a href="/peminjam/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Daftar Barang</h1>
    </div>

    <!-- Search -->
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari barang..." oninput="filterItems()">
    </div>

    <!-- Category Tabs -->
    <div class="tabs">
        <a href="javascript:void(0)" class="tab-item active" onclick="filterCategory(this, 'all')">Semua</a>
        <?php 
        $categories = [];
        foreach ($barang as $b) {
            if (!empty($b['nama_kategori']) && !in_array($b['nama_kategori'], $categories)) {
                $categories[] = $b['nama_kategori'];
            }
        }
        foreach ($categories as $cat): ?>
            <a href="javascript:void(0)" class="tab-item" onclick="filterCategory(this, '<?= htmlspecialchars($cat) ?>')"><?= htmlspecialchars($cat) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Item Grid -->
    <div class="item-grid" id="itemGrid">
        <?php if (empty($barang)): ?>
            <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-box-open"></i>
                <p>Tidak ada barang tersedia</p>
            </div>
        <?php else: ?>
            <?php foreach ($barang as $b): ?>
                <div class="item-card" 
                     data-name="<?= strtolower(htmlspecialchars($b['nama_barang'])) ?>" 
                     data-category="<?= htmlspecialchars($b['nama_kategori'] ?? 'Lainnya') ?>"
                     onclick="showItemDetail(this)"
                     data-kode="<?= htmlspecialchars($b['kode_barang']) ?>"
                     data-stok="<?= (int)$b['stok'] ?>"
                     data-kondisi="<?= htmlspecialchars($b['kondisi'] ?? 'Baik') ?>"
                     data-gambar="<?= htmlspecialchars($b['gambar'] ?? '') ?>">
                    <div class="item-image">
                        <?php if (!empty($b['gambar'])): ?>
                            <img src="/uploads/barang/<?= htmlspecialchars($b['gambar']) ?>" 
                                 alt="<?= htmlspecialchars($b['nama_barang']) ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-box"></i>
                        <?php endif; ?>
                    </div>
                    <div class="item-details">
                        <div class="item-name"><?= htmlspecialchars($b['nama_barang']) ?></div>
                        <div class="item-stock">
                            Stok: <span class="<?= $b['stok'] > 0 ? '' : 'text-danger' ?>"><?= (int)$b['stok'] ?></span>
                        </div>
                        <?php if ($b['stok'] > 0): ?>
                            <span class="item-badge available">Tersedia</span>
                        <?php else: ?>
                            <span class="item-badge unavailable">Habis</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Floating Action Button -->
    <a href="/peminjam/peminjaman/create" class="fab-button">
        <i class="fas fa-plus"></i>
    </a>
</div>

<!-- Item Detail Modal -->
<div class="item-modal" id="itemModal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-image" id="modalImage">
            <i class="fas fa-box"></i>
        </div>
        <div class="modal-body">
            <h3 id="modalName">Nama Barang</h3>
            <div class="modal-info">
                <div class="info-item">
                    <span class="info-label">Kode</span>
                    <span class="info-value" id="modalKode">-</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Stok</span>
                    <span class="info-value" id="modalStok">-</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kondisi</span>
                    <span class="info-value" id="modalKondisi">-</span>
                </div>
            </div>
            <a href="#" class="btn-pinjam" id="btnPinjam">
                <i class="fas fa-hand-holding"></i> Pinjam Barang Ini
            </a>
            <button class="btn-close-modal" onclick="closeModal()">Tutup</button>
        </div>
    </div>
</div>

<style>
.fab-button {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #198754, #20c997);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 22px;
    text-decoration: none;
    box-shadow: 0 4px 20px rgba(25, 135, 84, 0.4);
    z-index: 100;
}

.item-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 600;
    margin-top: 6px;
}
.item-badge.available {
    background: #d1f4e0;
    color: #0f7a3f;
}
.item-badge.unavailable {
    background: #fde8ea;
    color: #dc3545;
}

/* Item Modal */
.item-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: flex-end;
    justify-content: center;
    z-index: 2000;
}
.item-modal.show {
    display: flex;
}
.item-modal .modal-content {
    background: #fff;
    border-radius: 20px 20px 0 0;
    width: 100%;
    max-width: 480px;
    max-height: 85vh;
    overflow-y: auto;
    animation: slideUp 0.3s ease;
}
@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}
.modal-image {
    height: 200px;
    background: linear-gradient(135deg, #e9ecef, #f8f9fa);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    color: #adb5bd;
}
.modal-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.modal-body {
    padding: 20px;
}
.modal-body h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 16px;
}
.modal-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
.info-item {
    text-align: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 10px;
}
.info-label {
    display: block;
    font-size: 11px;
    color: #6c757d;
    margin-bottom: 4px;
}
.info-value {
    font-size: 14px;
    font-weight: 600;
    color: #1a1d21;
}
.btn-pinjam {
    display: block;
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #0d6efd, #4a90e2);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    margin-bottom: 10px;
}
.btn-pinjam.disabled {
    background: #adb5bd;
    pointer-events: none;
}
.btn-close-modal {
    display: block;
    width: 100%;
    padding: 12px;
    background: #f8f9fa;
    color: #6c757d;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
}

.text-danger {
    color: #dc3545 !important;
}
</style>

<script>
function filterItems() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const items = document.querySelectorAll('.item-card');
    items.forEach(item => {
        const name = item.dataset.name;
        item.style.display = name.includes(search) ? 'block' : 'none';
    });
}

function filterCategory(el, category) {
    document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    
    const items = document.querySelectorAll('.item-card');
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function showItemDetail(card) {
    const modal = document.getElementById('itemModal');
    const name = card.querySelector('.item-name').textContent;
    const kode = card.dataset.kode;
    const stok = card.dataset.stok;
    const kondisi = card.dataset.kondisi;
    const gambar = card.dataset.gambar;
    
    document.getElementById('modalName').textContent = name;
    document.getElementById('modalKode').textContent = kode;
    document.getElementById('modalStok').textContent = stok + ' unit';
    document.getElementById('modalKondisi').textContent = kondisi;
    
    const modalImage = document.getElementById('modalImage');
    if (gambar) {
        modalImage.innerHTML = '<img src="/uploads/barang/' + gambar + '" alt="' + name + '">';
    } else {
        modalImage.innerHTML = '<i class="fas fa-box"></i>';
    }
    
    const btnPinjam = document.getElementById('btnPinjam');
    if (parseInt(stok) > 0) {
        btnPinjam.classList.remove('disabled');
        btnPinjam.href = '/peminjam/peminjaman/create?barang=' + encodeURIComponent(kode);
        btnPinjam.innerHTML = '<i class="fas fa-hand-holding"></i> Pinjam Barang Ini';
    } else {
        btnPinjam.classList.add('disabled');
        btnPinjam.href = '#';
        btnPinjam.innerHTML = '<i class="fas fa-times"></i> Stok Habis';
    }
    
    modal.classList.add('show');
}

function closeModal(e) {
    if (!e || e.target === document.getElementById('itemModal')) {
        document.getElementById('itemModal').classList.remove('show');
    }
}
</script>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
