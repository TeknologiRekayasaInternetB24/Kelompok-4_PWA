# DESIGN.md: Panduan Desain

Dokumen acuan untuk tim UI/UX dan implementasi Blade. Seluruh nilai warna di sini bersumber dari **palet resmi AKSARA**. Bagian bertanda **Usulan** belum disepakati.

## 1. Arah visual

1. **Dark-first.** Palet resmi hanya mendefinisikan background gelap bergradien. Web dirancang untuk tema gelap.
2. Latar utama `#010C2B` dengan efek cahaya biru (`#536DFE` dan `#1709E2`) sebagai ornamen halaman besar (landing, login, hero).
3. Warna per bidang lomba dipakai konsisten di kartu, kalender, dan badge.
4. Mobile-first: dirancang dari layar HP, lalu melebar ke desktop.

## 2. Token warna

### Merek dan latar

| Token | Hex | Pemakaian |
|---|---|---|
| `base` | `#010C2B` | Latar utama |
| `brand` | `#536DFE` | Tombol utama, tautan, fokus, efek cahaya terang |
| `brand-deep` | `#1709E2` | Efek cahaya dalam, hover tombol utama, gradien |
| `aksara` | `#FFFB00` (palet) | Aksen merek. **Menunggu keputusan**: logo memakai kuning sekitar `#F2CB10` |

### Warna bidang lomba

| Token | Hex |
|---|---|
| `lomba-gemastik` | `#2DDBB2` |
| `lomba-kmipn` | `#F2A541` |
| `lomba-olivia` | `#CF7DFF` |
| `lomba-pilmapres` | `#D1495B` |
| `lomba-pkm` | `#6FE152` |
| `lomba-satria-data` | **Belum ada.** Sementara memakai `brand` |

### Token turunan (Usulan)

| Token | Nilai | Pemakaian |
|---|---|---|
| `surface` | `#0A1740` | Kartu dan panel di atas `base` |
| `surface-raised` | `#12224F` | Modal, dropdown |
| `border` | `#24356B` | Garis dan pemisah |
| `text` | `#F3F6FF` | Teks utama |
| `text-muted` | `#A9B4D6` | Teks sekunder |
| `success` | `#6FE152` | Berhasil (sama dengan warna PKM, perhatikan bentrok makna) |
| `warning` | `#F2A541` | Peringatan (sama dengan KMIPN) |
| `danger` | `#D1495B` | Bahaya (sama dengan Pilmapres) |

Perhatian: warna status memakai nilai yang sama dengan warna bidang. Bila membingungkan, tim desain menetapkan nuansa status berbeda dan selalu menyertakan ikon dan teks, bukan hanya warna.

### Implementasi (Tailwind v4: `resources/css/app.css`)

Jika proyek memakai Tailwind v3, nilai yang sama dituliskan di `theme.extend.colors` pada `tailwind.config.js`. Periksa versi saat scaffold.

```css
@theme {
  --color-base: #010C2B;
  --color-brand: #536DFE;
  --color-brand-deep: #1709E2;
  --color-aksara: #FFFB00;
  --color-lomba-gemastik: #2DDBB2;
  --color-lomba-kmipn: #F2A541;
  --color-lomba-olivia: #CF7DFF;
  --color-lomba-pilmapres: #D1495B;
  --color-lomba-pkm: #6FE152;
  --color-surface: #0A1740;
  --color-border: #24356B;
  --color-text: #F3F6FF;
  --color-text-muted: #A9B4D6;
}
```

Warna bidang bersifat dinamis (kolom `bidang_lomba.warna`). Tailwind tidak dapat membuat kelas dari nilai runtime, maka pakai variabel CSS:

```blade
<article style="--lomba: {{ $bidang->warna }}" class="border-t-4 border-[color:var(--lomba)]">
```

## 3. Latar bergradien (contoh)

Referensi: contoh pada palet resmi (cahaya biru lembut di sisi kiri tengah pada latar gelap). Titik awal, disesuaikan oleh desainer:

```css
.bg-glow {
  background:
    radial-gradient(circle at 20% 45%, rgb(83 109 254 / 0.55), transparent 42%),
    radial-gradient(circle at 55% 60%, rgb(23 9 226 / 0.65), transparent 60%),
    #010C2B;
}
```

Dipakai pada halaman besar saja (hero, login). Halaman padat data (tabel, form panjang) memakai `base` polos agar mudah dibaca.

## 4. Logo

Tersedia 4 varian (semua berlatar putih solid dan berwarna biru tua sekitar `#104878` dan kuning sekitar `#F0C810`):

