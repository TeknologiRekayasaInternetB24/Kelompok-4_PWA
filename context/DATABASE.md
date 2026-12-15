# DATABASE.md: Skema PostgreSQL

## 1. Prinsip

1. **Normalisasi 3NF.** Satu fakta di satu tempat. Tidak ada kolom berulang atau data ganda antar tabel.
2. **Integritas.** Primary key, foreign key dengan `restrict`, `unique` dan `check` pada kolom status.
3. **Fleksibel.** Atribut tambahan per lomba disimpan di kolom `atribut` bertipe `jsonb`, bukan tabel baru.
4. **Data aman.** `softDeletes` pada data penting. Aksi penting dicatat di `audit_logs`.
5. **Dapat diulang.** Seluruh skema lewat migrasi, seluruh data dummy lewat seeder.

## 2. Konvensi

| Hal | Aturan |
|---|---|
| Nama tabel | Bahasa Indonesia, huruf kecil, snake_case. Model menulis `protected $table` secara eksplisit (Eloquent memluralkan dengan aturan Inggris) |
| Primary key | `id` bigint auto increment |
| Foreign key | `{entitas}_id`. Default `onDelete restrict`. Pengecualian `cascade`: `tahapan_lomba`, `anggota_tim` |
| Waktu | `created_at`, `updated_at` di semua tabel. `timestampTz` untuk waktu kejadian |
| Status | Kolom `string` dipetakan ke **PHP backed enum** di Model (`$casts`). Ditambah `check constraint` di database |
| Unik dengan soft delete | Gunakan **partial unique index** `WHERE deleted_at IS NULL` |
| Jumlah per halaman | Selalu paginasi. Hindari N+1 dengan eager loading |
| Zona waktu | Aplikasi `Asia/Jakarta`, penyimpanan UTC |

Empat belas tabel inti: `roles`, `users`, `bidang_lomba`, `lomba`, `tahapan_lomba`, `pengumuman`, `tim`, `anggota_tim`, `pendaftaran`, `berkas`, `bimbingan`, `draf`, `umpan_balik`, `prestasi`. Di luar itu: tabel pendukung Spatie, `audit_logs`, dan tabel bawaan Laravel (`sessions`, `cache`, `jobs`).

## 3. Relasi utama

```
roles 1—N model_has_roles N—1 users
bidang_lomba 1—N lomba 1—N tahapan_lomba
lomba 1—N pendaftaran N—1 tim
tim 1—N anggota_tim N—1 users
pendaftaran 1—N berkas
tim 1—N draf 1—N umpan_balik
tim 1—N bimbingan
users 1—N pengumuman (penulis)
bidang_lomba 1—N prestasi, tim 1—N prestasi (opsional)
users 1—N tim (ketua), users 1—N tim (dosen pembimbing)
```

## 4. Tabel

Tipe `string(n)` berarti `varchar(n)`. `null` artinya boleh kosong.

### 4.1 users

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nama | string(120) | |
| email | string(150) | unik |
| password | string | hash |
| nim_nip | string(30) null | unik bila terisi |
| peran_diminta | string(20) | `mahasiswa` atau `dosen`, hanya petunjuk |
| status_akun | string(20) | `menunggu`, `aktif`, `nonaktif`. Default `menunggu`. Index |
| disetujui_oleh | FK users null | |
| disetujui_pada | timestampTz null | |
| remember_token | string null | |
| timestamps, softDeletes | | |

Role disimpan di tabel bawaan `spatie/laravel-permission` (`roles`, `model_has_roles`, `permissions`, `model_has_permissions`, `role_has_permissions`). Role: `super_admin`, `admin`, `dosen`, `mahasiswa`.

### 4.2 bidang_lomba

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nama | string(100) | unik |
| slug | string(100) | unik |
| deskripsi | text null | |
| warna | char(7) | hex `#RRGGBB`, `check` format. Untuk kartu, kalender, badge |
| departemen_pj | string(100) null | departemen AKSARA penanggung jawab |
| urutan | smallint | default 0 |
| timestamps | | |

