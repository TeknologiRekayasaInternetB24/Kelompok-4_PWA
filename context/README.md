# Portal Lomba Penalaran AKSARA PENS

Dokumen pintu masuk. Baca file ini lebih dulu, lalu baca dokumen di `docs/` yang relevan dengan tugas yang dikerjakan.

## 1. Ringkasan proyek

Portal web untuk Komunitas Penalaran AKSARA PENS (mitra tugas akhir praktikum pengembangan web dan aplikasi).

Masalah mitra: informasi lomba penalaran Kemendiktisaintek tersebar di WhatsApp dan Instagram, pendaftaran dan berkas dikelola manual, pembinaan tidak punya wadah dan riwayat.

Solusi: satu portal berisi informasi lomba (publik), pendaftaran dan tim, pembinaan dosen, dan arsip prestasi.

Enam bidang lomba: PKM, Pilmapres, Satria Data, Olivia, KMIPN, Gemastik.

Bentuk hasil: produk demo dengan data dummy. Target pengerjaan 3 minggu. Aplikasi web responsif mobile-first, bukan aplikasi native.

## 2. Stack

| Lapisan | Pilihan |
|---|---|
| Framework | Laravel (versi stabil terbaru yang didukung, PHP 8.3 atau lebih baru, versi dikunci di `composer.json`) |
| Tampilan | Blade, Tailwind CSS, Alpine.js. Livewire hanya untuk bagian interaktif tertentu |
| Autentikasi | Laravel Breeze (varian Blade) |
| Hak akses | `spatie/laravel-permission` (hanya role) dan Policy |
| Database | PostgreSQL (driver `pgsql`) |
| Lingkungan lokal | Laravel Sail (Docker Compose) |
| Test | Pest |
| Gaya kode | Laravel Pint |
| CI | GitHub Actions |

## 3. Peran pengguna

`super_admin` (tim pengembang), `admin` (pembina dan pengurus AKSARA), `dosen` (pembina lomba dan dosen kampus), `mahasiswa`. Pengunjung tanpa login disebut `guest` dan hanya boleh membaca halaman publik. Detail ada di `docs/RBAC.md`.

## 4. Daftar dokumen

| File | Isi | Baca saat |
|---|---|---|
| `PRODUCT.md` | Epic, user story, kriteria penerimaan, daftar halaman | Memulai fitur baru |
| `RBAC.md` | Matriks akses, aturan kepemilikan data, daftar Policy | Membuat route, Policy, atau test akses |
| `DATABASE.md` | Skema tabel, relasi, constraint, seeder | Membuat migrasi, Model, atau query |
| `ARCHITECTURE.md` | Layer, struktur folder, konvensi kode | Menulis kode apa pun |
| `DESIGN.md` | Token warna, logo, komponen, aturan responsif | Menulis Blade atau CSS |
| `QA_SECURITY.md` | Definisi selesai, checklist uji dan keamanan | Sebelum menyatakan fitur selesai |
| `DEVOPS.md` | Docker, CI, branch, deploy, backup | Setup, deploy, atau CI |

## 5. Aturan kerja

1. **Spec dulu, baru kode.** Jika dokumen belum menjawab suatu hal, tanyakan atau perbarui dokumen. Jangan menebak.
2. **Satu fitur utuh per cabang** (migrasi sampai tampilan), pull request kecil, mudah dibaca penuh oleh pemilik backend.
3. **Jika permintaan ambigu atau membingungkan, bertanya dulu.** Jangan menghasilkan kode berdasarkan asumsi.
4. **Clean code.** Controller tipis, aturan bisnis di Service, validasi di Form Request, otorisasi di Policy, Blade tanpa query dan tanpa aturan bisnis. Detail di `ARCHITECTURE.md`.
5. **Jangan pernah** menyusun query SQL dari string input, mengambil peran dari input form, atau menaruh rahasia di Git.
6. **Setiap fitur wajib** lulus definisi selesai di `QA_SECURITY.md` sebelum di-merge.
7. **Perubahan keputusan dicatat di dokumen terkait**, bukan hanya di chat. Tambahkan baris di bagian "Riwayat keputusan" bila perlu.
8. Bahasa antarmuka, komentar domain, dan nama tabel: Bahasa Indonesia. Nama kelas dan method: Bahasa Inggris mengikuti konvensi Laravel, kecuali istilah domain (`Lomba`, `Tim`, `Pendaftaran`).
9. Jawaban dan diskusi: langsung ke inti. Bila jawaban penolakan, sertakan alasannya.

## 6. Perintah yang sering dipakai

Semua dijalankan lewat Sail. Alias disarankan: `alias sail='./vendor/bin/sail'`.

| Tujuan | Perintah |
|---|---|
| Nyalakan lingkungan | `sail up -d` |
| Reset database dan isi data dummy | `sail artisan migrate:fresh --seed` |
| Jalankan test | `sail artisan test` |
| Cek gaya kode | `sail bin pint --test` |
| Rapikan gaya kode | `sail bin pint` |
| Build aset (dev) | `sail npm run dev` |
| Daftar route | `sail artisan route:list` |

## 7. Status dan keputusan terbuka

| Hal | Status |
|---|---|
| Stack, peran, matriks akses | Disepakati |
| Palet warna dan logo | Diterima (lihat `DESIGN.md`) |
| Warna bidang Satria Data | Belum ada, menunggu AKSARA |
| Warna kuning AKSARA (`#FFFB00` di palet, sekitar `#F2CB10` di logo) | Menunggu keputusan |
| Logo transparan (SVG atau PNG) dan versi untuk background gelap | Diminta ke AKSARA |
| Font | Usulan di `DESIGN.md`, menunggu persetujuan tim desain |
| Hosting (server PENS, VPS, atau PaaS container) | Belum diputuskan, lihat `DEVOPS.md` |
| Akses dosen terhadap lomba dan pengumuman (saat ini hanya Read) | Menunggu konfirmasi |
| Penamaan tabel Indonesia dengan `$table` eksplisit | Default yang dipakai, boleh diubah sebelum migrasi pertama |
| Website sebelumnya (PrestasiIn, PHP native) | Hanya referensi UI, tidak dipakai sebagai basis kode |

## 8. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | Stack Laravel, Blade, Tailwind, Alpine, PostgreSQL, Sail. Empat peran. Mahasiswa mendapat Create, Read, Update terbatas pada data milik sendiri |
