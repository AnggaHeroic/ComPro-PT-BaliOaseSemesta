// Atur urutan daftar admin: seret lewat gagang (Pointer Events, jalan di mouse dan sentuhan) atau tombol panah.
// Baris: [data-id] (id data), [data-group] (hanya bisa dipindah dalam grup yang sama), [data-name] (nama input saat dikirim),
// gagang [data-drag-handle], nomor [data-position]. Urutan dikirim sebagai form biasa saat "Simpan urutan" ditekan.
const STYLE_DRAGGING = ['opacity-60', 'shadow-lg', 'relative', 'z-10'];
const EDGE = 100; // px dari tepi layar tempat gulir otomatis aktif

export function reorderList() {
    return {
        dirty: false,
        saving: false,
        dragging: null,
        snapshot: '',
        pointerY: 0,
        scroller: null,

        init() {
            // Peringatan bawaan browser bila tab ditutup/dimuat ulang dengan urutan yang belum disimpan.
            window.addEventListener('beforeunload', (e) => {
                if (this.dirty && !this.saving) e.preventDefault();
            });
        },

        rows() {
            return [...this.$root.querySelectorAll('[data-id]')];
        },

        signature() {
            return this.rows().map((row) => row.dataset.id).join(',');
        },

        // Panah naik (-1) / turun (1): tukar dengan baris tetangga dalam grup yang sama.
        move(event, step) {
            const row = event.target.closest('[data-id]');
            if (!row) return;

            const group = this.rows().filter((item) => item.dataset.group === row.dataset.group);
            const target = group[group.indexOf(row) + step];
            if (!target) return;

            step < 0 ? target.before(row) : target.after(row);
            row.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            this.stage();
        },

        down(event) {
            const handle = event.target.closest('[data-drag-handle]');
            const row = handle?.closest('[data-id]');
            if (!row || (event.pointerType === 'mouse' && event.button !== 0)) return;

            event.preventDefault();
            handle.setPointerCapture(event.pointerId);
            this.dragging = row;
            this.snapshot = this.signature();
            this.pointerY = event.clientY;
            row.classList.add(...STYLE_DRAGGING);
            this.scroller = setInterval(() => this.autoScroll(), 16);
        },

        drag(event) {
            if (!this.dragging) return;
            this.pointerY = event.clientY;

            const under = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-id]');
            if (!under || under === this.dragging || under.dataset.group !== this.dragging.dataset.group) return;

            const box = under.getBoundingClientRect();
            const dx = event.clientX - (box.left + box.width / 2);
            const dy = event.clientY - (box.top + box.height / 2);
            // Kisi (data-grid): arah dominan menentukan; daftar/tabel: hanya arah vertikal.
            const grid = under.closest('[data-grid]') !== null;
            const after = grid && Math.abs(dx) > Math.abs(dy) * 0.6 ? dx > 0 : dy > 0;

            after ? under.after(this.dragging) : under.before(this.dragging);
        },

        up() {
            if (!this.dragging) return;

            this.dragging.classList.remove(...STYLE_DRAGGING);
            this.dragging = null;
            clearInterval(this.scroller);

            if (this.signature() !== this.snapshot) this.stage();
        },

        autoScroll() {
            if (!this.dragging) return;

            if (this.pointerY < EDGE) window.scrollBy(0, -12);
            else if (window.innerHeight - this.pointerY < EDGE) window.scrollBy(0, 12);
        },

        // Tandai ada perubahan dan hitung ulang nomor urut per grup.
        stage() {
            this.dirty = true;

            const counters = {};
            this.rows().forEach((row) => {
                const group = row.dataset.group;
                counters[group] = (counters[group] ?? 0) + 1;
                const label = row.querySelector('[data-position]');
                if (label) label.textContent = counters[group];
            });
        },

        // Kirim urutan: satu input tersembunyi per baris (sesuai urutan di layar), lalu submit form.
        save() {
            if (!this.dirty) return;

            const form = this.$refs.form;
            this.rows().forEach((row) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = row.dataset.name;
                input.value = row.dataset.id;
                form.append(input);
            });

            this.saving = true;
            form.submit();
        },

        // Keluar dari mode atur urutan; minta konfirmasi bila ada perubahan yang belum disimpan.
        leave(url) {
            if (!this.dirty || window.confirm('Urutan baru belum disimpan. Tinggalkan dan buang perubahan?')) {
                this.saving = true;
                window.location.href = url;
            }
        },
    };
}
