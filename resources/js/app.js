import './bootstrap';

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

function togglePanel(toggle, panel, name) {
    if (!toggle || !panel) return;
    const open = panel.hasAttribute('hidden');
    if (open) {
        panel.removeAttribute('hidden');
    } else {
        panel.setAttribute('hidden', '');
    }
    toggle.setAttribute('aria-expanded', String(open));
    if (name) toggle.setAttribute('aria-label', (open ? 'Close ' : 'Open ') + name);
}

function closePanel(panel, toggle) {
    if (!panel) return;
    panel.setAttribute('hidden', '');
    toggle?.setAttribute('aria-expanded', 'false');
}

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-sidebar-panel]');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    const openButton = document.querySelector('[data-sidebar-open]');
    const closeButton = document.querySelector('[data-sidebar-close]');

    const setSidebar = (open) => {
        if (!sidebar || !overlay || !openButton) return;
        if (open) {
            sidebar.removeAttribute('hidden');
        } else {
            sidebar.setAttribute('hidden', '');
        }
        overlay.hidden = !open;
        openButton.setAttribute('aria-expanded', String(open));
    };

    openButton?.addEventListener('click', () => setSidebar(true));
    closeButton?.addEventListener('click', () => setSidebar(false));
    overlay?.addEventListener('click', () => setSidebar(false));
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setSidebar(false)));

    document.querySelectorAll('[data-notifications-toggle]').forEach((button) => {
        button.addEventListener('click', () => togglePanel(button, document.getElementById(button.getAttribute('aria-controls') ?? ''), 'notifications'));
    });

    document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
        button.addEventListener('click', () => togglePanel(button, document.getElementById(button.getAttribute('aria-controls') ?? ''), 'navigation menu'));
    });

    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.getAttribute('data-modal-open'));
            if (modal) modal.removeAttribute('hidden');
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = button.closest('[data-modal]');
            if (modal) modal.setAttribute('hidden', '');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        setSidebar(false);
        document.querySelectorAll('[data-menu-panel], [data-notifications-panel], [data-modal]').forEach((panel) => {
            closePanel(panel, document.querySelector(`[aria-controls="${panel.id}"]`));
        });
    });

    const storedTheme = localStorage.getItem('kc-theme');
    if (storedTheme === 'dark') document.documentElement.classList.add('dark');
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('kc-theme', dark ? 'dark' : 'light');
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.getAttribute('data-confirm') || 'Are you sure?')) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-autosubmit]').forEach((element) => {
        element.addEventListener('change', () => element.form?.requestSubmit());
    });

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy') || document.querySelector(button.getAttribute('data-copy-target') ?? '')?.value || '';
            try {
                await navigator.clipboard.writeText(value);
                button.textContent = 'Copied';
            } catch {
                button.textContent = 'Select and copy';
            }
        });
    });

    document.querySelectorAll('[data-reaction]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (button.dataset.busy === '1') return;
            button.dataset.busy = '1';
            try {
                const response = await fetch(button.dataset.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' },
                    body: JSON.stringify({ reaction: button.dataset.reaction }),
                });
                if (!response.ok) throw new Error('Request failed');
                const data = await response.json();
                const count = button.querySelector('[data-reaction-count]');
                if (count) count.textContent = String(data.count ?? 0);
                button.classList.toggle('is-active', Boolean(data.active));
                button.setAttribute('aria-pressed', String(Boolean(data.active)));
            } catch {
                button.textContent = 'Try again';
            } finally {
                button.dataset.busy = '0';
            }
        });
    });

    document.querySelectorAll('[data-toggle-target]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.getAttribute('data-toggle-target') ?? '');
            if (target) target.hidden = !target.hidden;
        });
    });
});
