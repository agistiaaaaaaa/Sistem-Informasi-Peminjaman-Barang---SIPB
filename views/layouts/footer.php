</div>
<footer class="main-footer text-center">
    <small>SIPB</small>
</footer>
</div>
<?php
$role = $_SESSION['user']['role'] ?? null;
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isActive = fn(string $prefix) => str_starts_with($path, $prefix) ? 'active' : '';
if ($role === 'admin'): ?>
    <nav class="bottom-nav">
        <a href="/admin/dashboard" class="nav-item <?= $isActive('/admin/dashboard') ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="/admin/user" class="nav-item <?= $isActive('/admin/user') ?>">
            <i class="fas fa-users-cog"></i>
            <span>User</span>
        </a>
        <a href="/admin/barang" class="nav-item <?= $isActive('/admin/barang') ?>">
            <i class="fas fa-box"></i>
            <span>Barang</span>
        </a>
        <a href="#" id="nav-laporan" class="nav-item <?= $isActive('/admin/laporan') ?>">
            <i class="fas fa-file-alt"></i>
            <span>Laporan</span>
        </a>
        <a href="/logout" class="nav-item">
            <i class="fas fa-sign-out-alt" style="color:#dc3545;"></i>
            <span>Keluar</span>
        </a>
    </nav>
    <div class="modal fade" id="modalLaporanMobile" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                        <a href="/admin/laporan/peminjaman" class="btn btn-light btn-lg">Peminjaman</a>
                        <a href="/admin/laporan/pengembalian" class="btn btn-light btn-lg">Pengembalian</a>
                        <a href="/admin/laporan/keterlambatan" class="btn btn-light btn-lg">Keterlambatan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
$(function() {
    var $sidebar = $('.main-sidebar');
    var $body = $('body');
    var $brandImage = $('.brand-link .brand-image');
    
    // =========================================
    // 1. RESTORE SIDEBAR STATE FROM LOCALSTORAGE
    // =========================================
    if (localStorage.getItem('sidebar-collapse') === 'true') {
        $body.addClass('sidebar-collapse');
    }
    
    // Save state when toggling
    $(document).on('click', '[data-widget="pushmenu"]', function() {
        setTimeout(function() {
            if ($body.hasClass('sidebar-collapse')) {
                localStorage.setItem('sidebar-collapse', 'true');
            } else {
                localStorage.setItem('sidebar-collapse', 'false');
            }
        }, 50);
    });
    
    // =========================================
    // 2. DISABLE SIDEBAR HOVER EXPAND
    // =========================================
    $sidebar.off('mouseenter mouseleave mouseenter.lte.pushmenu mouseleave.lte.pushmenu');
    $(document).off('mouseenter.lte.pushmenu mouseleave.lte.pushmenu', '.main-sidebar');
    
    // Force width in collapsed mode
    function enforceCollapsedWidth() {
        if ($body.hasClass('sidebar-collapse')) {
            $sidebar.css({
                'width': '4.6rem',
                'min-width': '4.6rem',
                'max-width': '4.6rem'
            });
        } else {
            $sidebar.css({
                'width': '',
                'min-width': '',
                'max-width': ''
            });
        }
    }
    enforceCollapsedWidth();
    
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class') {
                enforceCollapsedWidth();
            }
        });
    });
    observer.observe($body[0], { attributes: true });
    
    // =========================================
    // 3. SHOW/HIDE LOGO ON SIDEBAR HOVER (COLLAPSED MODE ONLY)
    // =========================================
    function updateLogoVisibility() {
        if ($body.hasClass('sidebar-collapse')) {
            // Collapsed: hide logo by default
            $brandImage.css({
                'opacity': '0',
                'visibility': 'hidden',
                'max-height': '0'
            });
        } else {
            // Expanded: always show logo
            $brandImage.css({
                'opacity': '1',
                'visibility': 'visible',
                'max-height': '40px'
            });
        }
    }
    updateLogoVisibility();
    
    // Watch for sidebar toggle
    $(document).on('click', '[data-widget="pushmenu"]', function() {
        setTimeout(updateLogoVisibility, 100);
    });
    
    $sidebar.on('mouseenter', function() {
        if ($body.hasClass('sidebar-collapse')) {
            $body.addClass('sidebar-hovered');
            $brandImage.css({
                'opacity': '1',
                'visibility': 'visible',
                'max-height': '30px'
            });
        }
    }).on('mouseleave', function() {
        $body.removeClass('sidebar-hovered');
        if ($body.hasClass('sidebar-collapse')) {
            $brandImage.css({
                'opacity': '0',
                'visibility': 'hidden',
                'max-height': '0'
            });
        }
    });
    
    var $globalTip = $('<div id="sidebarTooltip"></div>').appendTo('body');
    $('.nav-sidebar .nav-item, .sidebar-logout .nav-item').on('mouseenter', function() {
        if (!$body.hasClass('sidebar-collapse')) return;
        var $icon = $(this).find('.nav-link .nav-icon');
        var rect = ($icon.length ? $icon[0].getBoundingClientRect() : this.getBoundingClientRect());
        var text = $(this).find('.sidebar-tooltip').text().trim();
        if (!text) return;
        $globalTip.text(text);
        var vpH = window.innerHeight || document.documentElement.clientHeight;
        var tipW = $globalTip.outerWidth();
        var tipH = $globalTip.outerHeight();
        var left = rect.right + 8;
        var centerY = rect.top + (rect.height / 2);
        centerY = Math.max(8 + tipH/2, Math.min(centerY, vpH - 8 - tipH/2));
        $globalTip.css({ left: left + 'px', top: centerY + 'px' }).addClass('active');
        function reposition() {
            var r = ($icon.length ? $icon[0].getBoundingClientRect() : rect);
            var h = $globalTip.outerHeight();
            var l = r.right + 8;
            var c = r.top + (r.height / 2);
            c = Math.max(8 + h/2, Math.min(c, vpH - 8 - h/2));
            $globalTip.css({ left: l + 'px', top: c + 'px' });
        }
        $(window).on('resize.sidebarTooltip scroll.sidebarTooltip', reposition);
    }).on('mouseleave', function() {
        $globalTip.removeClass('active');
        $(window).off('resize.sidebarTooltip scroll.sidebarTooltip');
    });
    
    var isMobile = window.matchMedia('(max-width: 991.98px)');
    var laporanBtn = document.getElementById('nav-laporan');
    if (laporanBtn) {
        laporanBtn.addEventListener('click', function(e) {
            if (isMobile.matches) {
                e.preventDefault();
                var modalEl = document.getElementById('modalLaporanMobile');
                if (modalEl) {
                    var modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            }
        });
    }
});
</script>
<?php include __DIR__ . '/../components/confirm-modal.php'; ?>
</body>
</html>
