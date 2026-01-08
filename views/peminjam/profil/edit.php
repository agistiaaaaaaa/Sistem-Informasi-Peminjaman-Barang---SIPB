<?php include __DIR__ . '/../../layouts/header-mobile.php'; ?>

<div class="mobile-app">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <a href="/peminjam/profil" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Edit Profil</h1>
    </div>

    <!-- Profile Avatar Section -->
    <div class="profile-edit-header">
        <label for="fotoInput" class="profile-avatar-wrapper">
            <div class="profile-avatar-large" id="avatarPreview">
                <?php 
                $fotoProfil = $user['foto_profil'] ?? null;
                if (!empty($fotoProfil)) {
                    // Cek apakah file ada
                    $publicPath = realpath(__DIR__ . '/../../public');
                    $fotoPath = $publicPath ? $publicPath . '/uploads/profil/' . $fotoProfil : null;
                    $fotoExists = $fotoPath && file_exists($fotoPath) && is_readable($fotoPath);
                    $fotoUrl = '/uploads/profil/' . htmlspecialchars($fotoProfil);
                } else {
                    $fotoExists = false;
                    $fotoUrl = '';
                }
                ?>
                <?php if ($fotoExists): ?>
                    <img src="<?= $fotoUrl ?>?v=<?= time() ?>" 
                         alt="Foto Profil" 
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                         id="currentFoto"
                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <i class="fas fa-user" style="display: none;"></i>
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="avatar-edit-overlay">
                <i class="fas fa-camera"></i>
                <span>Ubah Foto</span>
            </div>
        </label>
        <input type="file" id="fotoInput" name="foto_profil" accept="image/*" style="display: none;" onchange="previewFoto(this)" form="profilForm">
        <p class="profile-edit-hint">Klik foto untuk mengubah</p>
    </div>

    <!-- Form -->
    <form id="profilForm" action="/peminjam/profil/update" method="post" enctype="multipart/form-data" class="form-card">
        <div class="form-group">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" 
                   value="<?= htmlspecialchars($user['nama'] ?? '') ?>" 
                   required placeholder="Masukkan nama lengkap">
        </div>

        <div class="form-group">
            <label class="form-label">Username <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control" 
                   value="<?= htmlspecialchars($user['username'] ?? '') ?>" 
                   required placeholder="Masukkan username">
            <small class="form-hint">Username digunakan untuk login</small>
        </div>

        <div class="form-group">
            <label class="form-label">Password Baru <span class="text-muted" style="font-weight: normal;">(Opsional)</span></label>
            <input type="password" name="password" id="passwordField" class="form-control" 
                   placeholder="Kosongkan jika tidak ingin mengubah password" autocomplete="new-password">
            <small class="form-hint">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah password.</small>
        </div>

        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru <span class="text-muted" style="font-weight: normal;">(Opsional)</span></label>
            <input type="password" name="password_confirm" id="passwordConfirmField" class="form-control" 
                   placeholder="Ulangi password baru (jika mengubah password)" autocomplete="new-password">
            <small class="form-hint">Wajib diisi jika mengubah password.</small>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
        
        <a href="/peminjam/profil" class="btn-secondary">Batal</a>
    </form>

    <!-- Info Card -->
    <div class="info-card" style="background: #fff3cd; border-radius: 12px; padding: 16px; margin-top: 20px;">
        <div style="display: flex; gap: 12px; align-items: flex-start;">
            <i class="fas fa-info-circle" style="color: #b58100; font-size: 20px; margin-top: 2px;"></i>
            <div style="font-size: 13px; color: #495057;">
                <strong style="display: block; margin-bottom: 4px;">Perhatian</strong>
                Pastikan data yang diisi sudah benar. Perubahan akan langsung diterapkan setelah disimpan. Format foto: JPG, PNG, GIF, WEBP. Maksimal: 10MB.
            </div>
        </div>
    </div>
</div>

<style>
.profile-edit-header {
    text-align: center;
    padding: 24px 0;
}
.profile-avatar-wrapper {
    position: relative;
    display: inline-block;
    cursor: pointer;
}
.profile-avatar-large {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #0d6efd, #4a90e2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    color: #fff;
    font-size: 40px;
    overflow: hidden;
    transition: transform 0.2s;
}
.profile-avatar-wrapper:hover .profile-avatar-large {
    transform: scale(1.05);
}
.avatar-edit-overlay {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.7);
    color: #fff;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    display: flex;
    align-items: center;
    gap: 6px;
    opacity: 0;
    transition: opacity 0.2s;
}
.profile-avatar-wrapper:hover .avatar-edit-overlay {
    opacity: 1;
}
.profile-edit-hint {
    font-size: 12px;
    color: #adb5bd;
    margin: 0;
}
.text-danger {
    color: #dc3545 !important;
}
</style>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const avatarPreview = document.getElementById('avatarPreview');
            avatarPreview.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.querySelector('form').addEventListener('submit', function(e) {
    const passwordField = document.getElementById('passwordField');
    const passwordConfirmField = document.getElementById('passwordConfirmField');
    const password = passwordField.value.trim();
    const passwordConfirm = passwordConfirmField.value.trim();
    const fotoInput = document.getElementById('fotoInput');
    
    // Jika kedua field password kosong, skip validasi (password tidak diubah)
    if (!password && !passwordConfirm) {
        // Tidak perlu validasi password, lanjutkan ke validasi foto
    } 
    // Jika salah satu diisi tapi yang lain kosong, error
    else if ((password && !passwordConfirm) || (!password && passwordConfirm)) {
        e.preventDefault();
        alert('Jika ingin mengubah password, isi kedua field password!');
        passwordField.focus();
        return false;
    }
    // Jika kedua field diisi, validasi panjang dan kesamaan
    else if (password && passwordConfirm) {
        if (password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            passwordField.focus();
            return false;
        }
        
        if (password !== passwordConfirm) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak sama!');
            passwordConfirmField.focus();
            return false;
        }
    }
    
    // Validasi foto
    if (fotoInput.files && fotoInput.files[0]) {
        const file = fotoInput.files[0];
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!allowedTypes.includes(file.type)) {
            e.preventDefault();
            alert('Format foto tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.');
            return false;
        }
        
        if (file.size > maxSize) {
            e.preventDefault();
            alert('Ukuran foto terlalu besar! Maksimal 10MB.');
            return false;
        }
        
        // Validasi apakah file benar-benar gambar
        if (!file.type.startsWith('image/')) {
            e.preventDefault();
            alert('File yang dipilih bukan gambar yang valid.');
            return false;
        }
    }
});
</script>

<?php include __DIR__ . '/../../layouts/footer-mobile.php'; ?>
