# QA_SECURITY.md: Definisi Selesai, Uji, dan Keamanan

## 1. Definisi selesai (per fitur)

Sebuah fitur **belum selesai** sebelum seluruh butir ini terpenuhi.

| # | Butir | Cara memastikan |
|---|---|---|
| 1 | Kriteria penerimaan di `PRODUCT.md` terpenuhi | Uji manual dan test otomatis |
| 2 | Validasi lewat Form Request, pesan dalam Bahasa Indonesia | Test validasi |
| 3 | Otorisasi lewat Policy dan middleware role | Test akses per peran dan kepemilikan |
| 4 | Test otomatis lulus (`sail artisan test`) | CI hijau |
| 5 | Gaya kode lulus Pint | CI hijau |
| 6 | Checklist keamanan (bagian 3) lulus | Ditandai di pull request |
| 7 | Tampil benar di HP (360 px) dan desktop | Periksa di peramban |
| 8 | Keadaan kosong, galat, dan memuat ditangani | Periksa manual |
| 9 | Data dummy fitur tersedia di seeder | `migrate:fresh --seed` berjalan bersih |
| 10 | Dokumen terkait diperbarui bila ada keputusan baru | Tinjauan pull request |

## 2. Strategi uji

| Jenis | Cakupan | Alat |
|---|---|---|
| Feature test akses | Setiap route area terautentikasi, setiap peran (tabel di `RBAC.md` bagian 8) | Pest |
| Feature test kepemilikan | Pengguna A tidak dapat mengakses data pengguna B | Pest |
| Feature test alur | Permintaan akun, persetujuan, buat tim, daftar, unggah berkas, verifikasi, draf, umpan balik | Pest |
| Test validasi | Setiap Form Request: data valid dan setiap aturan gagal | Pest |
| Unit test | Aturan bisnis di Service (batas anggota, status pendaftaran, versi draf) | Pest |
| Uji manual HP | Alur utama tiap peran di layar sempit | Peramban |

Aturan: bug yang ditemukan **ditulis dulu sebagai test yang gagal**, baru diperbaiki.

### Skenario wajib (minimal)

1. Akun `menunggu` dan `nonaktif` tidak dapat login.
2. Mahasiswa tidak dapat membuka `/admin/*` dan `/dosen/*` (403).
3. Mahasiswa tidak dapat membuka tim, berkas, atau draf milik tim lain.
4. Dosen tidak dapat memverifikasi pendaftaran tim yang bukan binaannya.
5. Admin tidak dapat membuat atau mengubah akun `super_admin`.
6. Form permintaan akun tidak dapat menetapkan role (kirim `role=admin` pada request harus diabaikan).
7. Satu tim tidak dapat mendaftar dua kali ke lomba yang sama.
8. Pendaftaran `terverifikasi` tidak dapat diubah oleh mahasiswa.
9. Umpan balik tidak dapat dihapus oleh peran mana pun.
10. Berkas tidak dapat diunduh oleh pengguna di luar tim, dosen pembimbing, dan admin.
11. Lomba `draf` dan pengumuman belum terbit tidak tampil di halaman publik.
12. Unggah berkas berekstensi atau bertipe terlarang ditolak.

## 3. Checklist keamanan (per fitur)

| Risiko | Pencegahan yang diperiksa |
|---|---|
| **SQL injection** | Hanya Eloquent atau query builder berparameter. Tidak ada `DB::raw` atau interpolasi string dari input |
| **XSS** | Output memakai `{{ }}` (escape otomatis). `{!! !!}` hanya untuk konten yang sudah disanitasi |
| **CSRF** | `@csrf` di setiap form tulis, tanpa pengecualian di `VerifyCsrfToken` |
| **Akses antar peran (IDOR)** | Setiap aksi memanggil `authorize()`. Route model binding tidak menjadi satu-satunya penjaga |
| **Eskalasi peran** | Peran hanya diatur admin atau super admin. Form tidak menerima field peran. Gunakan `$fillable` ketat, bukan `$guarded = []` |
| **Mass assignment** | `$fillable` eksplisit, input lewat `validated()`, bukan `all()` |
| **Unggah berkas** | Lihat bagian 4 |
| **Brute force** | Login dibatasi laju (lihat bagian 5) |
| **Sesi** | Regenerasi sesi saat login, cookie `secure` dan `httponly` di produksi, `SameSite=Lax` |
| **Kata sandi** | Hash bawaan Laravel (bcrypt atau argon). Minimal 8 karakter. Ganti password meminta password lama |
| **Rahasia** | `.env` tidak masuk Git. Password database berbeda di tiap lingkungan |
| **Kebocoran informasi** | `APP_DEBUG=false` di luar lokal. Pesan galat tidak memuat detail internal |
| **Enumerasi akun** | Pesan login gagal tidak membedakan email tidak ada dan password salah |
| **Header keamanan** | `X-Content-Type-Options`, `X-Frame-Options` atau CSP `frame-ancestors`, `Referrer-Policy` |
| **Dependensi** | `composer audit` dan `npm audit` bersih dari kerentanan tinggi sebelum demo |
| **Log** | Aksi penting tercatat di `audit_logs`. Password dan token tidak pernah masuk log |

