# Arsitektur AKSARA

Menjelaskan susunan kode, alur data, dan cara menambah fitur. Dicocokkan dengan kode pada 13 Desember 2026.

## 1. Gambaran

Satu aplikasi Laravel yang merender HTML di server lewat Blade. Tidak ada SPA dan tidak ada API terpisah. Alpine.js hanya menangani interaksi kecil di browser, seperti dropdown, modal, dan ganti tema.

```mermaid
flowchart LR
    B[Browser] -->|HTTP| L[Laravel]
    L --> DB[(PostgreSQL atau SQLite)]
    L --> S[Disk privat: KTM, foto, berkas, draf]
    L --> M[Email: reset password]
```

Sesi, cache, dan antrean memakai driver `database`, jadi tidak perlu Redis.

## 2. Alur satu permintaan

Contoh: ketua tim mengunggah berkas pendaftaran.

```mermaid
sequenceDiagram
    participant B as Browser
    participant R as Route + Middleware
    participant F as StoreBerkasRequest
    participant P as PendaftaranPolicy
    participant C as BerkasController
    participant S as PendaftaranService
    participant D as Database + Disk privat

    B->>R: POST /mahasiswa/pendaftaran/{id}/berkas
    R->>R: auth, aktif, role:mahasiswa, throttle:unggah
    R->>F: lolos
    F->>P: apakah ketua dan status masih bisa diubah?
    P-->>F: boleh
    F->>F: cek jenis, ekstensi, MIME, ukuran
    F->>C: data valid
    C->>S: uploadBerkas()
    S->>D: simpan file dan baris berkas
    C-->>B: redirect dengan pesan sukses
```

## 3. Tanggung jawab lapisan

| Lapisan | Tugas | Jangan dipakai untuk |
|---|---|---|
| Route (`routes/web.php`) | Memetakan URL, memasang middleware | Logika |
| Form Request | Validasi input dan cek akses awal | Mengubah data |
| Policy | Memutuskan akses pengguna ke satu data | Mengubah data |
| Controller | Memanggil Service, mengembalikan view atau redirect | Query dan aturan bisnis |
| Service | Aturan bisnis, transaksi, log aktivitas | HTML dan membaca `request()` |
| Model | Relasi, scope, cast enum | Aturan lintas model |
| Blade | Menampilkan data yang sudah siap | Query dan aturan bisnis |

Pelanggaran aturan bisnis dilempar sebagai `ValidationException`, sehingga pesannya tampil di form seperti galat validasi biasa.

## 4. Struktur folder

```
app/
  Enums/             status dan peran, lengkap dengan label dan warna badge
  Http/
    Controllers/     Publik, Auth, Mahasiswa, Dosen, Admin
    Middleware/      EnsureAccountActive, SecurityHeaders
    Requests/        satu kelas per aksi tulis
  Models/            satu model per tabel
  Policies/          aturan kepemilikan data
  Providers/         AppServiceProvider: pengaturan, Gate, rate limit
  Services/          aturan bisnis per modul
  Support/           BerkasStorage (unggahan), SchemaHelper (constraint migrasi)
config/aksara.php    batas, jenis berkas, maskot, rate limit
database/            migrations, factories, seeders
resources/
  css/app.css        token warna terang dan gelap, kelas khusus
  js/app.js          komponen Alpine
  views/             publik, auth, mahasiswa, dosen, admin, profil, components, partials
routes/
  web.php            semua route halaman
  console.php        perintah dan jadwal pembersihan log
tests/Feature/       test per alur dan per peran
```

### Service

| Service | Tanggung jawab |
|---|---|
| `AuthService` | Permintaan akun, login, profil, foto, password |
| `PenggunaService` | Persetujuan, peran, hapus dan pulihkan akun |
| `TimService` | Tim, undangan, pembimbing |
| `PendaftaranService` | Pendaftaran, berkas, pengajuan, verifikasi, ekspor |
| `PembinaanService` | Jadwal bimbingan, draf, umpan balik |
| `LombaService`, `BidangLombaService` | Katalog, CRUD lomba, tahapan, bidang |
| `KalenderService` | Kalender tahunan, agenda terdekat, timeline 12 bulan |
| `PengumumanService`, `PrestasiService` | Pengumuman, data prestasi untuk beranda |
| `DashboardService` | Mengumpulkan data dashboard tiap peran |
| `PengaturanService` | Pengaturan sistem dan pembersihan log |
| `AuditService` | Mencatat dan menampilkan log aktivitas |

