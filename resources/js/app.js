import './bootstrap';
import Alpine from 'alpinejs';

/* ============================================================
   WMS BELIA — Theme manager (Light / Dark / System) persisten
   ============================================================ */
(function themeManager() {
    const stored = localStorage.getItem('wms_theme') || 'light';
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const useDark = stored === 'dark' || (stored === 'system' && prefersDark);
    document.documentElement.classList.toggle('dark', useDark);

    window.wmsSetTheme = (mode) => {
        localStorage.setItem('wms_theme', mode);
        const d = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', d);
    };
    window.wmsCurrentTheme = () => localStorage.getItem('wms_theme') || 'light';
})();

/* ============================================================
   Alpine stores & components
   ============================================================ */
Alpine.store('ui', {
    sidebarCollapsed: JSON.parse(localStorage.getItem('wms_sidebar_collapsed') || 'false'),
    mobileSidebar: false,
    toggleSidebar() {
        this.sidebarCollapsed = !this.sidebarCollapsed;
        localStorage.setItem('wms_sidebar_collapsed', JSON.stringify(this.sidebarCollapsed));
    },
});

Alpine.data('dropdown', (initial = false) => ({
    open: initial,
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
}));

Alpine.data('toastHost', () => ({
    items: [],
    init() {
        window.wmsToast = (message, type = 'success', title = null) => {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type, title });
            setTimeout(() => this.dismiss(id), 4000);
        };
        if (window.__flash) {
            Object.entries(window.__flash).forEach(([type, message]) => {
                if (message) window.wmsToast(message, type);
            });
        }
    },
    dismiss(id) { this.items = this.items.filter(i => i.id !== id); },
}));

Alpine.start();
