# RBAC.md: Hak Akses

## 1. Prinsip

1. Hanya ada **role**, tanpa permission granular di tahap MVP. Paket: `spatie/laravel-permission`.
2. Role mengatur akses ke area (route group). **Policy** mengatur akses ke data tertentu (kepemilikan).
3. **Tolak secara bawaan.** Setiap route di luar area publik wajib di bawah `auth` dan `aktif`.
4. Peran **tidak pernah** diambil dari input pengguna. Hanya admin atau super admin yang menetapkan peran.
5. Akun dengan `status_akun` selain `aktif` tidak dapat mengakses area terautentikasi.

## 2. Peran

| Role | Nama di kode | Keterangan |
|---|---|---|
| Super Admin | `super_admin` | Tim pengembang, akses penuh |
| Admin | `admin` | Pembina komunitas dan pengurus AKSARA |
| Dosen | `dosen` | Pembina lomba dan dosen kampus |
| Mahasiswa | `mahasiswa` | Peserta |
| Pengunjung | tanpa login | Hanya halaman publik |

## 3. Matriks akses

Singkatan: **C** Create, **R** Read, **U** Update, **D** Delete. Tanda `*` berarti terbatas (lihat bagian 4).

| Modul | Super Admin | Admin | Dosen | Mahasiswa | Pengunjung |
|---|---|---|---|---|---|
| Bidang, lomba, tahapan | CRUD | CRUD | R | R | R (yang bukan `draf`) |
| Pengumuman | CRUD | CRUD | R | R | R (yang sudah terbit) |
| Akun pengguna dan peran | CRUD | CRUD* | R diri sendiri, U profil | R diri sendiri, U profil | tidak ada |
| Tim | CRUD | CRUD | RU* | CRU* | tidak ada |
| Anggota tim dan undangan | CRUD | CRUD | R* | CRU* | tidak ada |
| Pendaftaran | CRUD | CRUD | RU* | CRU* | tidak ada |
| Berkas pendaftaran | CRUD | CRUD | RU* | CRU* | tidak ada |
| Jadwal bimbingan | CRUD | CRUD | CRU* | R* | tidak ada |
| Draf | CRUD | CRUD | R* | CRU* | tidak ada |
| Umpan balik | CRU | R | CRU* | R* | tidak ada |
| Prestasi | CRUD | CRUD | CRU* | R | R (yang ditampilkan) |
| Log aktivitas | R | R | tidak ada | tidak ada | tidak ada |
| Pengaturan sistem dan peran | CRUD | tidak ada | tidak ada | tidak ada | tidak ada |

Catatan: umpan balik tidak boleh dihapus oleh siapa pun lewat aplikasi, termasuk Super Admin, agar riwayat revisi utuh. Karena itu baris umpan balik tidak memuat huruf D untuk peran mana pun.

## 4. Aturan pembatasan (tanda `*`)

| Peran | Pembatasan |
|---|---|
| Admin | Tidak dapat membuat, mengubah, atau menghapus akun `super_admin`, dan tidak dapat menetapkan role `super_admin` |
| Dosen | "Tim binaan" berarti tim dengan `dosen_pembimbing_id` sama dengan id dosen. Dosen hanya mengakses pendaftaran, draf, dan bimbingan milik tim binaannya |
| Mahasiswa | Hanya data tim tempat ia berstatus anggota dengan `status_undangan = diterima`. Ubah data tim dan ajukan pendaftaran hanya oleh ketua. Unggah draf oleh seluruh anggota |
| Mahasiswa | Tidak dapat mengubah pendaftaran setelah berstatus `terverifikasi` |
| Semua | Berkas hanya dapat diunduh lewat route terotorisasi, tidak lewat URL langsung |

## 5. Area route dan middleware

| Area | Prefix | Middleware |
|---|---|---|
| Publik | `/` | tanpa auth |
| Profil dan dashboard umum | `/dashboard`, `/profil` | `auth`, `aktif` |
| Mahasiswa | `/mahasiswa` | `auth`, `aktif`, `role:mahasiswa` |
| Dosen | `/dosen` | `auth`, `aktif`, `role:dosen` |
| Admin | `/admin` | `auth`, `aktif`, `role:admin\|super_admin` |
| Pengaturan sistem | `/admin/pengaturan` | `auth`, `aktif`, `role:super_admin` |

