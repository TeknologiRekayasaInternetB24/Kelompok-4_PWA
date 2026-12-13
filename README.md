# Portal Lomba Penalaran AKSARA PENS

Portal web untuk Komunitas Penalaran AKSARA di Politeknik Elektronika Negeri Surabaya. Mahasiswa mencari lomba, membentuk tim, mendaftar, dan mengunggah berkas di satu tempat. Dosen membimbing tim dan meninjau draf. Admin mengelola lomba, akun, dan verifikasi.

Bidang lomba: PKM, Pilmapres, Satria Data, Olivia, KMIPN, Gemastik.

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [context/README.md](context/README.md) | Konteks: latar belakang, keputusan, aturan kerja, status proyek. **Baca ini dulu** |
| [context/FITUR.md](context/FITUR.md) | Setiap fitur: cara kerja, aturan, dan letak kodenya |
| [context/ARCHITECTURE.md](context/ARCHITECTURE.md) | Lapisan kode, alur permintaan, skema data, cara menambah fitur |

## Teknologi

| Bagian | Pilihan |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Tampilan | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8 |
| Database | PostgreSQL (target), SQLite (cukup untuk lokal dan test) |
| Peran | `spatie/laravel-permission` |
| Test dan gaya kode | Pest 5, Laravel Pint |

## Menjalankan di laptop

Yang dibutuhkan: PHP 8.4, Composer, dan Node.js 22.12 atau lebih baru. Di Windows, [Laravel Herd](https://herd.laravel.com) sudah menyediakan PHP dan Composer.

**1. Ambil kode dan pasang dependensi**

```bash
git clone https://github.com/TeknologiRekayasaInternetB24/Kelompok-4_PWA.git aksara
cd aksara
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

**2. Atur `.env`**

Cara tercepat memakai SQLite. Ubah `DB_CONNECTION`, lalu beri tanda `#` pada lima baris `DB_` lainnya:

```dotenv
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=aksara
# DB_USERNAME=aksara
# DB_PASSWORD=

SEED_DEMO_PASSWORD=isi-password-pilihanmu
```

`SEED_DEMO_PASSWORD` wajib diisi karena menjadi password semua akun demo. Nilainya bebas, minimal 8 karakter.

Kalau memakai PostgreSQL, biarkan `DB_CONNECTION=pgsql`, buat database `aksara`, dan isi `DB_USERNAME` serta `DB_PASSWORD`.

**3. Siapkan database dan jalankan**

```bash
php -r "touch('database/database.sqlite');"   # hanya untuk SQLite
php artisan migrate --seed
composer run dev
```

Buka http://localhost:8000. Perintah `composer run dev` menyalakan server PHP, antrean, dan Vite sekaligus.

> Jangan memakai `composer run setup` untuk instalasi pertama. Perintah itu langsung menjalankan migrasi sebelum `.env` sempat diatur, dan tidak mengisi data demo.

## Akun demo

Password semua akun adalah nilai `SEED_DEMO_PASSWORD` di `.env` masing-masing.

| Peran | Email | Yang bisa dicoba |
|---|---|---|
| Super Admin | `superadmin@aksara.test` | Pengaturan sistem, hapus dan pulihkan akun |
| Admin | `admin@aksara.test` | Setujui akun, kelola lomba, verifikasi |
| Dosen | `dosen@aksara.test` | Dua tim binaan, draf menunggu review |
| Mahasiswa | `mahasiswa@aksara.test` | Ketua satu tim, anggota satu tim, satu undangan masuk |

Seeder juga membuat tiga akun yang masih menunggu persetujuan (`yoga@`, `laras@`, `agus@aksara.test`) untuk mencoba alur persetujuan.

## Perintah harian

| Tujuan | Perintah |
|---|---|
| Jalankan semua test | `php artisan test --compact` |
| Jalankan satu file test | `php artisan test --compact tests/Feature/TimTest.php` |
| Rapikan gaya kode | `vendor/bin/pint --dirty` |
| Lihat daftar route | `php artisan route:list --except-vendor` |
| Ulangi database dari awal (**menghapus semua data lokal**) | `php artisan migrate:fresh --seed` |
| Build aset produksi | `npm run build` |
| Cari letak sebuah fitur | `git grep "@fitur"` |

Test memakai SQLite di memori, jadi tidak menyentuh database lokal.

## Alur kontribusi

1. Buat cabang dari `main`, misalnya `perbaikan/nama-singkat` atau `fitur/nama-singkat`.
2. Ikuti pembagian lapisan di [ARCHITECTURE.md](context/ARCHITECTURE.md).
3. Tambahkan test untuk perilaku yang diubah, lalu pastikan seluruh test lulus.
4. Jalankan Pint sebelum commit.
5. Buka pull request ke `main`. Sertakan tangkapan layar HP dan desktop kalau tampilannya berubah.

Repositori ini publik. Jangan commit `.env`, password, KTM, atau data mahasiswa asli.

## Kalau ada masalah

| Gejala | Penyebab dan solusi |
|---|---|
| `SEED_DEMO_PASSWORD belum diisi di .env` | Isi nilainya, lalu jalankan `php artisan migrate:fresh --seed` |
| `Database file at path [aksara] does not exist` | `DB_DATABASE` belum diberi tanda `#` saat memakai SQLite |
| `Unable to locate file in Vite manifest` | Jalankan `composer run dev` atau `npm run build` |
| Email reset password tidak masuk | Bawaannya `MAIL_MAILER=log`. Tautannya ada di `storage/logs/laravel.log`. Pengaturan Gmail dijelaskan di `.env.example` |
| Tautan di email mengarah ke alamat yang salah | Samakan `APP_URL` dengan alamat yang dibuka di browser |
| Perubahan `config/aksara.php` tidak berpengaruh | Nilai itu mungkin sudah ditimpa lewat menu Pengaturan. Lihat [bagian Pengaturan](context/ARCHITECTURE.md#8-pengaturan-menimpa-config) |
