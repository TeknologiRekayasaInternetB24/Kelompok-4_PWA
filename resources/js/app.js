import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import galeriJuara from './galeri-juara';
import hero3d from './hero-3d';

window.Alpine = Alpine;

Alpine.data('hero3d', hero3d);
Alpine.data('galeriJuara', galeriJuara);

/**
 * Konfirmasi sebelum submit form berbahaya: <form data-confirm="Yakin?">
 */
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
        return;
    }

    const button = event.submitter;
    if (button && !event.defaultPrevented) {
        button.setAttribute('aria-busy', 'true');
        button.dataset.loading = 'true';
    }
});

/**
 * Tema terang/gelap. Nilai awal dipasang skrip di <head>; di sini hanya mengganti dan menyimpan.
 * Bila pengguna belum pernah memilih, perubahan tema sistem diikuti langsung.
 */
Alpine.data('tema', () => ({
    gelap: document.documentElement.dataset.theme === 'dark',
    init() {
        const sistem = window.matchMedia('(prefers-color-scheme: dark)');
        sistem.addEventListener('change', (event) => {
            let tersimpan = null;
            try {
                tersimpan = localStorage.getItem('aksara-tema');
            } catch (e) {}
            if (!tersimpan) {
                this.pasang(event.matches ? 'dark' : 'light', false);
            }
        });
        window.addEventListener('tema-berganti', (event) => {
            this.gelap = event.detail === 'dark';
        });
    },
    ganti() {
        this.pasang(this.gelap ? 'light' : 'dark', true);
    },
    pasang(tema, simpan) {
        document.documentElement.dataset.theme = tema;
        if (simpan) {
            try {
                localStorage.setItem('aksara-tema', tema);
            } catch (e) {}
        }
        window.dispatchEvent(new CustomEvent('tema-berganti', { detail: tema }));
    },
}));

/**
 * Menu publik: menandai bagian beranda yang sedang terlihat (<section data-spy="kunci">).
 * Di halaman lain, menu aktif ditentukan server lewat `awal`.
 * `melayang` bernilai true setelah halaman digulir, untuk mengubah header menjadi kapsul melayang.
 */
Alpine.data('scrollspy', (awal = null, diBeranda = false) => ({
    open: false,
    aktif: awal,
    melayang: false,
    init() {
        const cekGulir = () => {
            this.melayang = window.scrollY > 24;
        };
        cekGulir();
        window.addEventListener('scroll', cekGulir, { passive: true });

        if (!diBeranda) {
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.aktif = entry.target.dataset.spy;
                    }
                });
            },
            { rootMargin: '-45% 0px -50% 0px' },
        );

        document.querySelectorAll('[data-spy]').forEach((section) => observer.observe(section));
    },
}));

const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Putar ulang animasi kelas CSS pada elemen (hapus, paksa reflow, pasang lagi).
 */
const putarUlang = (element, kelas) => {
    element.classList.remove(kelas);
    void element.getBoundingClientRect();
    element.classList.add(kelas);
};

/**
 * Aksa di hero beranda: pupil mengikuti kursor, disentuh melambai dan berganti sapaan,
 * dan menyapa saat tema berganti. `sapaan` adalah daftar kalimat dari server.
 */
Alpine.data('aksa', (sapaan = [], sapaanTema = {}) => ({
    indeks: 0,
    teks: sapaan[0] ?? '',
    init() {
        const svg = this.$refs.svg;
        window.addEventListener('tema-berganti', (event) => {
            this.teks = sapaanTema[event.detail] ?? this.teks;
            putarUlang(svg, 'aksa-lambai');
        });

        if (kurangiGerak() || !window.matchMedia('(pointer: fine)').matches) {
            return;
        }

        let antre = false;
        window.addEventListener(
            'pointermove',
            (event) => {
                if (antre) {
                    return;
                }
                antre = true;
                requestAnimationFrame(() => {
                    antre = false;
                    const kotak = svg.getBoundingClientRect();
                    const batas = (nilai) => Math.max(-1, Math.min(1, nilai));
                    const x = batas((event.clientX - (kotak.left + kotak.width / 2)) / (window.innerWidth / 2));
                    const y = batas((event.clientY - (kotak.top + kotak.height * 0.55)) / (window.innerHeight / 2));
                    svg.style.setProperty('--mata-x', `${(x * 14).toFixed(1)}px`);
                    svg.style.setProperty('--mata-y', `${(y * 10).toFixed(1)}px`);
                });
            },
            { passive: true },
        );
    },
    sentuh() {
        this.indeks = (this.indeks + 1) % sapaan.length;
        this.teks = sapaan[this.indeks];
        putarUlang(this.$refs.svg, 'aksa-lambai');
    },
}));

/**
 * @fitur Aksa menyapa di beranda mahasiswa: kalimat motivasi bergantian tiap 6 detik, tiap kalimat
 * membawa ekspresi sendiri (kelas aksa-{ekspresi} pada <svg>). Berhenti sementara saat disorot atau
 * difokus, berhenti sendiri setelah satu putaran, dan bisa dilanjutkan dengan menyentuh Aksa.
 * Pengguna "kurangi gerakan" tidak mendapat pergantian otomatis.
 * `kalimat` berbentuk [{ teks, ekspresi }] dari server.
 */