| Varian | Dipakai di |
|---|---|
| Horizontal (ikon + AKSARA + keterangan) | Navbar |
| Ikon saja | Favicon, avatar, tab |
| Vertikal | Hero, halaman login |
| Wordmark | Footer |

**Masalah:** biru tua logo hampir tidak terlihat di atas `base` (`#010C2B`), dan file berlatar putih solid. Sampai AKSARA menyerahkan SVG atau PNG transparan beserta versi putih atau monokrom:

1. Tampilkan logo di dalam kapsul atau kartu putih (navbar dan login).
2. Jangan memberi bayangan atau efek apa pun pada logo, dan jangan mengubah warnanya.
3. Beri ruang bebas di sekeliling logo minimal setinggi huruf "A" pada wordmark.
4. Ukuran minimum logo horizontal: tinggi 32 px.

## 5. Tipografi (Usulan)

| Peran | Pilihan | Catatan |
|---|---|---|
| Font utama | Plus Jakarta Sans | Dipakai pada prototipe PrestasiIn, mudah dibaca di HP. Menunggu persetujuan tim desain |
| Font judul | Bricolage Grotesque 700/800 | Hanya h1 dan h2. Memberi karakter pada kepala halaman tanpa mengorbankan keterbacaan isi |
| Judul | h1 dan h2 memakai font judul bobot 800; h3 ke bawah font utama bobot 700 | Wordmark logo memakai serif, tidak perlu ditiru di web |
| Teks | Bobot 400 dan 500 | |

| Gaya | Ukuran HP | Ukuran desktop |
|---|---|---|
| h1 | 28 px | 40 px |
| h2 | 22 px | 28 px |
| h3 | 18 px | 20 px |
| Teks | 16 px | 16 px |
| Keterangan | 14 px | 14 px |

Teks isi tidak lebih kecil dari 16 px di HP. Keterangan tidak lebih kecil dari 12 px.

## 6. Aturan kontras

1. Teks utama di atas `base` atau `surface` memakai `text`. Rasio kontras minimal 4.5:1 untuk teks biasa dan 3:1 untuk teks besar.
2. **Teks di atas warna bidang lomba memakai `base`**, bukan putih (warna bidang terang, putih tidak terbaca).
3. Warna `aksara` kuning tidak dipakai untuk teks kecil di atas putih.
4. Warna tidak boleh menjadi satu-satunya penanda. Status selalu memiliki teks dan ikon.
5. Periksa kontras akhir dengan alat pengecek sebelum rilis demo.

## 7. Layout dan responsif

| Breakpoint | Aturan |
|---|---|
| HP (< 640 px) | Satu kolom. Navigasi menjadi menu hamburger. Tabel berubah menjadi kartu bertumpuk. Target sentuh minimal 44 px |
| Tablet (640 sampai 1023 px) | Dua kolom untuk kartu |
| Desktop (≥ 1024 px) | Sidebar pada dashboard, tiga sampai empat kolom kartu |

Lebar konten maksimum 1200 px, terpusat. Jarak antar blok memakai kelipatan 4 px (skala spasi Tailwind). Radius sudut kartu 12 px dan tombol 8 px (Usulan).

## 8. Komponen (Blade `x-`)

Dibuat sekali di `resources/views/components` dan dipakai ulang. Setiap komponen mendokumentasikan varian dan statusnya.

| Komponen | Varian atau keadaan |
|---|---|
| `x-button` | primer, sekunder, bahaya, teks. Keadaan: hover, fokus, nonaktif, memuat |
| `x-card` | standar, kartu lomba (garis atas warna bidang) |
| `x-badge` | status pendaftaran, status lomba, bidang (berwarna bidang) |
| `x-input`, `x-select`, `x-textarea`, `x-file` | normal, fokus, galat, nonaktif. Selalu berlabel |
| `x-table` | desktop: tabel. HP: kartu |
| `x-alert` | sukses, info, peringatan, galat |
| `x-modal` | konfirmasi, form |
| `x-tabs` | filter status |
| `x-navbar`, `x-sidebar` | publik, per peran |
| `x-empty-state` | ikon, pesan, tombol aksi |
| `x-pagination` | |
| `x-calendar` | tampilan bulan, bertanda tenggat |
| `x-timeline` | tahapan lomba |

Keadaan wajib untuk setiap halaman data: **memuat**, **kosong**, **galat**, dan **berhasil**.

## 9. Peta halaman ke komponen

