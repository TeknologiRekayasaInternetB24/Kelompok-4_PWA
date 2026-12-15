/**
 * Maskot Bidang 3D: memasang model GLB 2D berlapis (Pika, Pilo, Sata, Oliv, Emi, Gema)
 * pada elemen [data-maskot-3d] dari components/maskot.blade.php.
 *
 * Menggunakan SATU THREE.WebGLRenderer bersama (off-screen) lalu menyalin tiap bingkai ke kanvas 2D
 * masing-masing elemen. Dengan begitu halaman yang memuat puluhan maskot (seperti beranda atau katalog)
 * hanya memakai 1 konteks WebGL dan tidak pernah kehilangan konteks.
 */
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

const KAMERA_TINGGI = 2.06;
const KAMERA_LEBAR_MIN = 1.94;
const KAMERA_TENGAH_Y = 0.89;
const WAKTU_CAMPUR = 0.16;

const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const cacheGlb = new Map();
const muatGlb = (url) => {
    if (!cacheGlb.has(url)) {
        cacheGlb.set(url, new GLTFLoader().loadAsync(url));
    }

    return cacheGlb.get(url);
};

/* Satu WebGLRenderer bersama untuk semua maskot bidang di halaman. */
let rendererBersama = null;
let lebarRenderer = 0;
let tinggiRenderer = 0;

function ambilRenderer(pw, ph) {
    if (!rendererBersama) {
        rendererBersama = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: false });
        rendererBersama.outputColorSpace = THREE.SRGBColorSpace;
        rendererBersama.toneMapping = THREE.NoToneMapping;
    }
    if (pw > lebarRenderer || ph > tinggiRenderer) {
        lebarRenderer = Math.max(lebarRenderer, pw);
        tinggiRenderer = Math.max(tinggiRenderer, ph);
        rendererBersama.setPixelRatio(1);
        rendererBersama.setSize(lebarRenderer, tinggiRenderer, false);
    }

    return rendererBersama;
}

/* Daftar instans aktif & satu loop requestAnimationFrame bersama. */
const daftarInstans = new Set();
let loopBerjalan = false;
let waktuTerakhir = 0;

function jalankanLoop() {
    if (loopBerjalan || document.hidden) {
        return;
    }
    loopBerjalan = true;
    waktuTerakhir = performance.now();
    requestAnimationFrame(langkahLoop);
}

function langkahLoop(sekarang) {
    if (document.hidden) {
        loopBerjalan = false;

        return;
    }
    const dt = Math.min((sekarang - waktuTerakhir) / 1000, 0.05);
    waktuTerakhir = sekarang;

    let adaAktif = false;
    for (const inst of daftarInstans) {
        if (!inst.terlihat || inst.pw <= 0 || inst.ph <= 0) {
            continue;
        }
        adaAktif = true;
        inst.lukis(dt);
    }

    if (adaAktif) {
        requestAnimationFrame(langkahLoop);
    } else {
        loopBerjalan = false;
    }
}

document.addEventListener('visibilitychange', () => {
    if (!document.hidden && !kurangiGerak()) {
        for (const inst of daftarInstans) {
            if (inst.terlihat && inst.pw > 0) {
                jalankanLoop();
                break;
            }
        }
    }
});

/** Pemetaan hasil raycast nama node ke bagian tubuh untuk reaksi klik. */
function bagianTubuh(nama) {
    if (!nama) {
        return 'badan';
    }
    if (nama.includes('Leaf') || nama.includes('Stem')) {
        return 'daun';
    }
    if (nama.includes('Gill')) {
        return 'insang';
    }
    if (nama.includes('Tail')) {
        return 'ekor';
    }
    if (nama.includes('Antenna') || nama.includes('Signal') || nama.includes('EarPad')) {
        return 'antena';
    }
    if (nama.includes('Toga') || nama.includes('Tassel')) {
        return 'toga';
    }
    if (nama.includes('Ear')) {
        return 'telinga';
    }
    if (
        nama.includes('Medal') ||
        nama.includes('Chart') ||
        nama.includes('Crown') ||
        nama.includes('Code') ||
        nama.includes('Panel') ||
        nama.includes('Led') ||
        nama.includes('Pollen') ||
        nama.includes('Sparkle')
    ) {
        return 'spesial';
    }
    if (nama.includes('Pot') || nama.includes('Belly') || nama.includes('Muzzle') || nama.includes('Foot')) {
        return 'lompat';
    }
    if (nama.includes('Mouth') || nama.includes('Nose') || nama.includes('Whisker')) {
        return 'mulut';
    }
    if (nama.includes('Eye') || nama.includes('Pupil') || nama.includes('Highlight') || nama.includes('Cheek')) {
        return 'mata';
    }

    return 'badan';
}