Alpine.data('aksaSapa', (kalimat = []) => ({
    indeks: 0,
    tertahan: false,
    putaran: null,
    get sekarang() {
        return kalimat[this.indeks] ?? { teks: '', ekspresi: '' };
    },
    get kelas() {
        return this.sekarang.ekspresi ? `aksa-${this.sekarang.ekspresi}` : '';
    },
    init() {
        if (kurangiGerak() || kalimat.length < 2) {
            return;
        }
        this.putaran = setInterval(() => {
            if (this.tertahan) {
                return;
            }
            this.lanjut();
            if (this.indeks === 0) {
                clearInterval(this.putaran);
            }
        }, 6000);
    },
    destroy() {
        clearInterval(this.putaran);
    },
    lanjut() {
        this.indeks = (this.indeks + 1) % kalimat.length;
        putarUlang(this.$refs.svg, 'aksa-lambai');
    },
}));

/**
 * @fitur Teks berjalan tenggat terdekat. Gerak sepenuhnya CSS (.teks-berjalan); Alpine hanya menyimpan
 * status jeda dari tombol Jeda/Putar (WCAG 2.2.2). Disorot atau difokus juga menahan gerak.
 */
Alpine.data('teksBerjalan', () => ({
    jeda: kurangiGerak(),
}));

/**
 * Panggung bidang lomba: tab ARIA dengan panah kiri/kanan, Home, dan End.
 * `warna` adalah warna tiap bidang; latar seksi ikut warna tab aktif lewat --lomba.
 */
Alpine.data('panggungBidang', (warna = []) => ({
    aktif: 0,
    get gaya() {
        return `--lomba: ${warna[this.aktif]}`;
    },
    pilih(indeks, fokus = false) {
        this.aktif = (indeks + warna.length) % warna.length;
        this.$nextTick(() => {
            const tab = this.$refs[`tab${this.aktif}`];
            // Di HP deretan tab bisa digeser; tab terpilih digeser masuk layar tanpa menggulir halaman.
            const deret = tab?.parentElement;
            if (deret && deret.scrollWidth > deret.clientWidth) {
                deret.scrollTo({ left: tab.offsetLeft - deret.clientWidth / 2 + tab.offsetWidth / 2, behavior: kurangiGerak() ? 'auto' : 'smooth' });
            }
            if (fokus) {
                tab?.focus({ preventScroll: true });
            }
        });
    },
    tombol(event) {
        const arah = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[event.key];
        if (arah) {
            event.preventDefault();
            this.pilih(this.aktif + arah, true);
        } else if (event.key === 'Home' || event.key === 'End') {
            event.preventDefault();
            this.pilih(event.key === 'Home' ? 0 : warna.length - 1, true);
        }
    },
    miring(event) {
        if (kurangiGerak() || event.pointerType !== 'mouse') {
            return;
        }
        const kotak = event.currentTarget.getBoundingClientRect();
        const x = (event.clientX - kotak.left) / kotak.width - 0.5;
        event.currentTarget.style.setProperty('--miring', `${(x * 12).toFixed(1)}deg`);
    },
}));

/**
 * Elemen [data-muncul] memudar masuk saat digulir ke layar. Tanpa JS atau bila pengguna
 * memilih kurangi gerakan, elemen langsung tampil.
 */
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('muncul');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );

    document.querySelectorAll('[data-muncul]').forEach((element) => {
        element.classList.add('siap-muncul');
        observer.observe(element);
    });
}

Alpine.plugin(focus);
/*
 * Aksa penjaga di halaman akun. Satu pendengar di pembungkus kartu menangkap semua isian (focusin/input
 * menggelembung), jadi form login, daftar, dan reset tidak perlu atribut tambahan.
 * Isian biasa: pupil melirik mengikuti panjang ketikan. data-sandi: sayap menutup mata, atau mengintip
 * kalau password sedang ditampilkan.
 */