| Halaman | Komponen utama |
|---|---|
| Landing | navbar, hero berlatar `bg-glow`, kartu bidang, daftar tenggat, daftar pengumuman, footer |
| Katalog | tabs atau select filter, kartu lomba, pagination, empty-state |
| Detail lomba | timeline, badge, tombol daftar, blok syarat dan panduan |
| Kalender | calendar, legenda warna bidang |
| Login dan permintaan akun | kartu form berlatar `bg-glow`, input, alert |
| Dashboard (semua peran) | sidebar, kartu ringkasan, tabel atau daftar aksi, badge |
| Tim dan pendaftaran | card, form, input file, badge status, timeline status |
| Bimbingan dan draf | tabel versi draf, form umpan balik, badge status review |
| Admin | tabel dengan filter dan aksi, form CRUD, modal konfirmasi |

## 10. Aksesibilitas dasar

1. Semua gambar bermakna memiliki `alt`. Ikon dekoratif bersifat `aria-hidden`.
2. Semua input memiliki `label` terkait.
3. Fokus keyboard terlihat jelas dan urutan tab logis.
4. Modal menjebak fokus dan dapat ditutup dengan Esc.
5. Struktur judul berurutan (satu `h1` per halaman).

## 11. Yang diharapkan dari tim desain

Urutan kerja: (1) wireframe halaman publik, (2) wireframe dashboard per peran, (3) komponen dan gaya, (4) prototipe alur utama. Keluaran berupa berkas desain dengan nama halaman sesuai kolom Route di `PRODUCT.md`.

## 11a. Maskot, logo lomba, dan beranda

Sumber: `asset/Aksa v2 imut@1x.png`, `asset/Keluarga maskot@1x (1).png`, dan logo lomba di `asset/`.

| Berkas | Isi |
|---|---|
| `components/aksa.blade.php` | Aksa versi SVG (digambar ulang), prop `menyambut` untuk animasi melambai |
| `public/images/maskot/*.png` | Maskot bidang, dipotong dan dibuat transparan dari lembar keluarga maskot |
| `public/images/logo-lomba/{slug}.png` | Logo resmi tiap lomba, selalu ditampilkan di atas kotak putih |
| `config/aksara.php` (`maskot`) | Peta slug bidang ke nama maskot, gambar, logo, dan sapaan |

Alur beranda: hero biru panggung (Aksa reaktif), Mengenal AKSARA (dulu vs sekarang), panggung bidang bertab (latar ikut warna bidang aktif), cara ikut, tenggat terdekat, prestasi, dana kompetisi, pengumuman, FAQ, ajakan. Komponen `x-jalur` kini hanya dipakai layout login. Menu publik: Beranda, Tentang Kami, Detail Lomba, Timeline (bagian beranda) dan Pengumuman (halaman).

Bila ada ekspor maskot transparan resmi, timpa berkas di `public/images/maskot/` dengan nama yang sama.

## 12. Keputusan yang masih terbuka

| Hal | Diminta ke |
|---|---|
| Warna bidang Satria Data | AKSARA |
| Kuning AKSARA: `#FFFB00` atau kuning logo | AKSARA dan tim desain |
| Logo transparan (SVG atau PNG) dan versi untuk latar gelap | AKSARA |
| Font final | Tim desain |
| Nuansa warna status berbeda dari warna bidang | Tim desain |