const EKSPRESI_ACAK = ['senang', 'semangat', 'mikir', 'kaget'];

/** Pasang maskot 3D pada satu elemen. Model baru dimuat saat elemen mendekati layar atau terlihat. */
export function pasangMaskot3D(el) {
    if (el.__maskot3d) {
        return;
    }
    el.__maskot3d = true;

    const pengamat = new IntersectionObserver(
        (entri) => {
            if (entri.some((e) => e.isIntersecting)) {
                pengamat.disconnect();
                mulai(el).catch((galat) => console.warn('Maskot 3D gagal dipasang:', galat));
            }
        },
        { rootMargin: '200px' },
    );
    pengamat.observe(el);
}

async function mulai(el) {
    const hemat = kurangiGerak();
    const gltf = await muatGlb(el.dataset.glb);

    const kanvas = document.createElement('canvas');
    kanvas.style.cssText = 'display:block;width:100%;height:100%';
    el.appendChild(kanvas);
    const ctx = kanvas.getContext('2d');

    const scene = new THREE.Scene();
    const akar = gltf.scene.clone(true);
    scene.add(akar);

    const kamera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0.1, 10);
    kamera.position.set(0, KAMERA_TENGAH_Y, 2);
    kamera.lookAt(0, KAMERA_TENGAH_Y, 0);

    const mixer = new THREE.AnimationMixer(akar);
    const aksi = {};
    gltf.animations.forEach((klip) => {
        aksi[klip.name] = mixer.clipAction(klip);
    });

    let aktif = null;
    let timerReaksi = null;

    function putar(nama, mode = 'ulang') {
        if (hemat && mode === 'sekali') {
            putar('netral', 'ulang');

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
        if (hemat) {
            baru.time = 0;
            mixer.update(0);
        }
    }

    mixer.addEventListener('finished', (e) => {
        if (e.action === aktif) {
            putar('netral', 'ulang');
        }
    });

    function reaksi(nama, { sekali = false, tahanMs = 0 } = {}) {
        if (!aksi[nama]) {
            return;
        }
        clearTimeout(timerReaksi);
        if (sekali) {
            putar(nama, 'sekali');

            return;
        }
        putar(nama, 'ulang');
        timerReaksi = setTimeout(() => putar('netral', 'ulang'), tahanMs);
    }

    const inst = {
        terlihat: true,
        pw: 0,
        ph: 0,
        lukis(dt) {
            if (inst.pw <= 0 || inst.ph <= 0) {
                return;
            }
            mixer.update(dt);
            const r = ambilRenderer(inst.pw, inst.ph);
            r.setScissorTest(true);
            r.setViewport(0, 0, inst.pw, inst.ph);
            r.setScissor(0, 0, inst.pw, inst.ph);
            r.render(scene, kamera);
            r.setScissorTest(false);

            ctx.clearRect(0, 0, inst.pw, inst.ph);
            // WebGL y=0 di bawah, sedangkan koordinat drawImage y=0 di atas.
            const sy = tinggiRenderer - inst.ph;
            ctx.drawImage(r.domElement, 0, sy, inst.pw, inst.ph, 0, 0, inst.pw, inst.ph);
        },
    };

    function ukur() {
        const w = el.clientWidth;
        const h = el.clientHeight;
        if (!w || !h) {
            inst.pw = 0;
            inst.ph = 0;

            return;
        }
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        // Pastikan ikon kecil (mis. size-7 = 28px) tetap tajam.
        const skala = Math.max(dpr, w < 64 ? 96 / w : dpr);
        inst.pw = Math.round(w * skala);
        inst.ph = Math.round(h * skala);
        if (kanvas.width !== inst.pw || kanvas.height !== inst.ph) {
            kanvas.width = inst.pw;
            kanvas.height = inst.ph;
        }
        const aspek = w / h;
        const tinggi = Math.max(KAMERA_TINGGI, KAMERA_LEBAR_MIN / aspek);
        kamera.left = (-tinggi * aspek) / 2;
        kamera.right = (tinggi * aspek) / 2;
        kamera.top = tinggi / 2;
        kamera.bottom = -tinggi / 2;
        kamera.updateProjectionMatrix();
    }

    ukur();
    putar('netral', 'ulang');

    // Sedikit geser fase awal acak agar deretan maskot di satu halaman tidak bergerak seragam kaku.
    if (!hemat && aktif) {
        mixer.update(Math.random() * 1.4);
    }

    if (hemat) {
        inst.lukis(0);
        new ResizeObserver(() => {
            ukur();
            inst.lukis(0);
        }).observe(el);

        return;
    }

    // Reaksi saat disorot pada kartu/tautan, atau reaksi klik penuh bila berdiri sendiri.
    const pembungkusInteraktif = el.closest('a, button');
    const pemicuHover = pembungkusInteraktif ?? el.closest('article.group');
    const klipHover = ['goyang_daun', 'goyang_insang', 'goyang_ekor', 'sinyal', 'telinga', 'angkat_toga'].find((k) => aksi[k]);
    if (pemicuHover && klipHover) {
        pemicuHover.addEventListener('mouseenter', () => {
            if (aktif?.getClip().name === 'netral') {
                reaksi(klipHover, { sekali: true });
            }
        });
    }
    if (!pembungkusInteraktif) {
        const penembak = new THREE.Raycaster();
        const titik = new THREE.Vector2();
        let riwayat = [];
        el.style.cursor = 'pointer';

        el.addEventListener('click', (e) => {
            const kotak = el.getBoundingClientRect();
            if (!kotak.width || !kotak.height) {
                return;
            }
            titik.set(((e.clientX - kotak.left) / kotak.width) * 2 - 1, -((e.clientY - kotak.top) / kotak.height) * 2 + 1);
            akar.updateWorldMatrix(true, true);
            penembak.setFromCamera(titik, kamera);
            const kena = penembak.intersectObject(akar, true);
            if (!kena.length) {
                return;
            }

            const sekarang = performance.now();
            riwayat = riwayat.filter((t) => sekarang - t < 2800);
            riwayat.push(sekarang);
            if (riwayat.length >= 8 && aksi.pusing) {
                riwayat = [];
                reaksi('pusing', { tahanMs: 2200 });

                return;
            }

            const bagian = bagianTubuh(kena[0].object.name);
            const aktifNama = aktif ? aktif.getClip().name : '';
            if (bagian === 'daun' && aksi.goyang_daun) {
                reaksi('goyang_daun', { sekali: true });
            } else if (bagian === 'insang' && aksi.goyang_insang) {
                reaksi('goyang_insang', { sekali: true });
            } else if (bagian === 'ekor' && aksi.goyang_ekor) {
                reaksi('goyang_ekor', { sekali: true });
            } else if (bagian === 'antena' && aksi.sinyal) {
                reaksi('sinyal', { sekali: true });
            } else if (bagian === 'toga' && aksi.angkat_toga) {
                reaksi('angkat_toga', { sekali: true });
            } else if (bagian === 'telinga' && aksi.telinga) {
                reaksi('telinga', { sekali: true });
            } else if (bagian === 'lompat' && aksi.lompat) {
                reaksi('lompat', { sekali: true });
            } else if (bagian === 'spesial' && aksi.semangat) {
                reaksi('semangat', { tahanMs: 2000 });
            } else if (bagian === 'mulut' && aksi.kaget) {
                reaksi('kaget', { tahanMs: 1300 });
            } else if (bagian === 'mata' && aksi.senang) {
                reaksi('senang', { tahanMs: 1600 });
            } else {
                const pilihan = EKSPRESI_ACAK.filter((n) => aksi[n] && n !== aktifNama);
                if (pilihan.length) {
                    reaksi(pilihan[Math.floor(Math.random() * pilihan.length)], { tahanMs: 2200 });
                }
            }
        });
    }

    daftarInstans.add(inst);

    new ResizeObserver(() => {
        const sebelumnyaNol = inst.pw === 0;
        ukur();
        if (inst.pw > 0 && inst.terlihat) {
            if (sebelumnyaNol && el.classList.contains('animate-lompat') && aksi.lompat) {
                reaksi('lompat', { sekali: true });
            }
            jalankanLoop();
        }
    }).observe(el);

    new IntersectionObserver((entri) => {
        inst.terlihat = entri[0].isIntersecting;
        if (inst.terlihat && inst.pw > 0) {
            jalankanLoop();
        }
    }).observe(el);

    if (inst.pw > 0) {
        jalankanLoop();
    }
}
