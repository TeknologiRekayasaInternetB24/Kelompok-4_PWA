# Fitur Portal AKSARA

Penjelasan setiap fitur: siapa yang memakai, aturan yang berlaku, dan letak kodenya. Istilah dijelaskan di [README konteks](README.md#3-istilah), susunan lapisan di [ARCHITECTURE.md](ARCHITECTURE.md).

Path Service relatif terhadap `app/Services/`, view terhadap `resources/views/`, dan test terhadap `tests/Feature/`.

## 1. Alur utama

```mermaid
flowchart TD
    A[Mahasiswa minta akun dan unggah KTM] --> B{Admin memeriksa}
    B -->|Ditolak| X[Akun nonaktif]
    B -->|Disetujui| C[Mahasiswa membuat tim, menjadi ketua]
    C --> D[Undang anggota]
    D --> E[Admin menetapkan dosen pembimbing]
    C --> G[Ketua membuat pendaftaran lomba]
    E --> F[Anggota unggah draf, dosen memberi umpan balik]
    G --> H[Unggah berkas wajib, lalu ajukan]
    H --> I{Admin atau dosen pembimbing memverifikasi}
    I -->|Ditolak dengan alasan| H
    I -->|Disetujui| J[Terverifikasi]
```

Bimbingan dan pendaftaran berjalan terpisah. Tim bisa mengajukan pendaftaran walaupun drafnya belum disetujui atau pembimbingnya belum ada.

## 2. Ringkasan

| Fitur | Pengunjung | Mahasiswa | Dosen | Admin | Super Admin |
|---|:-:|:-:|:-:|:-:|:-:|
| Beranda, katalog, kalender, pengumuman | Baca | Baca | Baca | Kelola | Kelola |
| Minta akun, reset password | Ya | | | | |
| Profil, foto, ganti password | | Ya | Ya | Ya | Ya |
| Tim dan undangan | | Tim sendiri | Baca tim binaan | Baca semua | Baca semua |
| Pendaftaran dan berkas | | Tim sendiri | Verifikasi tim binaan | Verifikasi semua | Verifikasi semua |
| Draf dan umpan balik | | Unggah | Beri umpan balik | Baca | Baca |
| Jadwal bimbingan | | Baca | Buat dan ubah | Baca | Baca |
| Kelola pengguna | | | | Ya, kecuali akun Super Admin | Ya |
| Log aktivitas | | | | Ya | Ya |
| Pengaturan, hapus akun | | | | | Ya |

## 3. Halaman publik

### Beranda (`/`)

Memuat perkenalan AKSARA, enam bidang lomba, cara ikut, timeline lomba setahun, Panggung Juara, info dana kompetisi, pengumuman, dan FAQ.

- Setiap bidang menampilkan maskot, logo, dan jalur keikutsertaan. Datanya dari `config/aksara.php` bagian `maskot` dan `jalur_bidang`.
- Jalur hanya keterangan di beranda dan tidak mengubah proses pendaftaran di portal.
- Dosen pembina tiap bidang diisi di `config/aksara.php` bagian `dosen_pembina` dan tampil di panel bidangnya.
- Menu Katalog dan Jadwal di header menuju bagian `#lomba` dan `#timeline`. Halaman lengkapnya dibuka lewat tombol di bagian itu.
- Panggung Juara menampilkan foto atau video prestasi yang ditandai tampil, disaring per bidang. Prestasi tanpa media memakai maskot bidangnya.
- Hero dapat menampilkan Aksa 3D dari Spline. URL scene diisi di `AKSARA_HERO_SCENE` (`config/aksara.php` bagian `hero`). Bila kosong, layar di bawah 768 px, `prefers-reduced-motion` aktif, atau koneksi lambat, hero memakai Aksa 2D. Runtime Spline diimpor dinamis hanya saat hero terlihat.
- **Kode:** `Publik\BerandaController`, `publik/beranda.blade.php`, `components/timeline-bulan`, `components/galeri-juara`, `components/hero-3d`, `resources/js/galeri-juara.js`, `resources/js/hero-3d.js`
- **Test:** `PublikTest.php`, `Hero3dTest.php`

### Katalog dan detail lomba (`/lomba`)

- Filter berdasarkan bidang, status, jenjang, dan kata kunci.
- Lomba berstatus `draf` tidak tampil. Membuka alamatnya langsung menghasilkan 404.
- Tombol daftar muncul untuk mahasiswa saat lomba `dibuka`. Pengunjung diarahkan login.
- **Kode:** `Publik\LombaController`, `LombaService`, `publik/lomba/`
- **Test:** `PublikTest.php`

### Kalender (`/kalender`)

- Agenda AKSARA di luar tahapan lomba (sosialisasi, Liga Mawapres, bantuan kompetisi) dikelola admin di `/admin/agenda`. Boleh bertanggal pasti atau hanya bulan. Yang belum punya keduanya hanya tampil di halaman admin. Bulan tanpa jadwal bertuliskan "Menyusul".
- Menampilkan agenda terdekat, 12 kalender mini dalam setahun, dan daftar agenda bulan yang dipilih (`?bulan=2026-12`).
- Tenggat ditandai pada tanggal mulainya saja. Tahapan biasa ditandai sepanjang rentangnya.
- **Kode:** `Publik\KalenderController`, `KalenderService`, `publik/kalender.blade.php`
- **Test:** `PublikTest.php`

### Pengumuman (`/#pengumuman`)

- Tampil di beranda, tidak punya halaman sendiri. Alamat lama `/pengumuman` dialihkan ke sana.
- Yang disematkan tampil paling atas. Pengumuman dengan tanggal terbit di masa depan belum tampil.
- **Kode:** `Publik\PengumumanController`, `PengumumanService`
- **Test:** `PublikTest.php`

## 4. Akun

### Minta akun dan persetujuan

1. Calon pengguna mengisi nama, email, NIM atau NIP, peran yang diminta, dan password. Mahasiswa juga melampirkan KTM (JPG, PNG, atau PDF, maksimal 2 MB).
2. Akun tersimpan dengan status `menunggu` dan tanpa peran, sehingga belum bisa login.
3. Admin memeriksa data dan KTM, lalu menyetujui atau menolak. Peran yang ditetapkan boleh berbeda dari yang diminta.

Super Admin bisa menutup permintaan akun atau mematikan kewajiban KTM lewat Pengaturan.

- **Kode:** `Auth\RegisterController`, `Auth\RegisterRequest`, `AuthService::requestAccount()`, `PenggunaService::approve()` dan `reject()`
- **Test:** `AuthTest.php`, `KtmRegistrasiTest.php`, `AdminTest.php`

### Login dan reset password

- Login dibatasi 5 percobaan gagal per menit untuk kombinasi email dan IP yang sama.
- Setelah login, `/dashboard` mengarahkan pengguna ke beranda sesuai perannya.
- Form lupa password selalu memberi pesan yang sama, terdaftar atau tidak, agar email pengguna tidak bisa ditebak.
- **Kode:** `Auth\LoginController`, `Auth\PasswordResetController`, `AuthService`
- **Test:** `AuthTest.php`, `ResetPasswordTest.php`

### Profil dan foto (`/profil`)

- Pengguna mengubah data diri, password, dan foto. Program studi dan angkatan tampil di beranda mahasiswa.
- Tanpa foto, yang tampil adalah inisial nama.
- **Kode:** `ProfilController`, `FotoProfilController`, `components/avatar.blade.php`
- **Test:** `FotoProfilTest.php`, `AuthTest.php`

## 5. Mahasiswa

### Beranda mahasiswa (`/mahasiswa`)

Memuat sapaan Aksa, teks berjalan berisi tenggat terdekat, timeline lomba 12 bulan, dan empat angka status. Tombol "Lihat semua status" membuka rincian tim, pendaftaran, dan bimbingan.

- **Kode:** `DashboardService::mahasiswa()`, `KalenderService::duaBelasBulan()`, `mahasiswa/dashboard.blade.php`
- **Test:** `BerandaMahasiswaTest.php`, `NavigasiPortalTest.php`

### Tim dan undangan (`/mahasiswa/tim`)

- Pembuat tim otomatis menjadi ketua. Nama tim unik dalam satu bidang.
- Hanya ketua yang mengundang, memakai email atau NIM mahasiswa yang sudah aktif.
- Batasnya 5 orang termasuk ketua. Undangan yang belum dijawab ikut dihitung.
- Undangan yang pernah ditolak bisa dikirim lagi.
- **Kode:** `Mahasiswa\TimController`, `Mahasiswa\AnggotaTimController`, `TimService`, `TimPolicy`
- **Test:** `TimTest.php`

### Pendaftaran dan berkas (`/mahasiswa/pendaftaran`)

```mermaid
stateDiagram-v2
    [*] --> draf
    draf --> diajukan: ketua mengajukan, berkas wajib lengkap
    diajukan --> terverifikasi: disetujui
    diajukan --> ditolak: ditolak, alasan wajib
    ditolak --> diajukan: diperbaiki lalu diajukan lagi
    terverifikasi --> [*]
```

- Hanya ketua yang mendaftar, mengunggah berkas, dan mengajukan. Anggota bisa melihat dan mengunduh.
- Lomba harus `dibuka` dan satu bidang dengan tim. Satu tim hanya bisa mendaftar sekali di lomba yang sama.
- Berkas wajib: proposal dan KTM gabungan. Format PDF, DOC, DOCX, JPG, atau PNG, maksimal 10 MB.
- Unggahan baru dengan jenis yang sama menggantikan yang lama.
- Berkas hanya bisa diubah saat status `draf` atau `ditolak`.
- **Kode:** `Mahasiswa\PendaftaranController`, `Mahasiswa\BerkasController`, `PendaftaranService`, `PendaftaranPolicy`
- **Test:** `PendaftaranTest.php`

### Bimbingan dan draf (`/mahasiswa/bimbingan`)

- Semua anggota yang sudah menerima undangan bisa mengunggah draf (PDF, DOC, atau DOCX, maksimal 10 MB).
- Nomor versi naik otomatis dan versi lama selalu disimpan.
- **Kode:** `Mahasiswa\BimbinganController`, `PembinaanService::uploadDraf()`
- **Test:** `PembinaanTest.php`

## 6. Dosen

Dosen hanya melihat tim yang ditetapkan admin sebagai binaannya.

| Halaman | Yang bisa dilakukan | Kode |
|---|---|---|
| `/dosen` | Melihat draf dan berkas yang menunggu, tim binaan, jadwal mendatang | `DashboardService::dosen()` |
| `/dosen/tim` | Melihat anggota, draf, dan riwayat bimbingan | `Dosen\TimController` |
| `/dosen/draf` | Mengunduh draf dan memberi umpan balik `revisi` atau `disetujui` | `Dosen\DrafController`, `PembinaanService::giveFeedback()` |
| `/dosen/bimbingan` | Membuat dan mengubah jadwal online atau offline | `Dosen\BimbinganController` |
| `/dosen/pendaftaran` | Memverifikasi berkas tim binaan | `Dosen\PendaftaranController`, `PendaftaranService::verify()` |

Umpan balik tidak bisa diubah atau dihapus siapa pun, termasuk Super Admin, supaya riwayat revisi utuh.

**Test:** `PembinaanTest.php`, `PendaftaranTest.php`

## 7. Admin

| Halaman | Fungsi dan aturan | Kode |
|---|---|---|
| `/admin` | Statistik, akun dan pendaftaran yang menunggu, tenggat dekat | `DashboardService::admin()` |
| `/admin/bidang` | CRUD bidang, beserta lomba, agenda AKSARA, dan dosen pembinanya. Tidak bisa dihapus selama dipakai lomba, tim, prestasi, atau agenda | `BidangLombaService` |
| `/admin/agenda` | CRUD agenda AKSARA per bulan, ditampilkan bersama jadwal lomba. Agenda boleh bertanggal, hanya bulan, atau menyusul | `AgendaService` |
| `/admin/lomba` | Dibuka lewat Bidang Lomba. CRUD lomba per bidang dan kategori resmi, beserta tahapannya. Lomba yang punya pendaftaran tidak bisa dihapus | `LombaService` |
| `/admin/pengumuman` | CRUD, jadwal terbit, sematkan | `PengumumanService` |
| `/admin/prestasi` | CRUD juara per bidang dan kategori resmi (`config/aksara.php` bagian `kategori_lomba`), dengan foto atau video. Ukuran diatur di `config/aksara.php` bagian `juara`, tetapi batas unggah PHP tetap berlaku | `PrestasiService` |
| `/admin/pendaftaran` | Filter, verifikasi, ekspor CSV sesuai filter | `PendaftaranService` |
| `/admin/tim` | Melihat tim dan menetapkan dosen pembimbing | `TimService::assignPembimbing()` |
| `/admin/pengguna` | Setujui, tolak, ubah data, peran, dan status akun | `PenggunaService` |
| `/admin/log` | Riwayat aksi penting, bisa difilter | `AuditService` |

Admin biasa tidak bisa mengubah akun Super Admin atau menetapkan peran itu.

**Test:** `AdminTest.php`, `AksesPeranTest.php`, `PendaftaranTest.php`, `PrestasiTest.php`

## 8. Super Admin

### Pengaturan sistem (`/admin/pengaturan`)

| Grup | Yang diatur |
|---|---|
| Akun | Buka atau tutup permintaan akun, kewajiban KTM |
| Keamanan | Panjang password, batas login dan reset, masa tautan reset, lama sesi |
| Privasi | Foto profil, nama penulis pengumuman, masa simpan log |
| Tim dan berkas | Maksimal anggota tim, ukuran berkas |

Ada dua tindakan darurat: mengeluarkan semua pengguna lain dari sesi login, dan membersihkan log lama. Log lama juga dibersihkan setiap hari selama scheduler berjalan (`php artisan schedule:work`).

- **Kode:** `Admin\PengaturanController`, `PengaturanService`
- **Test:** `PengaturanTest.php`

### Hapus dan pulihkan akun

- Alasan wajib dipilih dan email akun harus diketik ulang.
- Ditolak bila akun masih mengetuai atau membimbing tim aktif, milik sendiri, atau satu-satunya Super Admin.
- Akun dihapus lunak, jadi riwayatnya utuh dan bisa dipulihkan lewat filter "terhapus". Foto dan KTM dihapus permanen demi privasi.
- **Kode:** `PenggunaService::hapus()` dan `pulihkan()`, `AlasanHapusAkun`
- **Test:** `HapusAkunTest.php`

## 9. Keterbatasan yang diketahui

| Keterbatasan | Akibat |
|---|---|
| Belum ada manifest dan service worker | Portal belum bisa dipasang sebagai PWA atau dibuka offline |
| Belum ada cara mengganti ketua atau membubarkan tim | Ketua tim aktif tidak bisa dihapus akunnya, walaupun pesan di layar menyarankan dua langkah itu |
| Verifikasi tidak bisa dibatalkan lewat aplikasi | Pendaftaran yang telanjur disetujui harus diperbaiki di database |
| Tidak ada notifikasi undangan, jadwal, atau hasil verifikasi | Pengguna harus membuka portal. Email hanya dipakai untuk reset password |
| Dana kompetisi baru berupa informasi | Belum ada form atau tabelnya |
