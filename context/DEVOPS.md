# DEVOPS.md: Lingkungan, CI, dan Deploy

## 1. Gambaran

| Lingkungan | Cara | Tujuan |
|---|---|---|
| Lokal | Laravel Sail (Docker Compose) di laptop masing-masing | Pengembangan |
| CI | GitHub Actions | Test dan gaya kode pada setiap pull request |
| Demo atau produksi | Docker Compose di server (lokasi menunggu keputusan) | Demo ke AKSARA dan penggunaan sebenarnya |

Prinsip: satu definisi lingkungan (Docker) untuk lokal dan server. Yang dibagikan lewat Git adalah **kode, migrasi, dan seeder**, bukan data database.

## 2. Setup lokal

Prasyarat: Docker Desktop (di Windows, WSL2), Git.

1. Clone repositori dan salin `.env.example` menjadi `.env`.
2. Instal dependensi dan nyalakan Sail:

| Langkah | Perintah |
|---|---|
| Instal dependensi PHP (sekali, lewat kontainer) | `docker run --rm -v "$(pwd)":/app -w /app composer install` |
| Nyalakan lingkungan | `./vendor/bin/sail up -d` |
| Buat kunci aplikasi | `sail artisan key:generate` |
| Migrasi dan seeder | `sail artisan migrate:fresh --seed` |
| Instal dan jalankan aset | `sail npm install` lalu `sail npm run dev` |
| Jalankan test | `sail artisan test` |

Dua developer tidak berbagi database. Dengan `migrate:fresh --seed`, database di kedua laptop identik karena skema dan data dummy dihasilkan dari kode yang sama.

### Variabel `.env` penting (lokal)

| Kunci | Nilai |
|---|---|
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `pgsql` (nama layanan Sail) |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `aksara` |
| `DB_USERNAME`, `DB_PASSWORD` | Nilai lokal, tidak dipakai di server |
| `SEED_DEMO_PASSWORD` | Password akun demo (hanya lokal dan demo) |
| `FILESYSTEM_DISK` | `private` untuk berkas pengguna |

`.env` tidak pernah masuk Git. `.env.example` memuat kunci tanpa nilai rahasia.

## 3. Git dan alur kerja

| Hal | Aturan |
|---|---|
| Cabang `main` | Selalu dapat didemokan. Dilindungi: hanya lewat pull request dengan CI hijau |
| Cabang `dev` | Integrasi harian |
| Cabang fitur | `feature/{id-story}-{nama-singkat}`, contoh `feature/us-011-katalog-lomba` |
| Ukuran pull request | Satu fitur utuh, mudah dibaca penuh |
| Pesan commit | Imperatif, singkat, menyebut ID story. Contoh: `Tambah katalog lomba dengan filter (US-011)` |
| Yang tidak boleh di-commit | `.env`, berkas unggahan, `vendor/`, `node_modules/`, dump database |
| Tinjauan | Pemilik backend meninjau semua pull request memakai templat di `QA_SECURITY.md` bagian 7 |

## 4. CI (GitHub Actions)

Berjalan pada setiap pull request dan push ke `main` dan `dev`: pasang PHP, instal dependensi, cek gaya kode dengan Pint, jalankan Pest dengan layanan PostgreSQL.

Berkas `.github/workflows/ci.yml` (acuan awal, sesuaikan versi PHP dengan `composer.json`):

```yaml
name: ci

on:
  pull_request:
  push:
    branches: [main, dev]

jobs:
  test:
    runs-on: ubuntu-latest
    services:
      postgres:
        image: postgres:16
        env:
          POSTGRES_DB: aksara_test
          POSTGRES_USER: sail
          POSTGRES_PASSWORD: password
        ports: ['5432:5432']
        options: >-
          --health-cmd "pg_isready -U sail"
          --health-interval 5s
          --health-timeout 5s
          --health-retries 10
    env:
      DB_CONNECTION: pgsql
      DB_HOST: 127.0.0.1
      DB_PORT: 5432
      DB_DATABASE: aksara_test
      DB_USERNAME: sail
      DB_PASSWORD: password
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: pdo_pgsql
          coverage: none
      - run: composer install --no-interaction --prefer-dist
      - run: cp .env.example .env && php artisan key:generate
      - run: ./vendor/bin/pint --test
      - run: php artisan test
```

