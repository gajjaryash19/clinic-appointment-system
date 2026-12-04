document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const menuToggle = document.getElementById('menuToggle');

    function closeSidebar() {
        sidebar?.classList.remove('open');
        backdrop?.classList.remove('open');
    }

    menuToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('open');
        backdrop?.classList.toggle('open');
    });

    backdrop?.addEventListener('click', closeSidebar);

    // Dismissible & auto-hiding flash alerts
    document.querySelectorAll('.alert').forEach((alert) => {
        const closeBtn = alert.querySelector('.alert-close');
        closeBtn?.addEventListener('click', () => alert.remove());

        const delay = parseInt(alert.getAttribute('data-auto-dismiss') || '0', 10);
        if (delay > 0) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, delay);
        }
    });

    // Modal open / close helpers
    window.openModal = function (id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            const firstControl = modal.querySelector('input:not([type="hidden"]), select, textarea, button');
            setTimeout(() => firstControl?.focus(), 50);
        }
    };

    window.closeModal = function (id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            if (!document.querySelector('.modal-overlay.open')) {
                document.body.style.overflow = '';
            }
        }
    };

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            window.openModal(btn.getAttribute('data-open-modal'));
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            window.closeModal(btn.getAttribute('data-close-modal'));
        });
    });

    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                window.closeModal(overlay.id);
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach((overlay) => {
                window.closeModal(overlay.id);
            });
        }
    });

    // Reusable confirmation modal for delete/cancel actions
    document.querySelectorAll('[data-confirm-action]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-confirm-title') || 'Confirm Action';
            const message = btn.getAttribute('data-confirm-message') || 'Are you sure?';
            const action = btn.getAttribute('data-confirm-action') || '';
            const id = btn.getAttribute('data-confirm-id') || '';
            const submitLabel = btn.getAttribute('data-confirm-label') || 'Confirm';

            document.getElementById('confirmModalTitle').textContent = title;
            document.getElementById('confirmModalMessage').textContent = message;
            document.getElementById('confirmModalAction').value = action;
            document.getElementById('confirmModalId').value = id;
            document.getElementById('confirmModalSubmit').textContent = submitLabel;

            window.openModal('confirmModal');
        });
    });

    // Live table search filter
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const tableId = input.getAttribute('data-table-search');
        const table = document.getElementById(tableId);
        if (!table) return;

        input.addEventListener('input', () => {
            const query = input.value.trim().toLowerCase();
            const rows = table.querySelectorAll('tbody tr[data-search-row]');
            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    });
});
