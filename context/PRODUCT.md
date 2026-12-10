# PRODUCT.md: Backlog dan Daftar Halaman

## 1. Tujuan

Mahasiswa PENS menemukan informasi lomba penalaran dengan mudah, mendaftar dan mengelola tim di satu tempat, dibimbing dosen dengan riwayat yang tercatat, dan prestasi diarsipkan agar aman saat pergantian pengurus.

Indikator keberhasilan (usulan, belum disepakati dengan mitra):

1. Informasi sebuah lomba ditemukan dalam 3 klik dari halaman awal.
2. Tenggat tidak lagi terlewat karena tampil di kalender dan dashboard.
3. Data peserta, berkas, dan prestasi tersimpan terpusat.

## 2. Peran

| Peran | Siapa | Ringkas |
|---|---|---|
| `guest` | Pengunjung tanpa login | Membaca halaman publik |
| `mahasiswa` | Peserta lomba | Daftar, kelola tim, unggah berkas dan draf |
| `dosen` | Pembina lomba dan dosen kampus | Bimbing tim, review draf, verifikasi berkas tim binaan |
| `admin` | Pembina komunitas dan pengurus AKSARA | Kelola konten, akun, pendaftaran, arsip |
| `super_admin` | Tim pengembang | Akses penuh, log, pengaturan sistem |

## 3. Epic dan prioritas

Prioritas memakai MoSCoW. Tahap: **MVP** (dikerjakan penuh), **Alur dasar** (alur utama berjalan dengan data dummy, tanpa polesan), **Menyusul**.

| Epic | Isi | Prioritas | Tahap | Target |
|---|---|---|---|---|
| E0 Fondasi | Auth, RBAC, design system, dashboard per peran | Must | MVP | Minggu 1 |
| E1 Informasi lomba | Katalog, detail, kalender, pengumuman, CRUD admin, landing | Must | MVP | Minggu 1 sampai 2 |
| E2 Pendaftaran dan tim | Tim, pendaftaran, berkas, verifikasi, rekap | Should | MVP untuk tim dan pendaftaran, alur dasar untuk verifikasi dan rekap | Minggu 2 |
| E3 Pembinaan | Jadwal bimbingan, draf berversi, umpan balik | Should | Alur dasar | Minggu 3 |
| E4 Arsip prestasi | Skema sejak awal, input dan tampilan menyusul | Could | Skema MVP, UI menyusul | Skema minggu 1 |
| E5 Notifikasi dan SSO kampus | Pengingat WhatsApp atau email, login akun kampus | Won't (sekarang) | Menyusul | Setelah demo |

## 4. Daftar halaman

Nama route mengikuti pola `peran.modul.aksi`, misalnya `admin.lomba.index`.

### Publik (guest)

| Halaman | Route | Isi | Tahap |
|---|---|---|---|
| Landing | `beranda` | Hero, ringkasan 6 bidang, tenggat terdekat, pengumuman terbaru, tentang AKSARA | MVP |
| Katalog lomba | `lomba.index` | Kartu per bidang, filter bidang, status, jenjang, pencarian | MVP |
| Detail lomba | `lomba.show` | Deskripsi, syarat, tahapan dan timeline, panduan, link resmi, tombol daftar | MVP |
| Kalender | `kalender` | Tampilan bulan dengan tenggat dan tahapan | MVP |
| Pengumuman | `pengumuman.index`, `pengumuman.show` | Daftar dan detail | MVP |
| Login | `login` | Form login | MVP |
| Permintaan akun | `register` | Form permintaan akun, menunggu persetujuan admin | MVP |
| Arsip prestasi | `prestasi.index` | Galeri prestasi per bidang dan tahun | Menyusul |

### Mahasiswa

| Halaman | Route | Isi | Tahap |
|---|---|---|---|
| Dashboard | `mahasiswa.dashboard` | Lomba diikuti, tenggat, status pendaftaran, jadwal bimbingan | MVP |
| Tim saya | `mahasiswa.tim.*` | Daftar tim, buat tim, detail, undang anggota | MVP |
| Pendaftaran | `mahasiswa.pendaftaran.*` | Form daftar, unggah berkas, status verifikasi | MVP |
| Bimbingan | `mahasiswa.bimbingan.*` | Jadwal, unggah draf, riwayat umpan balik | Alur dasar |
| Profil | `profil.*` | Data diri, ganti password | MVP |

### Dosen

| Halaman | Route | Isi | Tahap |
|---|---|---|---|
| Dashboard | `dosen.dashboard` | Tim binaan, draf menunggu review, jadwal | MVP |
| Tim binaan | `dosen.tim.index` | Daftar per bidang, progres | MVP |
| Detail tim binaan | `dosen.tim.show` | Anggota, draf berversi, riwayat bimbingan | Alur dasar |
| Review draf | `dosen.draf.*` | Lihat versi, beri umpan balik, ubah status | Alur dasar |
| Jadwal bimbingan | `dosen.bimbingan.*` | Buat dan ubah jadwal | Alur dasar |
| Verifikasi berkas | `dosen.pendaftaran.*` | Periksa berkas tim binaan | Alur dasar |
| Profil | `profil.*` | Data diri | MVP |