## 5. Deploy

### Hosting: belum diputuskan

| Opsi | Cocok untuk | Catatan |
|---|---|---|
| Server milik PENS atau AKSARA | Produksi sungguhan | Data berada di institusi mitra. Tanyakan ke dosen pembina |
| VPS dengan Docker Compose | Demo dan produksi | Paling selaras dengan rencana. Pilih region Asia atau Indonesia |
| PaaS berbasis container | Demo cepat | Periksa batas gratis dan penyimpanan berkas |
| Vercel | Tidak disarankan | Serverless: perlu penyimpanan berkas dan database eksternal, serta penanganan sesi, cache, dan queue di luar server |

**Syarat hosting:** mendukung Docker, penyimpanan berkas persisten, dan PostgreSQL. Hosting bersama (cPanel) umumnya tidak mendukung Docker, dan biasanya menyediakan MySQL, bukan PostgreSQL.

### Susunan produksi

Tiga kontainer dalam satu Compose: **app** (PHP-FPM dan kode), **nginx**, **postgres**. Berkas menyimpan di volume terkelola.

1. Port PostgreSQL (5432) **tidak dipublikasikan**. Hanya dapat dijangkau antar kontainer.
2. Volume data PostgreSQL dan volume berkas memakai **named volume**, agar data bertahan saat kontainer dibuat ulang.
3. Volume bukan pengganti backup.

### Langkah deploy

| # | Langkah |
|---|---|
| 1 | Tarik kode terbaru dari `main` |
| 2 | Isi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, kredensial database kuat) |
| 3 | `docker compose -f docker-compose.prod.yml up -d --build` |
| 4 | `docker compose exec app php artisan migrate --force` |
| 5 | `php artisan config:cache`, `route:cache`, `view:cache` |
| 6 | Untuk **demo**: jalankan seeder demo. Untuk produksi sungguhan: **jangan** jalankan seeder akun demo |
| 7 | Periksa halaman publik, login tiap peran, dan unggah berkas |

### Rollback

1. Simpan tag Git pada setiap rilis (`v0.1.0`, dan seterusnya).
2. Rollback kode: deploy ulang tag sebelumnya.
3. Rollback skema: hanya bila migrasi punya `down()` yang aman. Selalu backup database **sebelum** migrasi.

## 6. Backup dan pemulihan

| Hal | Aturan |
|---|---|
| Database | `pg_dump` terjadwal harian, simpan 7 hari terakhir, salin ke lokasi di luar server |
| Berkas unggahan | Salin berkala volume berkas ke lokasi di luar server |
| Sebelum migrasi produksi | Backup manual |
| Uji pemulihan | Coba restore ke lingkungan lain sebelum demo |

Contoh (lewat kontainer):

| Tujuan | Perintah |
|---|---|
| Backup | `docker compose exec -T postgres pg_dump -U $DB_USERNAME $DB_DATABASE > backup.sql` |
| Restore | `docker compose exec -T postgres psql -U $DB_USERNAME $DB_DATABASE < backup.sql` |

## 7. Keamanan operasional

1. Akses server lewat SSH dengan kunci, tanpa login password.
2. Firewall hanya membuka 80, 443, dan SSH.
3. HTTPS dengan sertifikat valid saat diakses publik.
4. Pembaruan keamanan sistem dan image Docker dijadwalkan.
5. Rahasia hanya di `.env` server dan pengelola rahasia CI. Tidak ada di Git.
6. Aksi pengelolaan server dicatat (siapa, kapan, apa).

## 8. Yang disiapkan di minggu pertama

| # | Pekerjaan |
|---|---|
| 1 | Scaffold Laravel dengan Sail dan PostgreSQL, Breeze (Blade), Pest, Pint |
| 2 | `.env.example`, `.gitignore` yang benar, README singkat |
| 3 | Workflow CI di atas |
| 4 | Perlindungan cabang `main` |
| 5 | Keputusan hosting (agar deploy tidak menjadi kejutan di minggu ketiga) |

## 9. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | Sail untuk lokal, Docker Compose untuk server. Vercel tidak dipilih. Lokasi hosting menunggu keputusan |