## 4. Aturan unggah berkas

Nilai diatur di `config/aksara.php`. Usulan awal, sesuaikan dengan kebutuhan lomba:

| Aturan | Nilai |
|---|---|
| Tipe yang diizinkan | `pdf`, `doc`, `docx`, `jpg`, `jpeg`, `png` (zip hanya bila diminta lomba) |
| Validasi | Berdasarkan MIME hasil deteksi server **dan** ekstensi, bukan header kiriman klien |
| Ukuran maksimum | 10 MB per berkas (Usulan) |
| Nama di server | UUID acak, tanpa nama asli |
| Lokasi | Disk privat, di luar `public/` |
| Akses | Hanya lewat route unduh yang memanggil Policy |
| Header unduhan | `Content-Disposition: attachment`, `X-Content-Type-Options: nosniff` |
| Jumlah | Dibatasi per jenis berkas per pendaftaran |

## 5. Pembatasan laju (rate limit)

| Endpoint | Batas (Usulan) |
|---|---|
| Login | 5 percobaan per menit per kombinasi email dan IP |
| Permintaan akun | 5 per jam per IP |
| Unggah berkas | 20 per menit per pengguna |
| Umum terautentikasi | 120 per menit per pengguna |

## 6. Format laporan bug

| Kolom | Isi |
|---|---|
| ID | `BUG-001` |
| Judul | Satu kalimat |
| Keparahan | Kritis (akses salah, data bocor atau hilang), Tinggi (alur utama gagal), Sedang (fitur sekunder gagal), Rendah (tampilan atau teks) |
| Langkah | Urutan langkah, peran yang dipakai |
| Hasil diharapkan | |
| Hasil aktual | |
| Bukti | Tangkapan layar atau log |
| Test penjaga | Nama test yang ditambahkan |
| Status | Baru, Diperbaiki, Diverifikasi |

Bug keparahan **Kritis** menghentikan rilis demo sampai diperbaiki.

## 7. Templat tinjauan pull request

1. Fitur dan kriteria penerimaan (ID story): ...
2. Perubahan skema? Migrasi diuji dengan `migrate:fresh --seed`: ya atau tidak
3. Test baru: ...
4. Checklist keamanan butir yang relevan: ...
5. Dokumen yang diperbarui: ...
6. Tangkapan layar HP dan desktop (bila ada perubahan tampilan): ...

## 8. Checklist sebelum demo

| # | Butir |
|---|---|
| 1 | `migrate:fresh --seed` berjalan bersih di lingkungan demo |
| 2 | Seluruh test hijau di CI |
| 3 | Tidak ada bug Kritis atau Tinggi terbuka |
| 4 | `APP_DEBUG=false`, `APP_ENV=production` (atau demo), `APP_KEY` terisi |
| 5 | `.env` demo berbeda dari lokal, password database kuat |
| 6 | HTTPS aktif bila diakses publik |
| 7 | Backup database terbaru tersedia dan prosedur pemulihan sudah dicoba |
| 8 | Akun demo tiap peran berfungsi |
| 9 | Alur utama berjalan dari awal sampai akhir di HP |
| 10 | Port database tidak terbuka ke publik |

## 9. Temuan dari prototipe lama (PrestasiIn)

Jangan mengulang kesalahan berikut:

1. Query dibangun dari string input (`INSERT ... VALUES ('$name', ...)`), rentan SQL injection.
2. Peran diambil dari input form saat registrasi, siapa pun dapat mendaftar sebagai admin.
3. Login palsu yang menerima email dan password apa saja.
4. Kredensial database dan sesi bawaan ditulis langsung di kode.
5. Dokumentasi menyatakan selesai 100% padahal otentikasi belum nyata. Status selesai hanya berlaku bila definisi di bagian 1 terpenuhi.
