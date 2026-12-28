/**
 * Astra CMS Admin — Main Script
 * 2026 Premium UI — Sidebar, Interactions, Utilities
 */

/* ─── Sidebar Toggle ────────────────────────────────────── */
(function() {
    const menuToggle = document.getElementById('menu-toggle');
    const wrapper    = document.getElementById('wrapper');
    const overlay    = document.getElementById('sidebar-overlay');

    if (!menuToggle || !wrapper) return;

    menuToggle.addEventListener('click', () => {
        wrapper.classList.toggle('toggled');
    });

    // Close on overlay click
    if (overlay) {
        overlay.addEventListener('click', () => wrapper.classList.remove('toggled'));
    }

    // Close on ESC
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') wrapper.classList.remove('toggled');
    });
})();

/* ─── Delete Confirmation (SweetAlert2) ─────────────────── */
document.querySelectorAll('a.delete-confirm, button.delete-confirm').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        const href = this.href || this.dataset.href;
        if (typeof Swal === 'undefined') {
            if (confirm('Are you sure you want to delete this record?')) window.location.href = href;
            return;
        }
        Swal.fire({
            title: 'Delete Record?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            background: '#0f1729',
            color: '#f1f5f9',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#374151',
            confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, Delete',
            cancelButtonText: 'Cancel',
        }).then(result => {
            if (result.isConfirmed) window.location.href = href;
        });
    });
});

/* ─── Auto-dismiss alerts ───────────────────────────────── */
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.6s, transform 0.6s';
        el.style.opacity    = '0';
        el.style.transform  = 'translateY(-8px)';
    }, 4500);
    setTimeout(() => el.remove(), 5200);
});

/* ─── Live Table Search ─────────────────────────────────── */
const searchInput = document.getElementById('table-search');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.astra-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}

/* ─── Topbar Dropdown ───────────────────────────────────── */
document.addEventListener('click', e => {
    document.querySelectorAll('.topbar-dropdown.open').forEach(d => {
        if (!d.contains(e.target)) d.classList.remove('open');
    });
});

/* ─── Form submit loading state ─────────────────────────── */
document.querySelectorAll('form').forEach(form => {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    form.addEventListener('submit', function() {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving…';
        btn.disabled  = true;
        // Re-enable after 8s as fallback
        setTimeout(() => { btn.disabled = false; btn.innerHTML = orig; }, 8000);
    });
});

/* ─── Image preview before upload ───────────────────────── */
document.querySelectorAll('input[type="file"][accept="image/*"]').forEach(input => {
    input.addEventListener('change', function() {
        if (!this.files || !this.files[0]) return;
        const file = this.files[0];
        const wrap = this.closest('.col-md-6, .col-12');
        if (!wrap) return;
        let preview = wrap.querySelector('.upload-live-preview');
        if (!preview) {
            preview = document.createElement('div');
            preview.className = 'img-preview-wrap upload-live-preview';
            preview.style.marginTop = '.5rem';
            this.insertAdjacentElement('afterend', preview);
        }
        const reader = new FileReader();
        reader.onload = ev => {
            preview.innerHTML = `
                <img src="${ev.target.result}" class="img-preview" alt="Preview">
                <span class="img-preview-filename">Selected: ${file.name} (${(file.size/1024/1024).toFixed(2)} MB)</span>
            `;
        };
        reader.readAsDataURL(file);
    });
});