## 13. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | Palet resmi dan logo diterima. Web dark-first |
| 2026-12-07 | Landing page didesain ulang dengan keluarga maskot. Tombol varian `accent` (kuning `aksara`) untuk CTA utama |
| 2026-12-07 | Beranda mengikuti alur referensi: Aksa menyambut, Tentang, jalur lomba berlogo, Timeline. Header kapsul melayang dengan menu per bagian |
| 2026-12-09 | Mode terang dan gelap (tombol tema, awal ikut sistem). Token bertema `--t-*` di `app.css`. Motif identitas: pita jalur, sapuan "stabilo" kuning, penanda bagian "halte". Tombol isi memakai `primary` #3448E6 (putih 6.5:1) karena `brand` #536DFE dengan teks putih hanya 4.2:1 |
| 2026-12-10 | Beranda dirombak: pita jalur dihapus karena merusak komposisi. Warna dominan isi = biru AKSARA sebagai blok penuh layar (`.bg-panggung`: #3448E6 di terang, #1709E2 bercahaya di gelap, teks putih minimal 5:1). Kuning hanya aksen utama. Seksi bidang memakai latar warna bidang aktif (`.bg-tint-lomba`). Kontainer beranda `.container-lebar` 1440 px dengan tepi fluid, tipografi judul `clamp()`. Aksa reaktif: mata ikut kursor, disentuh melambai dan berganti tips, menyapa saat tema berganti. Teks kecil di atas warna bidang memakai campuran 65% warna bidang + putih (Pilmapres pekat hanya 4.4:1) |
| 2026-12-10 | Panggung bidang: logo resmi lomba tampil besar di kartu putih di atas papan warna bidang (menggantikan lingkaran maskot). Maskot berdiri di pojok bawah, kanan dan kiri bergantian per bidang, dengan balon perkenalan "Hai, aku {nama}!" + peran + sapaan. Logo berlatar tidak putih diberi `latar_logo` di `config/aksara.php` (KMIPN, Gemastik) |
| 2026-12-10 | Tema gelap diseimbangkan: blok biru tidak lagi #1709E2 polos (terlalu neon di atas navy) tetapi gradien biru tua #1B2BB0 ke #0C1662 dengan cahaya #536DFE tipis (putih minimal 7:1). Ajakan penutup memakai `.bg-penutup`. Seksi bidang di gelap tetap navy dengan cahaya warna bidang di belakang panggung, tab aktif dan papan logo memakai warna bidang yang diredam |
| 2026-12-10 | Logo resmi dari asset/ (horizontal + ikon favicon) menggantikan logo buatan. Hero tanpa kartu tenggat, diganti deretan wajah maskot yang membuka tab bidang. Tentang: kiri surface, kanan ink (gelap: surface-raised) agar tidak menyatu dengan hero biru. Seksi bidang gelap memakai navy lebih terang bernuansa warna bidang. Footer dipadatkan jadi satu baris identitas + tautan |
| 2026-12-10 | Halaman akun (login, daftar, lupa & reset password) jadi satu kartu di tengah panggung biru. Aksa duduk di atas kartu: melirik mengikuti ketikan email, menutup mata dengan sayap saat password diisi, mengintip saat password ditampilkan, bergoyang saat ada galat. Lupa password memakai broker bawaan Laravel, pesan sama untuk email terdaftar atau tidak |
| 2026-12-10 | Katalog, Detail Lomba, dan Jadwal memakai bahasa beranda: kepala panggung biru, warna bidang 65% untuk pita/kotak tanggal, maskot bidang. Jadwal: agenda terdekat di atas, 12 kalender mini setahun (klik bulan/tanggal membuka agendanya), daftar agenda bulan di latar laut. Demo agenda dikurangi jadi 5 di bulan terdekat. Pengumuman pindah ke beranda (#pengumuman, butir bisa dibuka di tempat); rute lama dialihkan |
| 2026-12-10 | Tipografi dua font: Bricolage Grotesque (700/800) khusus h1 dan h2 untuk karakter, Plus Jakarta Sans (karya Tokotype, Indonesia) tetap untuk isi, formulir, dan dashboard. Pola satu font berkarakter + satu font netral seperti Duolingo/Mailchimp. Dimuat lewat bunny() di vite.config.js, disalin ke server sendiri |
| 2026-12-10 | Pengaturan Sistem (Super Admin) jadi pusat kendali: grup Akun, Keamanan, Privasi, Tim & berkas, masing-masing baris label + penjelasan + saklar/angka; tombol simpan menempel di bawah; Tindakan darurat (keluarkan semua sesi, bersihkan log) dipisah dengan bingkai merah dan modal konfirmasi. Hapus akun ada di halaman ubah pengguna dengan alasan wajib dan ketik ulang email. Foto profil tampil lewat komponen x-avatar (inisial bila kosong) |
| 2026-12-14 | Aksa 3D disiapkan tetapi dimatikan. Model `asset/aksa-3d.glb` mengikuti bentuk dan warna Aksa 2D, sayap kanan terangkat menyapa, diimpor ke Spline lalu URL scene diisi di `AKSARA_HERO_SCENE`. Selama kosong, hero tetap Aksa 2D. Scene hanya dimuat di layar minimal 768 px, tanpa `prefers-reduced-motion` dan tanpa koneksi lambat; bila gagal, Aksa 2D tetap tampil. Paket baru: `@splinetool/runtime`, diimpor dinamis |
| 2026-12-14 | Menu Katalog dan Jadwal di header publik menuju bagian beranda (`#lomba`, `#timeline`); halaman katalog dan kalender lengkap dibuka lewat tombol di bagian itu. Strip jumlah bidang di bawah hero dihapus. Bagian jadwal menjadi timeline setahun: rel 12 bulan menggeser deret kartu bulan yang sama dengan beranda mahasiswa (`x-timeline-bulan`) |
| 2026-12-14 | Panggung Juara menjadi galeri mozaik foto dan video (`x-galeri-juara`), disaring per bidang, dibuka layar penuh dengan deret gambar kecil miring. Gaya gerak mengikuti referensi bento gallery, ditulis ulang di Blade dan Alpine dengan paket `motion` (diimpor dinamis). Geser-susun ulang kartu dari referensi tidak dipakai karena tidak berguna bagi pengunjung. Video di kartu hanya berputar saat disorot |
