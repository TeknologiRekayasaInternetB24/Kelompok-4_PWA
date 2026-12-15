# Konteks Proyek AKSARA

Dokumen pintu masuk untuk developer. Isinya menjelaskan mengapa portal ini ada, apa yang sudah diputuskan, dan sejauh mana pengerjaannya. Cara instalasi ada di [README utama](../README.md).

Diperbarui 13 Desember 2026, dicocokkan dengan kode.

## 1. Masalah dan solusi

| Masalah mitra | Jawaban portal |
|---|---|
| Info lomba tersebar di WhatsApp dan Instagram | Katalog, kalender, dan pengumuman yang bisa dibaca tanpa login |
| Pendaftaran dan berkas dikelola manual | Tim, pendaftaran, unggah berkas, verifikasi, dan ekspor rekap CSV |
| Pembinaan tidak punya riwayat | Jadwal bimbingan, draf berversi, dan umpan balik yang tidak bisa dihapus |
| Data hilang saat pengurus berganti | Penyimpanan terpusat, hapus lunak, dan log aktivitas |

Mitra proyek adalah Komunitas Penalaran AKSARA PENS. Hasilnya berupa produk demo dengan data contoh, dikerjakan sebagai tugas kelompok.

## 2. Pengguna

| Peran | Siapa | Kebutuhan utama |
|---|---|---|
| Pengunjung | Siapa saja, tanpa login | Mencari info lomba dan tenggat |
| `mahasiswa` | Peserta lomba | Membentuk tim, mendaftar, mengunggah berkas dan draf |
| `dosen` | Pembimbing | Meninjau draf, membuat jadwal, memverifikasi tim binaannya |
| `admin` | Pembina dan pengurus AKSARA | Mengelola konten, akun, tim, dan verifikasi |
| `super_admin` | Tim pengembang | Semua hak admin, ditambah pengaturan sistem dan penghapusan akun |

Satu akun hanya punya satu peran. Peran ditetapkan admin saat menyetujui akun, tidak pernah diambil dari form pendaftaran.

## 3. Istilah

| Istilah | Arti |
|---|---|
| Bidang | Kelompok lomba, misalnya PKM. Punya warna dan maskot sendiri |
| Lomba | Satu kompetisi dalam sebuah bidang pada tahun tertentu |
| Tahapan | Satu kegiatan dalam jadwal lomba. Bisa ditandai sebagai tenggat |
| Tim | Kelompok mahasiswa dalam satu bidang. Tim yang sama bisa mendaftar ke beberapa lomba di bidang itu |
| Tim binaan | Tim yang pembimbingnya adalah dosen tersebut |
| Pendaftaran | Keikutsertaan satu tim di satu lomba |
| Berkas | Dokumen syarat pendaftaran (proposal, KTM, surat pernyataan) |
| Draf | Versi karya yang ditinjau dosen. Terpisah dari berkas pendaftaran |
| Aksa | Maskot utama, burung hantu pembawa lampu ide |

## 4. Status pengerjaan

| Bagian | Status |
|---|---|
| Informasi lomba publik (beranda, katalog, kalender, pengumuman) | Selesai |
| Akun, persetujuan, KTM, reset password, profil | Selesai |
| Tim, undangan, pendaftaran, berkas, verifikasi, ekspor | Selesai |
| Bimbingan, draf berversi, umpan balik | Selesai |
| Pengaturan sistem, log aktivitas, hapus dan pulihkan akun | Selesai |
| Arsip prestasi | Selesai. Admin mencatat juara beserta foto atau video, tampil di Panggung Juara beranda |
| Dana kompetisi | Belum. Hanya informasi "Segera hadir" di beranda |
| PWA (manifest dan service worker) | **Belum ada di kode** |
| CI dan deploy | Belum ada. Hosting belum diputuskan |

Rincian dan keterbatasan tiap fitur ada di [FITUR.md](FITUR.md).

## 5. Keputusan penting

