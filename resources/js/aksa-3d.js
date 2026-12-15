/**
 * Aksa 3D: memasang Aksa_2D.glb (Three.js) pada elemen [data-aksa-3d] dari components/aksa.blade.php.
 *
 * Aksa lama (SVG) dikendalikan lewat nama kelas CSS pada elemen akarnya (aksa-tutup, aksa-senang, ...)
 * oleh Alpine.data('aksa' | 'aksaSapa' | 'aksaJaga') di app.js. Modul ini bertindak sebagai "juru bahasa":
 * ia mengamati kelas itu lalu memutar klip animasi yang sesuai, sehingga kode Alpine tidak perlu diubah.
 *
 * Peta kelas ke klip:
 *   aksa-tutup            -> tutup_mata (ditahan). Saat kelas dicabut: buka_mata lalu kembali ke dasar.
 *   aksa-<nama>           -> klip bernama <nama> bila ada (senang, mikir, semangat, kaget, sedih, ngantuk, ide, pusing),
 *                            diulang selama kelas terpasang. aksa-kedip dipetakan ke netral.
 *   aksa-lambai           -> wave_r sekali, tiap kali kelas dipasang (juga saat dipasang ulang).
 *   aksa-goyang           -> pusing sekali (reaksi galat form).
 *   aksa-menyambut        -> wave_r sekali saat model selesai dimuat.
 *   --mata-x / --mata-y   -> arah pupil saat Aksa netral (nilai px yang diisi Alpine pada elemen akar).
 *
 * Klik pada bagian tubuh (seperti demo): kepala = ekspresi acak, perut/mata = senang, telinga = ear_twitch,
 * sayap kanan/kiri = wave_r/wave_l, kaki = hop, paruh = kaget, lampu ide = nyala/mati. Klik beruntun
 * (8 kali dalam 2,8 detik) membuat Aksa pusing. Klik diabaikan saat mata tertutup (aksa-tutup).
 *
 * Mode statis (data-statis): untuk Aksa hiasan kecil. Satu bingkai netral digambar, diubah menjadi gambar
 * PNG, lalu konteks WebGL dibuang, jadi tidak ada animasi yang berjalan terus-menerus.
 */
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

/* Kelas aksa-* yang bukan "nama ekspresi". */
const BUKAN_EKSPRESI = new Set(['aksa-tutup', 'aksa-intip', 'aksa-lambai', 'aksa-goyang', 'aksa-menyambut']);
/* Nama ekspresi lama yang tidak sama dengan nama klip. */
const ALIAS_KLIP = { 'aksa-kedip': 'netral' };
/* Kelas "sekali jalan": dipicu saat kelas ditambahkan, bukan selama kelas ada. */
const KLIP_SEKALI = { 'aksa-lambai': 'wave_r', 'aksa-goyang': 'pusing' };
/* Klip yang menyalakan lampu ide secara menetap. */
const KLIP_LAMPU_NYALA = ['semangat', 'ide'];

/* Pupil: 14px di Aksa SVG lama setara 0.04 satuan di model (batas yang sama dengan demo). */
const PX_KE_GL = 0.04 / 14;
const BATAS_PUPIL = 0.05;

/* Ekspresi acak saat kepala diklik (sama dengan demo). */
const EKSPRESI_ACAK = ['senang', 'mikir', 'kaget', 'semangat', 'ngantuk', 'sedih', 'ide'];

/* Ruang ekstra di sekeliling Aksa (pecahan dari ukuran elemen) agar sayap melambai, loncat, dan sinar lampu tidak terpotong. */
const MARGIN_X = 0.2;
const MARGIN_Y = 0.1;

const KAMERA_TINGGI = 1.98;
const KAMERA_TENGAH_Y = 0.82;
const WAKTU_CAMPUR = 0.16;

const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const jepit = (nilai, batas) => Math.max(-batas, Math.min(batas, nilai));
const pecah = (teks) => (teks ?? '').split(/\s+/).filter(Boolean);

/**
 * Menentukan klip dasar dari kumpulan kelas pada elemen.
 * `klipAda(nama)` memberi tahu apakah GLB memiliki klip itu.
 */