`aktif` adalah middleware kustom yang memastikan `status_akun = aktif`.

Setelah login, `/dashboard` mengalihkan ke dashboard sesuai role. Pengguna dengan lebih dari satu role tidak didukung di MVP: satu akun satu role.

## 6. Policy

Satu Policy per Model yang punya aturan kepemilikan. Method baku: `viewAny`, `view`, `create`, `update`, `delete`. Tambahan khusus ditulis eksplisit.

| Policy | Aturan inti |
|---|---|
| `UserPolicy` | Admin tidak boleh menyentuh `super_admin`. Pengguna hanya mengubah profil sendiri |
| `TimPolicy` | `view`: anggota diterima, dosen pembimbing, admin. `update`: ketua, admin. Tambahan: `undangAnggota` (ketua) |
| `PendaftaranPolicy` | `create`: ketua tim. `update`: ketua selama belum `terverifikasi`. `verifikasi`: admin, atau dosen pembimbing tim itu |
| `BerkasPolicy` | `download`: anggota diterima tim, dosen pembimbing, admin |
| `BimbinganPolicy` | `create`: dosen pembimbing tim itu. `view`: dosen itu dan anggota tim |
| `DrafPolicy` | `create`: anggota diterima. `view`: anggota, dosen pembimbing, admin |
| `UmpanBalikPolicy` | `create`: dosen pembimbing tim itu. `delete`: selalu `false` |
| `PrestasiPolicy` | `create`, `update`: admin, dosen untuk tim binaan. `view` publik hanya yang `ditampilkan` |
| `LombaPolicy`, `PengumumanPolicy` | Tulis: admin dan super admin. Baca: sesuai matriks |

Super Admin melewati Policy lewat `Gate::before`, **kecuali** aturan `UmpanBalikPolicy::delete`, yang tetap `false`. Implementasikan `before` dengan hati-hati: kembalikan `true` hanya untuk ability selain `delete` pada umpan balik.

## 7. Pendaftaran akun

1. Form meminta: nama, email, NIM atau NIP, peran diminta (hanya `mahasiswa` atau `dosen`), password.
2. Akun dibuat dengan `status_akun = menunggu` dan **tanpa role**. Kolom `peran_diminta` hanya petunjuk bagi admin.
3. Admin menyetujui: menetapkan role (boleh berbeda dari yang diminta) dan mengubah status ke `aktif`.
4. Penolakan mengubah status menjadi `nonaktif` dan mencatat alasan di log.

## 8. Test akses wajib

Setiap route di area terautentikasi diuji dengan tabel berikut (contoh, lengkapi per fitur):

| Route | guest | mahasiswa | dosen | admin | super_admin |
|---|---|---|---|---|---|
| `/mahasiswa/tim` | 302 login | 200 | 403 | 403 | 403 |
| `/dosen/tim` | 302 login | 403 | 200 | 403 | 403 |
| `/admin/lomba` | 302 login | 403 | 403 | 200 | 200 |
| `/admin/agenda` | 302 login | 403 | 403 | 200 | 200 |
| `/admin/log` | 302 login | 403 | 403 | 200 | 200 |
| `/admin/pengaturan` | 302 login | 403 | 403 | 403 | 200 |

Selain tabel peran, uji juga **kepemilikan**: mahasiswa A tidak boleh membuka tim, berkas, atau draf mahasiswa B (harus 403 atau 404), dan dosen tidak boleh membuka tim yang bukan binaannya.

## 9. Akun demo (lokal dan demo saja)

| Role | Email | Password |
|---|---|---|
| super_admin | `superadmin@aksara.test` | diisi dari `.env` (`SEED_DEMO_PASSWORD`) |
| admin | `admin@aksara.test` | sama |
| dosen | `dosen@aksara.test` | sama |
| mahasiswa | `mahasiswa@aksara.test` | sama |

Password demo **tidak** ditulis di repositori. Seeder membacanya dari `.env`. Seeder akun demo tidak boleh berjalan di produksi sungguhan.

## 10. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | Mahasiswa mendapat CRU terbatas pada data milik sendiri (permintaan awal: hanya RU). Dosen hanya R pada lomba dan pengumuman, menunggu konfirmasi |