### 4.3 lomba

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| bidang_id | FK bidang_lomba | index |
| kategori | string(200) null | kategori resmi dari `config/aksara.php` bagian `kategori_lomba` |
| nama | string(200) | disusun dari bidang dan kategori |
| slug | string(220) | unik |
| penyelenggara | string(150) null | |
| jenjang | string(50) null | |
| tahun | smallint | edisi |
| deskripsi | text | |
| syarat | text null | |
| panduan | text null | |
| link_resmi | string(255) null | |
| atribut | jsonb null | atribut tambahan per lomba |
| status | string(20) | `draf`, `dibuka`, `ditutup`, `selesai`. Default `draf` |
| dibuat_oleh | FK users | |
| timestamps, softDeletes | | |

Index: `(bidang_id, status)`, `(tahun)`.

### 4.4 tahapan_lomba

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| lomba_id | FK lomba, cascade | index |
| nama_tahap | string(120) | |
| mulai | date | |
| selesai | date null | |
| is_tenggat | boolean | default false, ditampilkan sebagai tenggat |
| urutan | smallint | |
| keterangan | text null | |
| timestamps | | |

Index: `(lomba_id, urutan)`, `(mulai)`.

### 4.5 pengumuman

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| penulis_id | FK users | |
| lomba_id | FK lomba null | |
| judul | string(200) | |
| isi | text | |
| terbit_pada | timestampTz null | kosong berarti belum terbit. Index |
| disematkan | boolean | default false |
| timestamps, softDeletes | | |

### 4.6 tim

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nama | string(120) | unik per bidang (partial unique `(bidang_id, nama)`) |
| bidang_id | FK bidang_lomba | |
| ketua_id | FK users | |
| dosen_pembimbing_id | FK users null | pengguna berperan `dosen`, divalidasi di Service |
| status | string(20) | `aktif`, `bubar`. Default `aktif` |
| timestamps, softDeletes | | |

### 4.7 anggota_tim

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| tim_id | FK tim, cascade | |
| user_id | FK users | |
| peran_tim | string(20) | `ketua`, `anggota` |
| status_undangan | string(20) | `menunggu`, `diterima`, `ditolak` |
| timestamps | | |

Unik: `(tim_id, user_id)`.

### 4.8 pendaftaran

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| tim_id | FK tim | |
| lomba_id | FK lomba | |
| status | string(20) | `draf`, `diajukan`, `terverifikasi`, `ditolak`. Default `draf` |
| catatan | text null | alasan penolakan |
| diajukan_pada | timestampTz null | |
| diverifikasi_oleh | FK users null | |
| diverifikasi_pada | timestampTz null | |
| timestamps, softDeletes | | |

Partial unique: `(tim_id, lomba_id) WHERE deleted_at IS NULL`. Index: `(lomba_id, status)`.

### 4.9 berkas

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| pendaftaran_id | FK pendaftaran | |
| jenis | string(50) | jenis berkas, daftar di `config/aksara.php` |
| nama_asli | string(255) | |
| path | string(255) | nama acak di disk privat |
| mime | string(100) | |
| ukuran | bigint | byte |
| diunggah_oleh | FK users | |
| timestamps, softDeletes | | |

### 4.10 bimbingan

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| tim_id | FK tim | |
| dosen_id | FK users | |
| jadwal | timestampTz | index |
| tipe | string(20) | `online`, `offline` |
| lokasi_atau_link | string(255) null | |
| status | string(20) | `dijadwalkan`, `selesai`, `dibatalkan`. Default `dijadwalkan` |
| catatan | text null | |
| timestamps | | |

### 4.11 draf

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| tim_id | FK tim | |
| bimbingan_id | FK bimbingan null | |
| versi | smallint | naik otomatis per tim |
| judul | string(200) | |
| nama_asli | string(255) | |
| path | string(255) | disk privat |
| mime | string(100) | |
| ukuran | bigint | |
| diunggah_oleh | FK users | |
| status_review | string(20) | `menunggu`, `perlu_revisi`, `disetujui` |
| timestamps | | |

Unik: `(tim_id, versi)`. Draf tidak pernah ditimpa, selalu versi baru.

### 4.12 umpan_balik

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| draf_id | FK draf | |
| dosen_id | FK users | |
| isi | text | |
| status | string(20) | `revisi`, `disetujui` |
| timestamps | | |

