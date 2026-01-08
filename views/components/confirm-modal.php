<!-- Modern Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-body text-center p-4" style="padding: 32px 24px !important;">
                <div class="mb-3">
                    <div id="confirmIcon" style="width: 80px; height: 80px; margin: 0 auto 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px;">
                        <!-- Icon akan diisi oleh JavaScript -->
                    </div>
                </div>
                <h5 class="modal-title mb-3" id="confirmModalLabel" style="font-weight: 700; font-size: 20px; color: #1a1d21;">
                    <!-- Title akan diisi oleh JavaScript -->
                </h5>
                <p class="mb-4" id="confirmMessage" style="color: #6c757d; font-size: 15px; line-height: 1.6;">
                    <!-- Message akan diisi oleh JavaScript -->
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px; padding: 10px 24px; font-weight: 600; min-width: 100px;">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <form id="confirmForm" method="post" style="display: inline;">
                        <button type="submit" class="btn" id="confirmButton" style="border-radius: 10px; padding: 10px 24px; font-weight: 600; min-width: 100px;">
                            <!-- Button text akan diisi oleh JavaScript -->
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Modern Confirmation Modal Handler
function showConfirmModal(options) {
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const iconDiv = document.getElementById('confirmIcon');
    const titleEl = document.getElementById('confirmModalLabel');
    const messageEl = document.getElementById('confirmMessage');
    const formEl = document.getElementById('confirmForm');
    const buttonEl = document.getElementById('confirmButton');
    
    // Set icon berdasarkan type
    iconDiv.innerHTML = '';
    iconDiv.style.background = options.iconBg || '#fff3cd';
    iconDiv.style.color = options.iconColor || '#b58100';
    
    if (options.type === 'delete') {
        iconDiv.innerHTML = '<i class="fas fa-trash-alt"></i>';
        iconDiv.style.background = '#fee';
        iconDiv.style.color = '#dc3545';
    } else if (options.type === 'reject') {
        iconDiv.innerHTML = '<i class="fas fa-times-circle"></i>';
        iconDiv.style.background = '#fee';
        iconDiv.style.color = '#dc3545';
    } else if (options.type === 'warning') {
        iconDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
        iconDiv.style.background = '#fff3cd';
        iconDiv.style.color = '#b58100';
    } else {
        iconDiv.innerHTML = '<i class="fas fa-question-circle"></i>';
    }
    
    // Set title
    titleEl.textContent = options.title || 'Konfirmasi';
    
    // Set message (support HTML)
    messageEl.innerHTML = options.message || 'Apakah Anda yakin?';
    
    // Set form action dan method
    formEl.action = options.action || '#';
    formEl.method = options.method || 'post';
    
    // Clear existing inputs
    formEl.querySelectorAll('input[type="hidden"]').forEach(input => {
        if (input.name !== '_token') input.remove();
    });
    
    // Add hidden inputs
    if (options.data) {
        Object.keys(options.data).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = options.data[key];
            formEl.appendChild(input);
        });
    }
    
    // Handle form submission untuk show toast setelah submit
    formEl.onsubmit = function(e) {
        // Jika ada callback setelah submit
        if (options.onSubmit) {
            options.onSubmit();
        }
        return true;
    };
    
    // Set button (support HTML)
    buttonEl.innerHTML = options.buttonText || 'Konfirmasi';
    buttonEl.className = 'btn';
    buttonEl.style.borderRadius = '10px';
    buttonEl.style.padding = '10px 24px';
    buttonEl.style.fontWeight = '600';
    buttonEl.style.minWidth = '100px';
    
    if (options.type === 'delete' || options.type === 'reject') {
        buttonEl.className += ' btn-danger';
        buttonEl.style.background = '#dc3545';
        buttonEl.style.border = 'none';
        buttonEl.style.color = '#fff';
    } else {
        buttonEl.className += ' btn-primary';
    }
    
    // Show modal
    modal.show();
}

// Helper function untuk delete
function confirmDelete(action, data, title, message) {
    showConfirmModal({
        type: 'delete',
        title: title || 'Hapus Data',
        message: message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
        action: action,
        method: 'post',
        data: data,
        buttonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus'
    });
}

// Helper function untuk reject
function confirmReject(action, data, title, message) {
    showConfirmModal({
        type: 'reject',
        title: title || 'Tolak Peminjaman',
        message: message || 'Apakah Anda yakin ingin menolak peminjaman ini?',
        action: action,
        method: 'post',
        data: data,
        buttonText: '<i class="fas fa-times me-1"></i> Ya, Tolak',
    });
}
</script>

<style>
#confirmModal .modal-content {
    animation: modalSlideIn 0.3s ease-out;
    border: none !important;
    overflow: hidden;
}

#confirmModal .modal-dialog {
    max-width: 420px;
}

#confirmModal .modal-body {
    padding: 32px 24px !important;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

#confirmIcon {
    animation: iconPulse 0.5s ease-out;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

@keyframes iconPulse {
    from {
        transform: scale(0) rotate(-180deg);
        opacity: 0;
    }
    to {
        transform: scale(1) rotate(0deg);
        opacity: 1;
    }
}

#confirmModal .btn {
    transition: all 0.2s ease;
    border: none;
}

#confirmModal .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

#confirmModal .btn-light:hover {
    background-color: #f8f9fa !important;
    border-color: #dee2e6 !important;
}

#confirmModal .btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: #fff;
}

#confirmModal .btn-danger:hover {
    background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
}

#confirmModal #confirmMessage {
    word-break: break-word;
}

/* Mobile responsive */
@media (max-width: 576px) {
    #confirmModal .modal-dialog {
        margin: 1rem;
        max-width: calc(100% - 2rem);
    }
    
    #confirmModal .modal-body {
        padding: 24px 20px !important;
    }
    
    #confirmIcon {
        width: 70px !important;
        height: 70px !important;
        font-size: 32px !important;
    }
    
    #confirmModalLabel {
        font-size: 18px !important;
    }
    
    #confirmMessage {
        font-size: 14px !important;
    }
    
    #modernToast {
        right: 10px !important;
        left: 10px !important;
        min-width: auto !important;
        max-width: none !important;
    }
}

@keyframes toastSlideIn {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes toastSlideOut {
    from {
        opacity: 1;
        transform: translateX(0);
    }
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}
</style>