| Keputusan | Alasan |
|---|---|
| Monolit Laravel dengan Blade, tanpa SPA | Satu codebase yang bisa dikuasai tim kecil |
| Aturan bisnis di Service | Bisa dipakai ulang bila nanti dibuat API atau aplikasi native |
| Nama tabel dan istilah domain berbahasa Indonesia | Sama dengan bahasa yang dipakai mitra |
| Semua berkas unggahan di disk privat | KTM dan proposal adalah data pribadi |
| PostgreSQL sebagai target, SQLite untuk lokal dan test | Instalasi lokal ringan. Migrasi mendukung keduanya |
| Tema terang dan gelap | Awalnya mengikuti sistem, lalu bisa dipilih pengguna |
| Mahasiswa dan dosen memakai menu atas, admin memakai sidebar | Menu admin lebih banyak |

Riwayat keputusan desain ada di [DESIGN.md](DESIGN.md) bagian 13.

### Yang masih terbuka

| Hal | Menunggu |
|---|---|
| Warna bidang Satria Data (sementara biru `#536DFE`) | AKSARA |
| Kuning resmi: `#FFFB00` di palet atau sekitar `#F2CB10` di logo | AKSARA dan tim desain |
| Alamat tautan PKM (`AKSARA_TAUTAN_PKM` di `.env`) | AKSARA |
| Hosting: server PENS, VPS, atau PaaS | Tim dan dosen pembina |

## 6. Aturan kerja

1. Baca dokumen terkait sebelum menulis kode. Kalau belum terjawab, tanyakan ke tim.
2. Satu pull request untuk satu fitur atau perbaikan.
3. Controller tipis, aturan bisnis di Service, validasi di Form Request, hak akses di Policy.
4. Beri penanda `@fitur Nama fitur` pada kode fitur baru agar mudah dicari.
5. Jangan menyusun SQL dari input, mengambil peran dari form, atau menaruh rahasia di Git.
6. Bahasa antarmuka Indonesia. Gunakan istilah pada bagian 3 secara konsisten.
7. Catat perubahan keputusan di dokumen, bukan hanya di chat.

## 7. Daftar dokumen

| File | Isi | Kesesuaian dengan kode |
|---|---|---|
| [FITUR.md](FITUR.md) | Cara kerja fitur dan letak kodenya | Sesuai |
| [ARCHITECTURE.md](ARCHITECTURE.md) | Lapisan, alur, skema data, konvensi | Sesuai |
| [RBAC.md](RBAC.md) | Rancangan hak akses | Sebagian besar sesuai. `PrestasiPolicy` baru mengizinkan admin, belum dosen |
| [DATABASE.md](DATABASE.md) | Rincian kolom | Belum memuat tabel `pengaturan` dan kolom `users` yang ditambahkan 10 dan 11 Desember |
| [PRODUCT.md](PRODUCT.md) | User story dan kriteria penerimaan | Rencana awal. Pengaturan sistem masih tertulis "Menyusul" padahal sudah ada, dan pengumuman kini tampil di beranda |
| [DESIGN.md](DESIGN.md) | Warna, tipografi, komponen | Bagian awal adalah rancangan lama. Keputusan terbaru ada di bagian 13 |
| [QA_SECURITY.md](QA_SECURITY.md) | Definisi selesai, checklist keamanan | Berlaku. Abaikan perintah `sail` dan syarat CI |
| [DEVOPS.md](DEVOPS.md) | Rencana Docker, CI, deploy, backup | **Rencana, belum diterapkan.** Sail, CI, dan cabang `dev` belum ada. Ikuti README utama untuk instalasi |

Kalau dokumen dan kode berbeda, periksa kodenya lalu perbaiki dokumennya.

## 8. Riwayat

| Tanggal | Perubahan |
|---|---|
| 2026-11-28 | Stack, empat peran, dan PostgreSQL disepakati |
| 2026-12-13 | Dokumen dicocokkan dengan kode. Breeze dan Sail dihapus dari daftar stack karena tidak dipakai. FITUR.md ditambahkan |
