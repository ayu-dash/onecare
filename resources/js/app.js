document.addEventListener('DOMContentLoaded', () => {
    // Generic dialog helpers
    const openDialog = (dialog) => { if (dialog?.showModal) dialog.showModal(); };
    const closeDialog = (dialog) => { if (dialog?.close) dialog.close(); };

    // Logout modal
    const logoutModal = document.getElementById('modal-logout');
    document.querySelectorAll('[data-logout-open]').forEach((btn) => {
        btn.addEventListener('click', () => openDialog(logoutModal));
    });

    // Close buttons: data-close-modal, data-logout-close, data-tutup-*
    document.querySelectorAll('[data-close-modal], [data-logout-close], [data-tutup-modal], [data-tutup-unit], [data-tutup-teknisi]').forEach((btn) => {
        btn.addEventListener('click', () => closeDialog(btn.closest('dialog')));
    });

    // Backdrop click closes any dialog
    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) closeDialog(dialog);
        });
    });

    // Mobile nav drawer (admin)
    const drawer = document.getElementById('nav-drawer');
    const drawerToggle = document.querySelector('[data-nav-drawer-toggle]');
    if (drawer && drawerToggle) {
        const setOpen = (open) => {
            drawer.classList.toggle('hidden', !open);
            drawerToggle.setAttribute('aria-expanded', String(open));
        };
        drawerToggle.addEventListener('click', () => setOpen(drawer.classList.contains('hidden')));
        drawer.querySelectorAll('[data-nav-drawer-close]').forEach((btn) => btn.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    }

    // Generic data-modal-open / data-modal-close
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => openDialog(document.getElementById(btn.dataset.modalOpen)));
    });
    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeDialog(document.getElementById(btn.dataset.modalClose) || btn.closest('dialog')));
    });

    // Toasts
    const dismissToast = (toast) => {
        if (!toast || toast.dataset.toastClosing) return;
        toast.dataset.toastClosing = '1';
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
    };

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        toast.classList.add('transition-all', 'duration-300');
        const duration = Number(toast.dataset.toastDuration || 4000);
        if (duration > 0) setTimeout(() => dismissToast(toast), duration);
    });

    document.addEventListener('click', (e) => {
        const closeBtn = e.target.closest('[data-toast-close]');
        if (closeBtn) dismissToast(closeBtn.closest('[data-toast]'));
    });
});
