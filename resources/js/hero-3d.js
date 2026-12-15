const KONEKSI_LAMBAT = ['slow-2g', '2g', '3g'];

const bisaTampil3d = (lebarMinimal) => {
    const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cukupLebar = window.matchMedia(`(min-width: ${lebarMinimal}px)`).matches;
    const koneksi = navigator.connection;
    const lambat = Boolean(koneksi?.saveData) || KONEKSI_LAMBAT.includes(koneksi?.effectiveType);

    return cukupLebar && !kurangiGerak && !lambat;
};

/**
 * @fitur Aksa 3D di hero beranda (scene Spline). Runtime Spline diimpor dinamis, jadi hanya diunduh
 * saat hero terlihat di layar yang memenuhi syarat. Aksa 2D tetap tampil sampai status `siap`,
 * dan seterusnya bila scene gagal dimuat.
 */
export default (scene, lebarMinimal) => {
    let aplikasi = null;
    let pengamat = null;
    let dihancurkan = false;

    return {
        status: 'statis', // statis | memuat | siap | galat
        init() {
            if (!scene || !bisaTampil3d(lebarMinimal)) {
                return;
            }

            pengamat = new IntersectionObserver((entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    pengamat.disconnect();
                    this.muat();
                }
            });
            pengamat.observe(this.$root);
        },
        async muat() {
            this.status = 'memuat';

            try {
                const { Application } = await import('@splinetool/runtime');
                if (dihancurkan) {
                    return;
                }
                aplikasi = new Application(this.$refs.kanvas);
                await aplikasi.load(scene);
                // Kanvas tidak menangkap klik (tombol sapa Aksa di bawahnya), jadi kursor dibaca dari window.
                aplikasi.setGlobalEvents(true);
                this.status = 'siap';
            } catch (error) {
                console.error('[hero-3d] Gagal memuat scene', error);
                this.status = 'galat';
            }
        },
        destroy() {
            dihancurkan = true;
            pengamat?.disconnect();
            aplikasi?.dispose();
        },
    };
};
