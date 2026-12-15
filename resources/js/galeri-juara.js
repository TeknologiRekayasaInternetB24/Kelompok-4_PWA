const PEGAS = { type: 'spring', stiffness: 260, damping: 26 };

/**
 * @fitur Galeri Panggung Juara. Paket motion diimpor dinamis saat galeri mendekati layar dan tidak diunduh
 * bila pengguna memilih kurangi gerakan; tanpa motion, galeri tetap berfungsi penuh.
 */
export default (items) => {
    let motion = null;
    let pengamat = null;

    return {
        items,
        filter: 'semua',
        aktif: null,
        dekat: false,
        get terlihat() {
            return items.filter((item) => this.cocok(item.bidang));
        },
        get item() {
            return items.find((item) => item.id === this.aktif) ?? null;
        },
        get posisi() {
            return this.terlihat.findIndex((item) => item.id === this.aktif);
        },
        init() {
            pengamat = new IntersectionObserver(
                (entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        pengamat.disconnect();
                        this.dekat = true;
                        this.siapkanGerak();
                    }
                },
                { rootMargin: '600px 0px' },
            );
            pengamat.observe(this.$root);
        },
        destroy() {
            pengamat?.disconnect();
        },
        async siapkanGerak() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            try {
                motion = await import('./gerak');
            } catch (error) {
                console.error('[galeri-juara] Gerak tidak dimuat', error);
                return;
            }

            // Kartu yang sudah terlihat tidak disembunyikan lagi, supaya tidak berkedip.
            const mozaik = this.$refs.mozaik;
            if (mozaik.getBoundingClientRect().top > window.innerHeight) {
                const kartu = [...mozaik.children];
                kartu.forEach((li) => (li.style.opacity = 0));
                motion.inView(mozaik, () => this.munculkan(), { amount: 0.1 });
            }
        },
        munculkan() {
            const kartu = [...this.$refs.mozaik.children].filter((li) => li.style.display !== 'none');
            [...this.$refs.mozaik.children].forEach((li) => (li.style.opacity = ''));
            motion?.animate(kartu, { opacity: [0, 1], y: [40, 0], scale: [0.94, 1] }, { ...PEGAS, delay: motion.stagger(0.06) });
        },
        cocok(bidang) {
            return this.filter === 'semua' || this.filter === bidang;
        },
        saring(bidang) {
            this.filter = bidang;
            this.$nextTick(() => this.munculkan());
        },
        putar(tombol) {
            if (motion) {
                tombol.querySelector('video').play().catch(() => {});
            }
        },
        jeda(tombol) {
            tombol.querySelector('video').pause();
        },
        buka(id, tombol) {
            const asal = tombol.getBoundingClientRect();
            this.aktif = id;
            this.$nextTick(() => {
                const tujuan = this.$refs.panggung.getBoundingClientRect();
                motion?.animate(
                    this.$refs.panggung,
                    {
                        x: [asal.x + asal.width / 2 - (tujuan.x + tujuan.width / 2), 0],
                        y: [asal.y + asal.height / 2 - (tujuan.y + tujuan.height / 2), 0],
                        scale: [Math.max(asal.width / tujuan.width, 0.2), 1],
                    },
                    PEGAS,
                );
            });
        },
        pindah(id) {
            if (id === this.aktif) {
                return;
            }
            this.aktif = id;
            motion?.animate(this.$refs.panggung, { x: 0, y: [20, 0], scale: [0.97, 1] }, { type: 'spring', stiffness: 500, damping: 30 });
        },
        geser(arah) {
            const daftar = this.terlihat;
            this.pindah(daftar[(this.posisi + arah + daftar.length) % daftar.length].id);
        },
        tutup() {
            this.aktif = null;
        },
    };
};
