<!-- Modern Page Loader -->
<div id="pageLoader" class="page-loader">
    <div class="loader-content">
        <div class="loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
        </div>
        <p class="loader-text">Memuat...</p>
    </div>
</div>

<style>
/* Page Loader Styles */
.page-loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.5s ease, visibility 0.5s ease;
}

.page-loader.active {
    opacity: 1;
    visibility: visible;
}

.page-loader.fade-out {
    opacity: 0;
    visibility: hidden;
}

.loader-content {
    text-align: center;
    transform: translateY(10px);
    transition: transform 0.5s ease;
}

.page-loader.active .loader-content {
    transform: translateY(0);
}

/* Modern Spinner with 3 Rings */
.loader-spinner {
    position: relative;
    width: clamp(44px, 8vw, 60px);
    height: clamp(44px, 8vw, 60px);
    margin: 0 auto 16px;
}

.spinner-ring {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 3px solid transparent;
    animation: spin 2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
}

.spinner-ring:nth-child(1) {
    border-top-color: #2563eb;
    animation-delay: -0.45s;
}

.spinner-ring:nth-child(2) {
    width: 80%;
    height: 80%;
    top: 10%;
    left: 10%;
    border-top-color: #60a5fa;
    animation-delay: -0.3s;
}

.spinner-ring:nth-child(3) {
    width: 60%;
    height: 60%;
    top: 20%;
    left: 20%;
    border-top-color: #93c5fd;
    animation-delay: -0.15s;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.loader-text {
    margin: 0;
    font-size: clamp(12px, 2.8vw, 14px);
    font-weight: 500;
    color: #64748b;
    letter-spacing: 0.5px;
    animation: pulse-text 1.5s ease-in-out infinite;
}

@keyframes pulse-text {
    0%, 100% {
        opacity: 0.5;
    }
    50% {
        opacity: 1;
    }
}

/* Progress Bar at Top (optional alternative) */
.page-loader-bar {
    position: fixed;
    top: 0;
    left: 0;
    width: 0%;
    height: 3px;
    background: linear-gradient(90deg, #2563eb, #60a5fa, #2563eb);
    background-size: 200% 100%;
    z-index: 10000;
    transition: width 0.3s ease;
    animation: shimmer 1.5s ease-in-out infinite;
}

.page-loader-bar.active {
    width: 70%;
}

.page-loader-bar.complete {
    width: 100%;
    transition: width 0.2s ease;
}

.page-loader-bar.fade-out {
    opacity: 0;
    transition: opacity 0.3s ease 0.1s;
}

@keyframes shimmer {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .page-loader {
        background: rgba(17, 24, 39, 0.95);
    }
    
    .loader-text {
        color: #94a3b8;
    }
}
</style>

<script>
(function() {
    const loader = document.getElementById('pageLoader');
    
    // Track navigation state
    let isNavigating = false;
    const MIN_VISIBLE_MS = 2000; // minimal durasi spinner sebelum navigasi
    
    // Show loader on page unload (refresh or address bar navigation)
    window.addEventListener('beforeunload', function() {
        showLoader();
    });
    
    // Show loader when clicking links
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        
        if (link && 
            link.href && 
            !link.href.startsWith('javascript:') && 
            !link.href.startsWith('#') &&
            !link.target &&
            !link.hasAttribute('data-bs-toggle') &&
            !link.hasAttribute('data-widget') &&
            !link.classList.contains('no-loader') &&
            link.hostname === window.location.hostname) {
            
            // Check if it's a same-page navigation
            const url = new URL(link.href);
            if (url.pathname === window.location.pathname && url.search === window.location.search) {
                return; // Same page, don't show loader
            }
            
            // Intercept default navigation to ensure spinner visible
            e.preventDefault();
            isNavigating = true;
            showLoader();
            setTimeout(function() {
                window.location.assign(link.href);
            }, MIN_VISIBLE_MS);
        }
    });
    
    // Show loader on form submit
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form.classList.contains('no-loader') && !form.hasAttribute('data-no-loader')) {
            e.preventDefault();
            isNavigating = true;
            showLoader();
            setTimeout(function() {
                form.submit();
            }, MIN_VISIBLE_MS);
        }
    });
    
    // Show loader on browser back/forward
    window.addEventListener('popstate', function() {
        showLoader();
    });
    
    // Hide loader when page is fully loaded
    window.addEventListener('load', function() {
        hideLoader();
    });
    
    // Hide loader on page show (for bfcache)
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            hideLoader();
        }
    });
    
    // Safety timeout - hide loader after 10 seconds max
    let loaderTimeout;
    
    function showLoader() {
        clearTimeout(loaderTimeout);
        
        loader.classList.add('active');
        loader.classList.remove('fade-out');
        
        // Safety timeout
        loaderTimeout = setTimeout(function() {
            hideLoader();
        }, 10000);
    }
    
    function hideLoader() {
        clearTimeout(loaderTimeout);
        isNavigating = false;
        
        setTimeout(function() {
            loader.classList.add('fade-out');
            loader.classList.remove('active');
        }, 150);
    }
    
    // Expose functions globally
    window.showPageLoader = showLoader;
    window.hidePageLoader = hideLoader;
})();
</script>