### Admin dan Super Admin

| Halaman | Route | Isi | Tahap |
|---|---|---|---|
| Dashboard | `admin.dashboard` | Statistik peserta, pendaftaran menunggu, tenggat dekat | MVP |
| Kelola bidang dan lomba | `admin.bidang.*`, `admin.lomba.*` | CRUD bidang (termasuk warna), lomba, tahapan | MVP |
| Kelola pengumuman | `admin.pengumuman.*` | CRUD, jadwal terbit, sematkan | MVP |
| Kelola pengguna | `admin.pengguna.*` | Setujui akun, ubah peran, nonaktifkan | MVP |
| Pendaftaran dan verifikasi | `admin.pendaftaran.*` | Verifikasi berkas, rekap, ekspor, tetapkan dosen pembimbing | Alur dasar |
| Kelola prestasi | `admin.prestasi.*` | Input dan arsip prestasi | Menyusul |
| Log aktivitas (Super Admin) | `admin.log.index` | Daftar aksi penting | MVP |
| Pengaturan sistem (Super Admin) | `admin.pengaturan.*` | Peran dan konfigurasi | Menyusul |

## 5. User story

Format: **Sebagai** [peran], **saya ingin** [aksi], **agar** [manfaat]. Setiap story punya kriteria penerimaan (KP). Akses per peran mengikuti `RBAC.md`.

### E0 Fondasi

| ID | Story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| US-001 | Sebagai pengguna, saya ingin login dan logout agar dapat memakai fitur sesuai peran | KP1: login dengan email dan password. KP2: akun berstatus `menunggu` atau `nonaktif` ditolak dengan pesan jelas. KP3: setelah login diarahkan ke dashboard sesuai peran. KP4: login dibatasi laju | Must |
| US-002 | Sebagai calon pengguna, saya ingin meminta akun agar bisa diverifikasi admin | KP1: form nama, email, NIM atau NIP, peran diminta (mahasiswa atau dosen), password. KP2: akun tersimpan berstatus `menunggu`. KP3: peran sebenarnya tidak pernah diambil dari form | Must |
| US-003 | Sebagai admin, saya ingin menyetujui atau menolak permintaan akun agar hanya pengguna sah yang masuk | KP1: daftar permintaan menunggu. KP2: setujui menetapkan peran dan status `aktif`. KP3: aksi tercatat di log | Must |
| US-004 | Sebagai pengguna, saya ingin dashboard sesuai peran agar langsung melihat hal penting | KP1: isi dashboard mengikuti `PRODUCT.md` bagian halaman. KP2: peran lain mendapat 403 | Must |
| US-005 | Sebagai pengguna, saya ingin mengubah profil dan password agar data saya akurat | KP1: hanya data milik sendiri. KP2: ganti password meminta password lama | Must |
| US-006 | Sebagai super admin, saya ingin mengubah peran dan melihat log agar sistem terkendali | KP1: admin tidak dapat menetapkan atau mengubah `super_admin`. KP2: log memuat pelaku, aksi, waktu | Should |

### E1 Informasi lomba

| ID | Story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| US-010 | Sebagai pengunjung, saya ingin landing page agar memahami portal dan melihat lomba terdekat | KP1: tanpa login. KP2: menampilkan 6 bidang dengan warna masing-masing. KP3: tenggat terdekat dan pengumuman terbaru tampil | Must |
| US-011 | Sebagai pengunjung, saya ingin katalog lomba dengan filter agar mudah menemukan lomba | KP1: filter bidang, status, jenjang, dan kata kunci. KP2: hanya lomba berstatus `dibuka`, `ditutup`, `selesai` yang tampil publik (bukan `draf`). KP3: paginasi | Must |
| US-012 | Sebagai pengunjung, saya ingin detail lomba agar tahu syarat dan tahapan | KP1: deskripsi, syarat, panduan, link resmi, tahapan terurut. KP2: tombol daftar mengarah ke login bila belum login | Must |
| US-013 | Sebagai pengunjung, saya ingin kalender tenggat agar tidak terlewat | KP1: tampilan bulan. KP2: tahapan bertanda tenggat disorot. KP3: warna mengikuti bidang | Must |
| US-014 | Sebagai pengunjung, saya ingin membaca pengumuman agar mendapat kabar terbaru | KP1: hanya pengumuman yang sudah terbit. KP2: yang disematkan tampil teratas | Must |
| US-015 | Sebagai admin, saya ingin mengelola bidang, lomba, dan tahapan agar informasi selalu terbaru tanpa developer | KP1: CRUD lengkap dengan validasi. KP2: warna bidang berupa hex valid. KP3: lomba `draf` tidak tampil publik | Must |
| US-016 | Sebagai admin, saya ingin mengelola pengumuman agar informasi dapat dijadwalkan | KP1: CRUD. KP2: tanggal terbit di masa depan belum tampil. KP3: dapat disematkan | Must |