## 5. Hak akses

Pemeriksaan berlapis. Permintaan harus lolos semuanya:

1. **Middleware `auth` dan `aktif`**: pengguna sudah login dan akunnya aktif. Akun yang dinonaktifkan langsung dikeluarkan.
2. **Middleware `role`**: membatasi area `/mahasiswa`, `/dosen`, dan `/admin`. Pengaturan dan hapus akun memakai `role:super_admin`.
3. **Policy**: memastikan data itu memang boleh diakses, misalnya tim milik sendiri.

Super Admin melewati Policy lewat `Gate::before` di `AppServiceProvider`, kecuali untuk mengubah dan menghapus umpan balik. Super Admin tetap terikat middleware, jadi tidak bisa membuka `/mahasiswa` atau `/dosen`.

Tidak ada permission granular. Paket Spatie hanya dipakai untuk peran. Matriks lengkap ada di [RBAC.md](RBAC.md).

## 6. Skema data

```mermaid
erDiagram
    users ||--o{ anggota_tim : "menjadi"
    users ||--o{ tim : "ketua / pembimbing"
    bidang_lomba ||--o{ lomba : memuat
    bidang_lomba ||--o{ tim : memuat
    lomba ||--o{ tahapan_lomba : jadwal
    lomba ||--o{ pendaftaran : diikuti
    lomba |o--o{ pengumuman : terkait
    lomba ||--o{ prestasi : menghasilkan
    tim ||--o{ anggota_tim : beranggota
    tim ||--o{ pendaftaran : mengajukan
    tim ||--o{ bimbingan : dijadwalkan
    tim ||--o{ draf : mengunggah
    tim |o--o{ prestasi : meraih
    pendaftaran ||--o{ berkas : melampirkan
    bimbingan |o--o{ draf : dibahas
    draf ||--o{ umpan_balik : ditinjau
```

Tabel pendukung: `audit_logs`, `pengaturan`, tabel peran Spatie, serta `sessions`, `cache`, dan `jobs` bawaan Laravel.

| Status | Nilai | Enum |
|---|---|---|
| Akun | `menunggu`, `aktif`, `nonaktif` | `StatusAkun` |
| Lomba | `draf`, `dibuka`, `ditutup`, `selesai` | `LombaStatus` |
| Undangan | `menunggu`, `diterima`, `ditolak` | `StatusUndangan` |
| Tim | `aktif`, `bubar` | `TimStatus` |
| Pendaftaran | `draf`, `diajukan`, `terverifikasi`, `ditolak` | `PendaftaranStatus` |
| Bimbingan | `dijadwalkan`, `selesai`, `dibatalkan` | `BimbinganStatus` |
| Review draf | `menunggu`, `perlu_revisi`, `disetujui` | `StatusReview` |

Hal yang perlu diperhatikan:

- Data penting memakai hapus lunak. Keunikan nama tim dan pendaftaran hanya dihitung untuk baris yang belum dihapus, lewat `SchemaHelper::uniqueActive()`. Email pengguna berbeda: alamat milik akun terhapus tetap terpakai, jadi pulihkan akunnya, jangan membuat akun baru.
- `SchemaHelper::check()` dan `checkIn()` hanya berlaku di PostgreSQL. SQLite melewatinya, jadi data yang lolos di lokal bisa ditolak di PostgreSQL. Uji migrasi baru di PostgreSQL sebelum rilis.
- Di `User`, status akun dan peran tidak bisa diisi massal. Keduanya hanya diubah lewat Service.

Rincian kolom ada di [DATABASE.md](DATABASE.md) dan `database/migrations/`.

## 7. Berkas unggahan

Semua unggahan disimpan lewat `BerkasStorage` ke disk `private` (`storage/app/private`) dengan nama acak. Nama asli berkas dan draf disimpan di database.

| Folder | Isi | Yang boleh membuka |
|---|---|---|
| `ktm/` | KTM saat minta akun | Admin yang boleh menyetujui akun itu |
| `foto/` | Foto profil | Pengguna yang sudah login |
| `berkas/{id pendaftaran}/` | Syarat pendaftaran | Anggota tim, pembimbing, admin |
| `draf/{id tim}/` | Draf karya | Anggota tim, pembimbing, admin |