export function tentukanDasar(kelas, klipAda) {
    if (kelas.has('aksa-tutup')) {
        return { nama: 'tutup_mata', mode: 'tahan' };
    }

    for (const k of kelas) {
        if (!k.startsWith('aksa-') || BUKAN_EKSPRESI.has(k)) {
            continue;
        }
        const nama = ALIAS_KLIP[k] ?? k.slice(5);
        if (klipAda(nama)) {
            return { nama, mode: 'ulang' };
        }
    }

    return { nama: 'netral', mode: 'ulang' };
}

/**
 * Dari catatan MutationObserver (atribut class, dengan oldValue), cari kelas yang DITAMBAHKAN,
 * termasuk kelas yang dicabut lalu dipasang lagi dalam satu giliran (putarUlang() di app.js).
 */
export function kelasDitambah(catatan, kelasSekarang) {
    const ditambah = [];
    catatan.forEach((c, i) => {
        const sebelum = new Set(pecah(c.oldValue));
        const sesudah = i + 1 < catatan.length ? catatan[i + 1].oldValue : kelasSekarang;
        pecah(sesudah).forEach((k) => {
            if (!sebelum.has(k)) {
                ditambah.push(k);
            }
        });
    });

    return ditambah;
}

/** Nama node hasil raycast -> bagian tubuh (sama dengan demo). */
export function bagianTubuh(nama) {
    if (!nama) {
        return 'kepala';
    }
    if (nama.includes('Lamp')) {
        return 'lampu';
    }
    if (nama.includes('Belly')) {
        return 'perut';
    }
    if (nama.includes('Ear')) {
        return 'telinga';
    }
    if (nama.includes('WingR')) {
        return 'sayapKanan';
    }
    if (nama.includes('WingL')) {
        return 'sayapKiri';
    }
    if (nama.includes('Foot')) {
        return 'kaki';
    }
    if (nama.includes('Beak')) {
        return 'paruh';
    }
    if (nama.includes('Eye') || nama.includes('Pupil') || nama.includes('Highlight')) {
        return 'mata';
    }

    return 'kepala';
}

const cacheGlb = new Map();
const muatGlb = (url) => {
    if (!cacheGlb.has(url)) {
        cacheGlb.set(url, new GLTFLoader().loadAsync(url));
    }

    return cacheGlb.get(url);
};

/** Pasang Aksa 3D pada satu elemen. Model baru dimuat saat elemen mendekati layar. */
export function pasangAksa3D(el) {
    if (el.__aksa3d) {
        return;
    }
    el.__aksa3d = true;

    const pengamat = new IntersectionObserver(
        (entri) => {
            if (entri.some((e) => e.isIntersecting)) {
                pengamat.disconnect();
                mulai(el).catch((galat) => console.warn('Aksa 3D gagal dipasang:', galat));
            }
        },
        { rootMargin: '200px' },
    );
    pengamat.observe(el);
}