### E2 Pendaftaran dan tim

| ID | Story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| US-020 | Sebagai mahasiswa, saya ingin membuat tim agar dapat mendaftar lomba | KP1: pembuat otomatis menjadi ketua. KP2: nama tim unik per bidang. KP3: batas jumlah anggota mengikuti `config/aksara.php` | Must |
| US-021 | Sebagai ketua tim, saya ingin mengundang anggota agar tim lengkap | KP1: undang berdasarkan email atau NIM mahasiswa aktif. KP2: undangan `menunggu`, anggota dapat menerima atau menolak. KP3: satu mahasiswa tidak dapat diundang dua kali di tim yang sama | Must |
| US-022 | Sebagai ketua tim, saya ingin mendaftarkan tim ke lomba agar pendaftaran tercatat | KP1: hanya lomba berstatus `dibuka`. KP2: satu tim satu pendaftaran per lomba. KP3: status awal `draf`, menjadi `diajukan` setelah berkas wajib lengkap | Must |
| US-023 | Sebagai ketua tim, saya ingin mengunggah berkas agar syarat terpenuhi | KP1: tipe dan ukuran mengikuti aturan di `QA_SECURITY.md`. KP2: berkas tersimpan di disk privat. KP3: hanya anggota tim, dosen pembimbing, dan admin yang dapat mengunduh | Must |
| US-024 | Sebagai anggota tim, saya ingin memantau status pendaftaran agar tahu perkembangannya | KP1: status dan catatan penolakan tampil. KP2: perubahan status tercatat dengan waktu dan pelaku | Must |
| US-025 | Sebagai admin atau dosen pembimbing, saya ingin memverifikasi berkas agar data valid | KP1: setujui atau tolak, penolakan wajib beralasan. KP2: dosen hanya dapat memverifikasi tim binaannya. KP3: tercatat di log | Should |
| US-026 | Sebagai admin, saya ingin rekap peserta dan ekspor agar tidak perlu rekap manual | KP1: filter per lomba dan status. KP2: ekspor CSV | Should |
| US-027 | Sebagai admin, saya ingin menetapkan dosen pembimbing tim agar bimbingan terarah | KP1: hanya pengguna berperan `dosen`. KP2: tersimpan di `tim.dosen_pembimbing_id` | Should |

### E3 Pembinaan

| ID | Story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| US-030 | Sebagai dosen, saya ingin melihat tim binaan per bidang agar bimbingan merata | KP1: hanya tim yang `dosen_pembimbing_id` miliknya. KP2: filter bidang | Should |
| US-031 | Sebagai dosen, saya ingin menjadwalkan bimbingan agar tim mengetahui waktunya | KP1: tanggal, tipe online atau offline, lokasi atau tautan. KP2: tim melihat jadwal di dashboard | Should |
| US-032 | Sebagai mahasiswa, saya ingin mengunggah draf karya agar dapat ditinjau dosen | KP1: nomor versi naik otomatis per tim. KP2: draf lama tidak ditimpa. KP3: hanya anggota tim | Should |
| US-033 | Sebagai dosen, saya ingin memberi umpan balik pada draf agar riwayat revisi tercatat | KP1: umpan balik terkait satu versi draf. KP2: status `revisi` atau `disetujui`. KP3: umpan balik tidak dapat dihapus | Should |

### E4 dan E5

| ID | Story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| US-040 | Sebagai admin, saya ingin mencatat prestasi agar tersimpan permanen | KP1: terkait lomba, tim (opsional), peringkat, tahun, bukti. KP2: tidak ikut terhapus saat pergantian pengurus (soft delete, tanpa hard delete) | Could |
| US-041 | Sebagai pengunjung, saya ingin melihat arsip prestasi agar terinspirasi | KP1: hanya prestasi bertanda `ditampilkan`. KP2: filter bidang dan tahun | Could |
| US-050 | Notifikasi WhatsApp atau email untuk tenggat | Tidak dikerjakan sekarang. Siapkan event, tanpa implementasi | Won't |
| US-051 | Login memakai akun kampus (SSO) | Tidak dikerjakan sekarang. Lapisan auth jangan menutup kemungkinan ini | Won't |

## 6. Data dummy demo

Seeder menyediakan: 6 bidang lomba, 2 sampai 3 lomba per bidang dengan tahapan, 5 pengumuman, akun demo untuk tiap peran (kredensial hanya untuk lingkungan lokal dan demo, dicatat di `DATABASE.md`), 4 tim contoh dengan pendaftaran berbagai status, dan beberapa draf beserta umpan balik.

## 7. Di luar lingkup

Aplikasi native, pembayaran, chat internal, integrasi API resmi Kemendiktisaintek, notifikasi WhatsApp, dan SSO kampus.