File tidak pernah dibuka lewat URL langsung, selalu lewat controller yang memeriksa akses. Jangan memindahkannya ke `public/`.

## 8. Pengaturan menimpa config

Super Admin bisa mengubah sebagian nilai config tanpa deploy:

1. `config/aksara.php` menyimpan nilai bawaan.
2. Perubahan Super Admin disimpan di tabel `pengaturan` dan di-cache.
3. Saat aplikasi menyala, `PengaturanService::terapkan()` menimpa config dengan nilai tersimpan.
4. Kode lain cukup membaca `config('aksara...')`.

Untuk menambah pengaturan, tambahkan satu entri di `PengaturanService::DEFINISI`. Form dan validasinya mengikuti daftar itu. Kalau tabel `pengaturan` diubah langsung di database, jalankan `php artisan cache:clear`.

## 9. Tampilan

| Layout | Dipakai untuk |
|---|---|
| `layouts/publik` | Beranda, katalog, kalender |
| `layouts/auth` | Login, minta akun, reset password |
| `layouts/app` | Area setelah login. Mahasiswa dan dosen memakai menu atas (`nav-portal`), admin memakai sidebar |

- Komponen bersama ada di `views/components`. Periksa isinya sebelum membuat yang baru.
- Tema ditentukan atribut `data-theme` pada `<html>`. Pakai token seperti `bg-surface`, `text-text`, dan `text-muted`, bukan warna langsung, supaya kedua tema tetap terbaca.
- Warna bidang berasal dari database dan diteruskan lewat variabel CSS `--lomba`.
- `text-base` di proyek ini berarti **warna**, bukan ukuran 16 px, karena ada token warna bernama `base`. Untuk ukuran, tulis `text-[16px]`.

## 10. Keamanan

| Risiko | Penanganan |
|---|---|
| Akses data pengguna lain | Policy dan middleware peran |
| Pengguna menaikkan perannya sendiri | Form tidak menerima peran, status dan peran tidak bisa diisi massal |
| Tebak password dan spam | Rate limit pada login, minta akun, reset, dan unggah |
| Berkas berbahaya | Cek ekstensi dan MIME di server, nama acak, disk privat |
| XSS dan CSRF | Output `{{ }}` dan token `@csrf` |
| Tidak ada jejak perubahan | `AuditService::record()` dipanggil dari Service |

Jangan memasukkan password atau token ke detail log aktivitas.

## 11. Menambah fitur

1. Migrasi, model, factory, dan seeder bila ada data baru. Status dibuat sebagai Enum.
2. Policy untuk aturan akses.
3. Form Request untuk validasi.
4. Service untuk aturan bisnis. Pakai `DB::transaction` bila menyentuh beberapa tabel, dan catat aksi penting ke `AuditService`.
5. Controller tipis dan route di grup peran yang sesuai.
6. View dengan komponen yang sudah ada.
7. Test untuk alur berhasil, validasi gagal, peran lain, dan data milik pengguna lain.
8. Tambahkan penanda `@fitur` dan perbarui [FITUR.md](FITUR.md).

### Penamaan

| Hal | Pola | Contoh |
|---|---|---|
| Model, tabel | Istilah Indonesia, tunggal, `$table` eksplisit | `Pendaftaran`, `anggota_tim` |
| Controller | Per peran | `Admin\LombaController` |
| Form Request | Aksi + entitas | `StoreTimRequest` |
| Route dan view | `peran.modul.aksi` | `mahasiswa.tim.show` |

File PHP di `app/` memakai `declare(strict_types=1)`, dan semua method memiliki tipe parameter serta tipe kembalian.

## 12. Pengujian

`tests/Feature` berisi 166 test yang berjalan di SQLite memori. Peran dibuat otomatis sebelum setiap test. Gunakan helper `buatPengguna(Peran::Mahasiswa)` dari `tests/Pest.php` untuk membuat pengguna aktif.

## 13. Produksi

Deploy belum disiapkan. Yang harus ada nanti:

- PostgreSQL, penyimpanan persisten untuk `storage/app/private`, dan HTTPS.
- `APP_ENV=production` dan `APP_DEBUG=false`.
- Scheduler (`php artisan schedule:run` tiap menit) untuk membersihkan log.
- SMTP untuk email reset password.
- Super Admin pertama dibuat manual, karena seeder tidak membuat akun apa pun di lingkungan produksi.

Rancangan Docker dan CI ada di [DEVOPS.md](DEVOPS.md).