async function mulai(el) {
    const statis = 'statis' in el.dataset;
    const hemat = kurangiGerak();
    const gltf = await muatGlb(el.dataset.glb);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.NoToneMapping;
    const kanvas = renderer.domElement;
    // Aksa hiasan (statis) tidak bergerak, jadi tidak butuh ruang ekstra.
    const mx = statis ? 0 : MARGIN_X;
    const my = statis ? 0 : MARGIN_Y;
    if (statis) {
        kanvas.style.cssText = 'display:block;width:100%;height:100%';
    } else {
        if (getComputedStyle(el).position === 'static') {
            el.style.position = 'relative';
        }
        // Kanvas lebih besar dari elemen dan tidak menangkap pointer, jadi tidak menutupi tombol di sekitarnya.
        kanvas.style.cssText = `position:absolute;left:${-mx * 100}%;top:${-my * 100}%;width:${(1 + 2 * mx) * 100}%;height:${(1 + 2 * my) * 100}%;display:block;pointer-events:none`;
    }
    el.appendChild(kanvas);

    const scene = new THREE.Scene();
    const akar = gltf.scene.clone(true);
    scene.add(akar);

    const kamera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0.1, 10);
    kamera.position.set(0, KAMERA_TENGAH_Y, 2);
    kamera.lookAt(0, KAMERA_TENGAH_Y, 0);

    function ukur() {
        const w = (el.clientWidth || 400) * (1 + 2 * mx);
        const h = (el.clientHeight || 450) * (1 + 2 * my);
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        // Aksa hiasan kecil tetap digambar minimal 240px agar tajam saat dijadikan gambar.
        renderer.setPixelRatio(statis ? Math.max(dpr, 240 / w) : dpr);
        // Skala model tetap sama dengan tanpa margin: pandangan kamera ikut diperlebar.
        const tinggi = KAMERA_TINGGI * (1 + 2 * my);
        const aspek = w / h;
        kamera.left = (-tinggi * aspek) / 2;
        kamera.right = (tinggi * aspek) / 2;
        kamera.top = tinggi / 2;
        kamera.bottom = -tinggi / 2;
        kamera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }
    ukur();

    /* Bagian tubuh yang dikendalikan lewat kode (sama dengan demo). */
    const pupilL = akar.getObjectByName('PupilL');
    const pupilR = akar.getObjectByName('PupilR');
    const restL = pupilL ? pupilL.position.clone() : null;
    const restR = pupilR ? pupilR.position.clone() : null;
    const lampuMati = akar.getObjectByName('LampBulbOff');
    const lampuHidup = akar.getObjectByName('LampBulbOn');
    const sinarLampu = akar.getObjectByName('LampRays');
    const KECIL = new THREE.Vector3(0.0001, 0.0001, 0.0001);
    const SATU = new THREE.Vector3(1, 1, 1);

    const mixer = new THREE.AnimationMixer(akar);
    const aksi = {};
    gltf.animations.forEach((klip) => {
        aksi[klip.name] = mixer.clipAction(klip);
    });
    const klipAda = (nama) => Boolean(aksi[nama]);

    let aktif = null;
    let manual = null; // dasar yang dipilih lewat klik lampu; hilang bila kelas dari Alpine berganti ekspresi
    let dasarKelas = '';
    let sedangSekali = false;
    let sedangReaksi = false;
    let timerReaksi = null;
    let waktuKlik = 0;

    function hitungDasar(kelas) {
        const dariKelas = tentukanDasar(kelas, klipAda);
        if (dariKelas.nama !== dasarKelas) {
            manual = null;
            dasarKelas = dariKelas.nama;
        }

        return dariKelas.nama === 'tutup_mata' ? dariKelas : (manual ?? dariKelas);
    }

    let dasar = hitungDasar(new Set(el.classList));
    let lampuNyala = KLIP_LAMPU_NYALA.includes(dasar.nama);
    let geserX = 0;
    let geserY = 0;

    function putar(nama, mode) {
        // "Kurangi gerakan": lewati klip sekali jalan, langsung ke keadaan dasar.
        if (hemat && mode === 'sekali') {
            putar(dasar.nama, dasar.mode);

            return;
        }

        const baru = aksi[nama];
        if (!baru) {
            return;
        }

        const lama = aktif;
        baru.reset();
        if (mode === 'ulang') {
            baru.setLoop(THREE.LoopRepeat, Infinity);
        } else {
            baru.setLoop(THREE.LoopOnce, 1);
            baru.clampWhenFinished = true;
        }
        baru.play();

        if (lama && lama !== baru) {
            if (hemat) {
                lama.stop();
            } else {
                baru.crossFadeFrom(lama, WAKTU_CAMPUR, false);
            }
        }

        aktif = baru;
        sedangSekali = mode === 'sekali';

        if (hemat) {
            // Tanpa animasi: loncat ke pose akhir (atau awal untuk klip berulang) lalu gambar sekali.
            baru.time = mode === 'ulang' ? 0 : baru.getClip().duration;
            mixer.update(0);
        }
    }

    mixer.addEventListener('finished', (e) => {
        if (e.action !== aktif) {
            return;
        }
        // tutup_mata ditahan di frame terakhir selama kelas aksa-tutup masih ada.
        if (dasar.mode === 'tahan' && e.action.getClip().name === dasar.nama) {
            return;
        }
        sedangSekali = false;
        putar(dasar.nama, dasar.mode);
    });

    function sinkronLampu() {
        if (!lampuMati || !lampuHidup || !sinarLampu) {
            return;
        }
        if (lampuNyala) {
            lampuMati.scale.copy(KECIL);
            lampuHidup.scale.copy(SATU);
            const nama = aktif ? aktif.getClip().name : '';
            if (!KLIP_LAMPU_NYALA.includes(nama)) {
                sinarLampu.scale.copy(SATU);
            }
        } else {
            lampuMati.scale.copy(SATU);
            lampuHidup.scale.copy(KECIL);
            sinarLampu.scale.copy(KECIL);
        }
    }

    function sinkronPupil() {
        if (!pupilL || !pupilR || !aktif || aktif.getClip().name !== 'netral' || dasar.nama !== 'netral') {
            return;
        }
        const baca = (nama) => parseFloat(el.style.getPropertyValue(nama)) || 0;
        // Sumbu y SVG menghadap ke bawah, sumbu y model menghadap ke atas.
        const tujuanX = jepit(baca('--mata-x') * PX_KE_GL, BATAS_PUPIL);
        const tujuanY = jepit(-baca('--mata-y') * PX_KE_GL, BATAS_PUPIL);
        geserX += (tujuanX - geserX) * 0.2;
        geserY += (tujuanY - geserY) * 0.2;
        pupilL.position.x = restL.x + geserX;
        pupilL.position.y = restL.y + geserY;
        pupilR.position.x = restR.x + geserX;
        pupilR.position.y = restR.y + geserY;
    }

    function lukis(dt) {
        mixer.update(dt);
        sinkronLampu();
        sinkronPupil();
        renderer.render(scene, kamera);
    }

    putar(dasar.nama, dasar.mode);

    /* Aksa hiasan: satu bingkai, jadi gambar, lalu buang konteks WebGL. */
    if (statis) {
        mixer.update(0);
        sinkronLampu();
        renderer.render(scene, kamera);
        const gambar = new Image();
        gambar.alt = '';
        gambar.draggable = false;
        gambar.style.cssText = 'display:block;width:100%;height:100%';
        gambar.src = kanvas.toDataURL('image/png');
        kanvas.replaceWith(gambar);
        renderer.dispose();
        renderer.forceContextLoss();

        return;
    }

    /* Menanggapi perubahan kelas dari Alpine. */
    function sinkron(ditambah = []) {
        const kelas = new Set(el.classList);
        const sebelum = dasar;
        dasar = hitungDasar(kelas);
        lampuNyala = KLIP_LAMPU_NYALA.includes(dasar.nama);

        if (sebelum.nama === 'tutup_mata' && dasar.nama !== 'tutup_mata') {
            putar('buka_mata', 'sekali');
        } else if (dasar.nama !== sebelum.nama && ((!sedangSekali && !sedangReaksi) || dasar.mode === 'tahan')) {
            if (dasar.mode === 'tahan') {
                clearTimeout(timerReaksi);
                sedangReaksi = false;
            }
            putar(dasar.nama, dasar.mode);
        }

        if (!kelas.has('aksa-tutup')) {
            ditambah.forEach((k) => {
                // Alpine memasang aksa-lambai tepat setelah klik; reaksi klik sudah memutar klipnya sendiri.
                if (k === 'aksa-lambai' && performance.now() - waktuKlik < 400) {
                    return;
                }
                if (KLIP_SEKALI[k]) {
                    putar(KLIP_SEKALI[k], 'sekali');
                }
            });
        }

        if (hemat) {
            lukis(0);
        }
    }

    new MutationObserver((catatan) => sinkron(kelasDitambah(catatan, el.getAttribute('class')))).observe(el, {
        attributes: true,
        attributeFilter: ['class'],
        attributeOldValue: true,
    });

    /* Reaksi klik per bagian tubuh. */
    function reaksi(nama, { sekali = false, tahanMs = 0 } = {}) {
        clearTimeout(timerReaksi);
        if (sekali) {
            sedangReaksi = false;
            putar(nama, 'sekali');

            return;
        }
        sedangReaksi = true;
        putar(nama, 'ulang');
        timerReaksi = setTimeout(() => {
            sedangReaksi = false;
            putar(dasar.nama, dasar.mode);
        }, tahanMs);
    }

    function pasangKlik() {
        const penembak = new THREE.Raycaster();
        const titik = new THREE.Vector2();
        let riwayat = [];
        el.style.cursor = 'pointer';

        el.addEventListener('click', (e) => {
            if (dasar.nama === 'tutup_mata') {
                return;
            }
            const kotak = kanvas.getBoundingClientRect();
            titik.set(((e.clientX - kotak.left) / kotak.width) * 2 - 1, -((e.clientY - kotak.top) / kotak.height) * 2 + 1);
            akar.updateWorldMatrix(true, true);
            penembak.setFromCamera(titik, kamera);
            const kena = penembak.intersectObject(akar, true);
            if (!kena.length) {
                return;
            }

            const sekarang = performance.now();
            waktuKlik = sekarang;
            riwayat = riwayat.filter((t) => sekarang - t < 2800);
            riwayat.push(sekarang);
            const bagian = bagianTubuh(kena[0].object.name);

            if (bagian === 'lampu') {
                riwayat = [];
                clearTimeout(timerReaksi);
                sedangReaksi = false;
                manual = KLIP_LAMPU_NYALA.includes(dasar.nama) ? { nama: 'netral', mode: 'ulang' } : { nama: 'semangat', mode: 'ulang' };
                sinkron();

                return;
            }
            if (riwayat.length >= 8) {
                riwayat = [];
                reaksi('pusing', { tahanMs: 2400 });

                return;
            }

            const aktifNama = aktif ? aktif.getClip().name : '';
            if (bagian === 'perut') {
                reaksi('senang', { tahanMs: 1600 });
            } else if (bagian === 'telinga') {
                reaksi('ear_twitch', { sekali: true });
            } else if (bagian === 'sayapKanan') {
                reaksi('wave_r', { sekali: true });
            } else if (bagian === 'sayapKiri') {
                reaksi('wave_l', { sekali: true });
            } else if (bagian === 'kaki') {
                reaksi('hop', { sekali: true });
            } else if (bagian === 'paruh') {
                reaksi('kaget', { tahanMs: 1500 });
            } else if (bagian === 'mata') {
                reaksi('senang', { tahanMs: 1000 });
            } else {
                const pilihan = EKSPRESI_ACAK.filter((n) => aksi[n] && n !== aktifNama);
                reaksi(pilihan[Math.floor(Math.random() * pilihan.length)], { tahanMs: 2500 });
            }
        });
    }

    if (el.classList.contains('aksa-menyambut')) {
        putar('wave_r', 'sekali');
    }

    new ResizeObserver(() => {
        ukur();
        if (hemat) {
            lukis(0);
        }
    }).observe(el);

    if (hemat) {
        lukis(0);

        return;
    }

    pasangKlik();

    /* Putaran gambar: berhenti saat di luar layar atau tab tersembunyi. */
    let terlihat = true;
    let berjalan = false;
    let terakhir = 0;

    function langkah(sekarang) {
        if (!terlihat || document.hidden) {
            berjalan = false;

            return;
        }
        lukis(Math.min((sekarang - terakhir) / 1000, 0.05));
        terakhir = sekarang;
        requestAnimationFrame(langkah);
    }

    function jalankan() {
        if (berjalan) {
            return;
        }
        berjalan = true;
        terakhir = performance.now();
        requestAnimationFrame(langkah);
    }

    new IntersectionObserver((entri) => {
        terlihat = entri[0].isIntersecting;
        if (terlihat) {
            jalankan();
        }
    }).observe(el);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            jalankan();
        }
    });
    jalankan();
}