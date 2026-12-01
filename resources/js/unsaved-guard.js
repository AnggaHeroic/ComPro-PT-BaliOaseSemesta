// Penjaga perubahan belum tersimpan untuk form CMS bertanda [data-unsaved-guard].
// Meninggalkan halaman lewat tautan memunculkan dialog; menutup tab/memuat ulang memunculkan peringatan bawaan browser.
// Tautan [data-unsaved-skip] (mis. "Batal") dan pengiriman form tidak diperingatkan.
// 'bagian' = penanda tab aktif di editor Isi Halaman; berpindah tab bukan perubahan isi.
const IGNORED = ['_token', '_method', 'bagian'];

export function unsavedGuard() {
    return {
        open: false,
        target: null,
        form: null,
        baseline: '',
        allowed: false,

        init() {
            this.form = document.querySelector('[data-unsaved-guard]');
            if (!this.form) return;

            // Isian awal diambil sesaat setelah halaman siap (sempat diisi ulang browser/old input).
            setTimeout(() => (this.baseline = this.snapshot()), 150);

            document.addEventListener('click', (event) => this.onClick(event), true);
            // Pengiriman form apa pun (simpan, keluar) bukan "meninggalkan halaman dengan perubahan hilang".
            document.addEventListener('submit', () => (this.allowed = true), true);
            window.addEventListener('admin:allow-leave', () => (this.allowed = true));
            window.addEventListener('beforeunload', (event) => {
                if (this.dirty()) event.preventDefault();
            });
        },

        // Isian form sebagai teks (berkas dibandingkan lewat nama dan ukuran).
        snapshot() {
            return [...new FormData(this.form).entries()]
                .filter(([key]) => !IGNORED.includes(key))
                .map(([key, value]) => `${key}=${value instanceof File ? `${value.name}:${value.size}` : value}`)
                .join('&');
        },

        dirty() {
            if (!this.form || this.allowed) return false;

            return this.form.hasAttribute('data-unsaved-dirty') || this.snapshot() !== this.baseline;
        },

        onClick(event) {
            const link = event.target.closest('a[href]');
            if (!link || !this.form || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey) return;
            if (link.hasAttribute('data-unsaved-skip') || link.target === '_blank') return;

            const url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin || (url.pathname === window.location.pathname && url.hash)) return;
            if (!this.dirty()) return;

            event.preventDefault();
            this.target = link.href;
            this.open = true;
        },

        leave() {
            this.allowed = true;
            window.location.href = this.target;
        },
    };
}