Tanpa `softDeletes` dan tanpa operasi hapus di aplikasi (riwayat revisi harus utuh).

### 4.13 prestasi

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| bidang_id | FK bidang_lomba | |
| kategori | string(120) null | kategori, skema, atau divisi resmi dari `config/aksara.php` bagian `kategori_lomba` |
| tim_id | FK tim null | |
| judul_karya | string(200) null | |
| peringkat | string(60) | contoh: Juara 1, Finalis |
| tahun | smallint | index |
| bukti_path | string(255) null | |
| media_path | string(255) null | foto atau video Panggung Juara, disk privat |
| ditampilkan | boolean | default false |
| diverifikasi_oleh | FK users null | |
| timestamps, softDeletes | | |

### 4.14 audit_logs

Tabel pendukung, bukan bagian 14 tabel inti.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users null | pelaku |
| aksi | string(60) | contoh: `akun.disetujui`, `pendaftaran.ditolak` |
| subjek_type | string(100) null | |
| subjek_id | bigint null | |
| detail | jsonb null | |
| ip | string(45) null | |
| created_at | timestampTz | index |

Yang dicatat: persetujuan atau penolakan akun, perubahan role, verifikasi pendaftaran, perubahan status lomba, hapus data penting, login gagal beruntun.

### 4.15 agenda dan agenda_bidang

Agenda AKSARA di luar tahapan lomba. `agenda_bidang` berisi pasangan `agenda_id` dan `bidang_id`. Tanpa pasangan berarti agenda umum.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nama | string(150) | |
| mulai, selesai | date null | diisi bila tanggalnya pasti |
| bulan | date null | tanggal 1, diisi bila baru diketahui bulannya. `mulai` dan `bulan` kosong berarti menyusul |
| waktu | string(60) null | mengganti tulisan bulan |
| timestamps | | |

## 5. Seeder

| Seeder | Isi |
|---|---|
| `RoleSeeder` | 4 role |
| `BidangLombaSeeder` | 6 bidang beserta warna (lihat tabel di bawah) |
| `AgendaSeeder` | 6 agenda resmi AKSARA, hanya bila tabelnya kosong |
| `UserSeeder` | 1 akun demo per role, password dari `SEED_DEMO_PASSWORD` di `.env` |
| `LombaSeeder` | 2 sampai 3 lomba dummy per bidang dengan tahapan |
| `PengumumanSeeder` | 5 pengumuman, sebagian terjadwal |
| `TimSeeder` | 4 tim, anggota, pendaftaran dengan berbagai status |
| `PembinaanSeeder` | Bimbingan, draf berversi, umpan balik |

Warna bidang untuk seeder (sumber: palet resmi, lihat `DESIGN.md`):

| Bidang | slug | warna |
|---|---|---|
| Gemastik | `gemastik` | `#2DDBB2` |
| KMIPN | `kmipn` | `#F2A541` |
| Olivia | `olivia` | `#CF7DFF` |
| Pilmapres | `pilmapres` | `#D1495B` |
| PKM | `pkm` | `#6FE152` |
| Satria Data | `satria-data` | belum ada, sementara memakai `#536DFE` (warna merek) sampai AKSARA menentukan |

## 6. Aturan query dan Model

1. Seluruh query lewat Eloquent atau query builder berparameter. Tanpa `DB::raw` dari input pengguna.
2. Relasi didefinisikan di Model, dimuat dengan `with()` pada daftar.
3. Filter dan pencarian di scope Model (contoh: `scopeDibuka`, `scopeTerbit`), bukan di Controller.
4. Operasi yang menyentuh lebih dari satu tabel dibungkus `DB::transaction` di Service.
5. Nilai status selalu lewat enum, tidak memakai string literal berulang.

## 7. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | PostgreSQL. Nama tabel Indonesia dengan `$table` eksplisit. Penambahan dari draf awal: `users.peran_diminta`, `users.disetujui_*`, `bidang_lomba.warna`, `lomba.slug`, `lomba.tahun`, `tahapan_lomba.is_tenggat`, `pengumuman.disematkan`, `prestasi.ditampilkan` |
