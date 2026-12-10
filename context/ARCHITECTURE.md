# ARCHITECTURE.md: Arsitektur dan Konvensi Kode

## 1. Gambaran

Aplikasi monolit Laravel. Blade merender HTML di server. Satu codebase, tanpa SPA dan tanpa API terpisah di tahap MVP.

```
Browser (HP dan desktop)
   └─ HTTPS ─> Nginx ─> PHP-FPM (Laravel) ─> PostgreSQL
                                 └─────────> Storage privat (berkas)
```

Seluruh komponen berjalan di Docker Compose (Laravel Sail untuk lokal).

Persiapan untuk aplikasi native di masa depan: logika bisnis berada di Service, bukan di Controller atau Blade, sehingga dapat dipakai ulang oleh endpoint API (Laravel Sanctum) tanpa menulis ulang.

## 2. Alur satu permintaan

```
Route ─> Middleware (auth, aktif, role) ─> Controller
                                              ├─> Form Request (validasi)
                                              ├─> Policy (otorisasi data)
                                              └─> Service (aturan bisnis) ─> Model ─> PostgreSQL
Controller ─> View (Blade) ─> Response
```

## 3. Pembagian tanggung jawab

| Lapisan | Tugas | Dilarang |
|---|---|---|
| Route | Memetakan URL ke Controller, memasang middleware | Logika apa pun |
| Controller | Menerima request, memanggil Service, mengembalikan view atau redirect | Query, aturan bisnis, HTML |
| Form Request | Validasi dan otorisasi awal input | Akses database selain pengecekan unik atau exists |
| Policy | Keputusan akses ke satu data | Mengubah data |
| Service | Aturan bisnis, transaksi, pencatatan audit | Mengembalikan HTML, membaca `request()` langsung |
| Model | Relasi, scope, cast enum | Aturan bisnis lintas model |
| Blade | Menampilkan data yang sudah disiapkan | Query, `@php` panjang, aturan bisnis |

## 4. Struktur folder

```
app/
  Enums/                    status sebagai backed enum
  Http/
    Controllers/
      Publik/               landing, katalog, kalender, pengumuman
      Mahasiswa/
      Dosen/
      Admin/
    Middleware/             EnsureAccountActive
    Requests/               satu Form Request per aksi tulis
  Models/
  Policies/
  Services/                 satu Service per modul
  Support/                  helper kecil (misalnya penyimpanan berkas)
config/aksara.php           batas anggota, aturan berkas, daftar jenis berkas
database/
  migrations/ seeders/ factories/
resources/
  css/app.css               token desain (@theme)
  views/
    layouts/ components/    layout dasar dan komponen Blade
    publik/ mahasiswa/ dosen/ admin/ auth/
routes/web.php
tests/
  Feature/                  uji akses per peran dan alur utama
  Unit/                     Service dan aturan bisnis
docs/                       dokumen konteks
```

## 5. Konvensi penamaan

| Hal | Aturan | Contoh |
|---|---|---|
| Model | Singular, istilah domain Indonesia | `Lomba`, `Tim`, `Pendaftaran`, `BidangLomba` |
| Tabel | Indonesia, `$table` eksplisit | `lomba`, `anggota_tim` |
| Controller | `{Entitas}Controller` dalam namespace peran | `Admin\LombaController` |
| Service | `{Entitas}Service` | `PendaftaranService` |
| Form Request | `{Aksi}{Entitas}Request` | `StoreLombaRequest` |
| Policy | `{Model}Policy` | `TimPolicy` |
| Route name | `peran.modul.aksi` | `admin.lomba.index` |
| View | `peran.modul.aksi` | `admin.lomba.index` |
| Enum | `{Entitas}Status` | `PendaftaranStatus` |
| Method Service | Kata kerja Inggris, objek domain | `submit(Pendaftaran $p)`, `verify(...)` |

## 6. Aturan penulisan kode

1. Controller maksimal beberapa baris per method: validasi lewat Form Request, otorisasi lewat `$this->authorize()`, panggil Service, kembalikan respons.
2. Resource controller untuk CRUD. Aksi di luar CRUD dibuat controller tersendiri atau method bernama jelas.
3. Type hint dan return type pada semua method. `declare(strict_types=1)` di file baru.
4. Tidak ada angka dan string ajaib. Batas, daftar, dan label di `config/aksara.php` atau Enum.
5. Pesan kesalahan validasi dan pesan UI dalam Bahasa Indonesia (`lang/id`).
6. Query berulang menjadi scope. Tidak ada query di Blade.
7. Gaya kode otomatis dengan Pint. CI menolak kode yang tidak sesuai.
8. Tidak ada kode mati, komentar berisi kode, atau `dd()`/`dump()` yang tertinggal.

## 7. Contoh pola (acuan, bukan salinan)

Route dikelompokkan per peran:

```php
Route::middleware(['auth', 'aktif', 'role:admin|super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('lomba', Admin\LombaController::class);
    });
```

Controller tipis:

```php
public function store(StoreLombaRequest $request, LombaService $service): RedirectResponse
{
    $this->authorize('create', Lomba::class);

    $lomba = $service->create($request->validated(), $request->user());

    return redirect()->route('admin.lomba.show', $lomba)
        ->with('success', 'Lomba berhasil dibuat.');
}
```

Service memegang aturan bisnis dan transaksi:

```php
public function submit(Pendaftaran $pendaftaran): Pendaftaran
{
    return DB::transaction(function () use ($pendaftaran) {
        abort_unless($pendaftaran->berkasWajibLengkap(), 422, 'Berkas wajib belum lengkap.');

        $pendaftaran->update([
            'status' => PendaftaranStatus::Diajukan,
            'diajukan_pada' => now(),
        ]);

        $this->audit->record('pendaftaran.diajukan', $pendaftaran);

        return $pendaftaran;
    });
}
```

## 8. Penyimpanan berkas

1. Disk khusus `private` (tidak dapat diakses lewat URL publik).
2. Nama file acak (UUID) di folder per jenis. Nama asli disimpan di database.
3. Unduh lewat route yang memanggil Policy (`BerkasPolicy::download`), lalu `Storage::download`.
4. Aturan tipe dan ukuran di `config/aksara.php` dan `QA_SECURITY.md`.

## 9. Penanganan kesalahan dan pesan

1. Halaman 403, 404, 419, 429, 500 dibuat dengan layout merek dan bahasa Indonesia.
2. Pesan sukses dan gagal lewat flash session, ditampilkan oleh satu komponen `x-alert`.
3. `APP_DEBUG=false` di luar lingkungan lokal. Kesalahan tak terduga dicatat ke log, bukan ditampilkan.

## 10. Audit log

`AuditService::record($aksi, $subjek, $detail)` dipanggil dari Service, bukan dari Controller. Daftar aksi yang wajib dicatat ada di `DATABASE.md` bagian audit_logs.

## 11. Pengembangan lanjutan (di luar MVP)

| Hal | Cara menyiapkan |
|---|---|
| Notifikasi WhatsApp atau email | Dispatch Event dari Service (`PendaftaranDiverifikasi`), tanpa Listener di MVP |
| SSO kampus | Auth tetap lewat guard Laravel standar, sehingga provider baru dapat ditambahkan |
| Aplikasi native | Tambah route API dengan Sanctum yang memanggil Service yang sama |

## 12. Riwayat keputusan

| Tanggal | Keputusan |
|---|---|
| 2026-11-28 | Monolit Blade, tanpa SPA. Controller tipis, Service untuk aturan bisnis, Policy untuk kepemilikan data |
