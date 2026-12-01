// Filter kategori halaman Layanan & Jasa tanpa muat ulang.
// Semua kartu dirender server dan hanya disembunyikan (x-show). URL tetap URL kategori yang sebenarnya (pushState),
// sehingga muat ulang, tautan yang dibagikan, tab baru, dan pengguna tanpa JS tetap bekerja.
export function activityFilter(config) {
    return {
        active: config.initial,
        company: config.company,
        // Bagian judul tab setelah judul halaman (mis. nama situs), dipertahankan saat judul diganti.
        titleSuffix: document.title.startsWith(config.title) ? document.title.slice(config.title.length) : '',

        get category() {
            return config.categories.find((item) => item.slug === this.active) ?? null;
        },

        matches(slug) {
            return this.active === null || this.active === slug;
        },

        // Klik biasa: filter tanpa pindah halaman. Klik dengan tombol modifier tetap membuka tautan seperti biasa.
        go(event, slug) {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            this.select(slug);
        },

        select(slug) {
            if (slug === this.active) return;
            this.active = slug;
            window.history.pushState({}, '', this.category ? this.category.url : config.baseUrl);
            this.syncTitle();
        },

        // Tombol back/forward browser.
        restore() {
            const path = window.location.pathname.replace(/\/+$/, '');
            const found = config.categories.find((item) => new URL(item.url).pathname.replace(/\/+$/, '') === path);
            this.active = found ? found.slug : null;
            this.syncTitle();
        },

        syncTitle() {
            document.title = (this.category ? `${this.category.name} — Layanan & Jasa` : 'Layanan & Jasa') + this.titleSuffix;
        },
    };
}
