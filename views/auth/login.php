<?php include __DIR__ . '/../layouts/header-login.php'; ?>

<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh; padding: 20px;">
    <div class="card login-card shadow-lg" style="min-width: 360px; max-width: 400px; width: 100%;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <img src="/assets/LOGO%20SIPB.png" alt="Logo SIPB" style="height: 80px; object-fit: contain;">
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <form action="/login" method="post" class="mt-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input name="username" class="form-control" placeholder="username" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                        <input name="password" type="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100 py-2">Masuk</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer-login.php'; ?>