Alpine.data('aksaJaga', (adaGalat = false) => ({
    mode: 'diam',
    pesan: '',
    goyang: false,

    init() {
        if (adaGalat) {
            this.pesan = 'Hmm, ada yang belum pas. Coba cek lagi, ya.';
            this.goyang = !kurangiGerak();
            setTimeout(() => (this.goyang = false), 600);
        }
    },

    get kelas() {
        return { 'aksa-tutup': this.mode === 'tutup', 'aksa-intip': this.mode === 'intip', 'aksa-goyang': this.goyang };
    },

    mata(x, y) {
        this.$refs.aksa?.style.setProperty('--mata-x', `${x}px`);
        this.$refs.aksa?.style.setProperty('--mata-y', `${y}px`);
    },

    fokus(event) {
        this.atur(event.target);
    },

    ketik(event) {
        this.atur(event.target);
    },

    atur(isian) {
        if (isian.tagName !== 'INPUT' || ['checkbox', 'hidden', 'submit'].includes(isian.type)) {
            return;
        }

        if ('sandi' in isian.dataset) {
            const terlihat = isian.type !== 'password';
            this.mode = terlihat ? 'intip' : 'tutup';
            this.pesan = terlihat ? 'Eh, aku ngintip sedikit, ya...' : 'Tenang, aku tutup mata kok.';
            this.mata(terlihat ? 6 : 0, terlihat ? -16 : 0);

            return;
        }

        // Pupil bergerak dari kiri ke kanan seiring panjang teks, seolah membaca ketikanmu.
        const sejauh = Math.min(isian.value.length / 28, 1);
        this.mode = 'lirik';
        this.mata(-14 + 28 * sejauh, 12);

        if (isian.type === 'email') {
            this.pesan = /^\S+@\S+\.\S+$/.test(isian.value) ? 'Sip, emailnya kelihatan benar.' : 'Ketik email akunmu, ya.';
        } else {
            this.pesan = '';
        }
    },

    lepas() {
        // Tunggu fokus berpindah. Tombol tampilkan password masih di dalam kartu, jadi Aksa tidak ikut reset.
        setTimeout(() => {
            if (this.$el.contains(document.activeElement)) {
                return;
            }
            this.mode = 'diam';
            this.pesan = '';
            this.mata(0, 0);
        });
    },
}));

/*
 * Pengumuman di beranda: tautan #pengumuman-{id} (dari detail lomba atau tautan lama) membuka butir
 * yang ditunjuk dan menggulirnya ke layar.
 */
Alpine.data('pengumumanTerbuka', () => ({
    init() {
        const buka = () => {
            const butir = location.hash.startsWith('#pengumuman-') ? document.getElementById(location.hash.slice(1)) : null;
            if (butir?.tagName === 'DETAILS') {
                butir.open = true;
                butir.scrollIntoView({ block: 'center', behavior: kurangiGerak() ? 'auto' : 'smooth' });
            }
        };
        buka();
        window.addEventListener('hashchange', buka);
    },
}));

/*
 * @fitur Form lomba admin: bidang terpilih menentukan kategori resmi, dan dua tombol AI (Groq)
 * mengisi deskripsi atau jenjang. Judul untuk AI = kategori terpilih, atau nama lomba bila bidang tanpa kategori.
 */
Alpine.data('formLomba', (bidangAwal, berkategori, url) => ({
    bidang: bidangAwal,
    berkategori,
    memuat: null,
    berhasil: false,
    pesan: '',

    medan(nama) {
        return this.$root.querySelector(`[name="${nama}"]:not(:disabled)`);
    },

    judul() {
        return (this.medan('kategori')?.value || this.medan('nama')?.value || '').trim();
    },

    async mintaAi(jenis) {
        if (this.memuat) {
            return;
        }
        if (!this.judul()) {
            this.berhasil = false;
            this.pesan = 'Pilih kategori atau isi nama lomba dulu.';
            return;
        }
        this.memuat = jenis;
        this.pesan = '';
        try {
            const res = await fetch(url[jenis], {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.medan('_token').value },
                body: JSON.stringify({
                    judul: this.judul(),
                    bidang_id: this.bidang || null,
                    penyelenggara: this.medan('penyelenggara')?.value || null,
                    deskripsi: this.medan('deskripsi')?.value || null,
                }),
            });
            const hasil = res.ok ? await res.json() : { ok: false, pesan: res.status === 429 ? 'Terlalu sering memakai AI. Coba lagi sebentar lagi.' : 'Layanan AI sedang tidak bisa dipakai. Silakan isi manual.' };
            if (hasil.ok) {
                this.medan(jenis).value = hasil[jenis];
            }
            this.berhasil = hasil.ok;
            this.pesan = hasil.pesan;
        } catch {
            this.berhasil = false;
            this.pesan = 'Tidak dapat menghubungi layanan AI. Silakan isi manual.';
        } finally {
            this.memuat = null;
        }
    },
}));

/*
 * Aksa 3D: elemen [data-aksa-3d] (lihat components/aksa.blade.php) dipasang oleh modul terpisah berisi
 * Three.js, dan modul itu baru diunduh bila halaman memang memuat Aksa.
 */
const aksa3d = document.querySelectorAll('[data-aksa-3d]');
if (aksa3d.length > 0) {
    import('./aksa-3d.js')
        .then(({ pasangAksa3D }) => aksa3d.forEach(pasangAksa3D))
        .catch((galat) => console.warn('Aksa 3D gagal dimuat:', galat));
}

const maskot3d = document.querySelectorAll('[data-maskot-3d]');
if (maskot3d.length > 0) {
    import('./maskot-3d.js')
        .then(({ pasangMaskot3D }) => maskot3d.forEach(pasangMaskot3D))
        .catch((galat) => console.warn('Maskot 3D gagal dimuat:', galat));
}

Alpine.start();
