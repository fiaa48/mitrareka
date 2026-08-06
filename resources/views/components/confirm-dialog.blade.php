<style>
.global-confirm-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
    z-index: 9999; display: flex; align-items: center; justify-content: center;
    opacity: 0; visibility: hidden; transition: 0.2s;
}
.global-confirm-overlay.active {
    opacity: 1; visibility: visible;
}
.global-confirm-box {
    background: var(--card, #fff); border-radius: 12px; width: 100%; max-width: 400px;
    padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transform: scale(0.95) translateY(10px); transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.global-confirm-overlay.active .global-confirm-box {
    transform: scale(1) translateY(0);
}
.global-confirm-title {
    font-size: 1.15rem; font-weight: 800; margin: 0 0 8px; color: var(--text, #111827);
}
.global-confirm-desc {
    font-size: 0.88rem; color: var(--muted, #64748b); margin: 0 0 24px; line-height: 1.5;
}
.global-confirm-actions {
    display: flex; justify-content: flex-end; gap: 10px;
}
.global-confirm-btn {
    padding: 10px 16px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer; border: 0;
}
.btn-confirm-cancel {
    background: transparent; color: var(--secondary, #4b5565); border: 1px solid var(--border, #e2e8f0);
}
.btn-confirm-cancel:hover { background: var(--bg, #f1f5f9); }
.btn-confirm-action {
    background: var(--navy, #07113d); color: #fff;
}
.btn-confirm-action.destructive {
    background: #dc2626; color: #fff;
}
.btn-confirm-action.destructive:hover { background: #b91c1c; }
</style>

<div class="global-confirm-overlay" id="globalConfirmOverlay">
    <div class="global-confirm-box">
        <h3 class="global-confirm-title" id="globalConfirmTitle">Konfirmasi</h3>
        <p class="global-confirm-desc" id="globalConfirmDesc">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        <div class="global-confirm-actions">
            <button class="global-confirm-btn btn-confirm-cancel" id="globalConfirmCancelBtn">Batal</button>
            <button class="global-confirm-btn btn-confirm-action" id="globalConfirmActionBtn">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script>
window.confirmDialog = function({ title, description, confirmText, cancelText, variant, onConfirm }) {
    const overlay = document.getElementById('globalConfirmOverlay');
    const titleEl = document.getElementById('globalConfirmTitle');
    const descEl = document.getElementById('globalConfirmDesc');
    const cancelBtn = document.getElementById('globalConfirmCancelBtn');
    const actionBtn = document.getElementById('globalConfirmActionBtn');

    titleEl.textContent = title || 'Apakah Anda yakin?';
    descEl.textContent = description || 'Tindakan ini tidak dapat dibatalkan.';
    cancelBtn.textContent = cancelText || 'Batal';
    actionBtn.textContent = confirmText || 'Ya, Lanjutkan';

    if (variant === 'destructive') {
        actionBtn.classList.add('destructive');
    } else {
        actionBtn.classList.remove('destructive');
    }

    const closeDialog = () => {
        overlay.classList.remove('active');
    };

    const handleConfirm = () => {
        closeDialog();
        if (typeof onConfirm === 'function') onConfirm();
    };

    // Clean up old event listeners by cloning
    const newCancelBtn = cancelBtn.cloneNode(true);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
    
    const newActionBtn = actionBtn.cloneNode(true);
    actionBtn.parentNode.replaceChild(newActionBtn, actionBtn);

    newCancelBtn.addEventListener('click', closeDialog);
    newActionBtn.addEventListener('click', handleConfirm);
    
    overlay.classList.add('active');
};
</script>
