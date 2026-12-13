<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @fitur Pengaturan sistem (Super Admin)
 *
 * Setiap pengaturan memetakan satu kunci config. Nilai yang disimpan Super Admin menimpa
 * bawaan config/aksara.php saat aplikasi menyala (lihat terapkan()), jadi kode lain cukup
 * membaca config() seperti biasa dan otomatis mengikuti pengaturan.
 */
class PengaturanService
{
    private const KUNCI_CACHE = 'aksara.pengaturan';

    /**
     * Daftar pengaturan per grup. `kali` mengalikan nilai sebelum ditulis ke config
     * (dipakai untuk MB ke KB).
     *
     * @var array<string, array{grup: string, label: string, bantuan: string, tipe: 'bool'|'int', config: string, min?: int, max?: int, satuan?: string, kali?: int}>
     */
    public const DEFINISI = [
        'akun.registrasi_dibuka' => [
            'grup' => 'akun', 'tipe' => 'bool', 'config' => 'aksara.akun.registrasi_dibuka',
            'label' => 'Terima permintaan akun baru',
            'bantuan' => 'Matikan saat periode penerimaan anggota ditutup. Halaman Minta akun akan menampilkan pemberitahuan.',
        ],
        'akun.ktm_wajib' => [
            'grup' => 'akun', 'tipe' => 'bool', 'config' => 'aksara.akun.ktm_wajib',
            'label' => 'Mahasiswa wajib melampirkan KTM',
            'bantuan' => 'Foto atau PDF Kartu Tanda Mahasiswa diminta saat mahasiswa mengajukan akun, untuk dicek admin sebelum disetujui.',
        ],
        'keamanan.password_min' => [
            'grup' => 'keamanan', 'tipe' => 'int', 'config' => 'aksara.keamanan.password_min', 'min' => 8, 'max' => 32, 'satuan' => 'karakter',
            'label' => 'Panjang minimal password',
            'bantuan' => 'Berlaku untuk akun baru, ganti password, dan reset password.',
        ],
        'keamanan.login_per_menit' => [
            'grup' => 'keamanan', 'tipe' => 'int', 'config' => 'aksara.rate_limit.login_per_menit', 'min' => 3, 'max' => 20, 'satuan' => 'kali per menit',
            'label' => 'Batas percobaan login',
            'bantuan' => 'Setelah batas ini, login dari email dan alamat IP yang sama ditahan sementara untuk mencegah tebak password.',
        ],
        'keamanan.lupa_password_per_jam' => [
            'grup' => 'keamanan', 'tipe' => 'int', 'config' => 'aksara.rate_limit.lupa_password_per_jam', 'min' => 1, 'max' => 20, 'satuan' => 'kali per jam',
            'label' => 'Batas permintaan reset password',
            'bantuan' => 'Mencegah kotak masuk pengguna dibanjiri email reset.',
        ],
        'keamanan.reset_kedaluwarsa_menit' => [
            'grup' => 'keamanan', 'tipe' => 'int', 'config' => 'auth.passwords.users.expire', 'min' => 15, 'max' => 1440, 'satuan' => 'menit',
            'label' => 'Masa berlaku tautan reset password',
            'bantuan' => 'Tautan di email reset tidak bisa dipakai setelah waktu ini.',
        ],
        'keamanan.sesi_menit' => [
            'grup' => 'keamanan', 'tipe' => 'int', 'config' => 'session.lifetime', 'min' => 15, 'max' => 1440, 'satuan' => 'menit',
            'label' => 'Keluar otomatis setelah tidak aktif',
            'bantuan' => 'Pengguna yang tidak memilih "Ingat saya" harus masuk lagi setelah tidak aktif selama ini.',
        ],
        'privasi.foto_profil' => [
            'grup' => 'privasi', 'tipe' => 'bool', 'config' => 'aksara.privasi.foto_profil',
            'label' => 'Izinkan foto profil',
            'bantuan' => 'Jika dimatikan, unggah foto ditutup dan semua akun tampil dengan inisial nama.',
        ],
        'privasi.tampilkan_penulis' => [
            'grup' => 'privasi', 'tipe' => 'bool', 'config' => 'aksara.privasi.tampilkan_penulis',
            'label' => 'Tampilkan nama penulis pengumuman',
            'bantuan' => 'Nama admin penulis pengumuman terlihat oleh pengunjung beranda.',
        ],
        'privasi.log_simpan_hari' => [
            'grup' => 'privasi', 'tipe' => 'int', 'config' => 'aksara.privasi.log_simpan_hari', 'min' => 30, 'max' => 1825, 'satuan' => 'hari',
            'label' => 'Lama penyimpanan log aktivitas',
            'bantuan' => 'Log yang lebih tua dari ini dihapus otomatis setiap hari, atau lewat tombol Bersihkan sekarang.',
        ],
        'tim.max_anggota' => [
            'grup' => 'lomba', 'tipe' => 'int', 'config' => 'aksara.tim.max_anggota', 'min' => 2, 'max' => 10, 'satuan' => 'orang',
            'label' => 'Maksimal anggota tim',
            'bantuan' => 'Termasuk ketua. Tim yang sudah melebihi batas tidak dikurangi, hanya tidak bisa menambah anggota.',
        ],
        'berkas.maks_mb' => [
            'grup' => 'lomba', 'tipe' => 'int', 'config' => 'aksara.berkas.maks_kb', 'min' => 1, 'max' => 50, 'satuan' => 'MB', 'kali' => 1024,
            'label' => 'Ukuran maksimal berkas pendaftaran',
            'bantuan' => 'Batas per berkas yang diunggah tim saat mendaftar lomba.',
        ],
    ];

    /**
     * @var array<string, array{judul: string, ikon: string, keterangan: string}>
     */
    public const GRUP = [
        'akun' => ['judul' => 'Akun & pendaftaran', 'ikon' => 'user', 'keterangan' => 'Siapa yang boleh mengajukan akun dan apa syaratnya.'],
        'keamanan' => ['judul' => 'Keamanan', 'ikon' => 'shield', 'keterangan' => 'Password, batas percobaan, dan sesi login.'],
        'privasi' => ['judul' => 'Privasi & data', 'ikon' => 'eye', 'keterangan' => 'Data pribadi yang tampil dan berapa lama log disimpan.'],
        'lomba' => ['judul' => 'Tim & berkas lomba', 'ikon' => 'trophy', 'keterangan' => 'Aturan tim dan unggahan berkas pendaftaran.'],
    ];

    public function __construct(private AuditService $audit) {}

    /**
     * Timpa config dengan nilai tersimpan. Dipanggil sekali di AppServiceProvider::boot().
     * Sebelum tabel pengaturan dimigrasi, bawaan config tetap dipakai.
     */
    public function terapkan(): void
    {
        try {
            $tersimpan = Cache::rememberForever(self::KUNCI_CACHE, fn (): array => Pengaturan::query()->pluck('nilai', 'kunci')->all());
        } catch (QueryException) {
            return;
        }

        foreach ($tersimpan as $kunci => $nilai) {
            $definisi = self::DEFINISI[$kunci] ?? null;
            if ($definisi !== null) {
                config([$definisi['config'] => $this->keConfig($definisi, $this->cast($definisi, $nilai))]);
            }
        }
    }

    /**
     * Nilai yang sedang berlaku untuk setiap pengaturan, dalam satuan yang ditampilkan di form.
     *
     * @return array<string, bool|int>
     */
    public function nilai(): array
    {
        $hasil = [];
        foreach (self::DEFINISI as $kunci => $definisi) {
            $mentah = config($definisi['config']);
            $hasil[$kunci] = $definisi['tipe'] === 'bool'
                ? (bool) $mentah
                : intdiv((int) $mentah, $definisi['kali'] ?? 1);
        }

        return $hasil;
    }

    /**
     * Aturan validasi untuk form pengaturan. Kunci memakai garis bawah karena titik berarti bersarang.
     *
     * @return array<string, array<int, string>>
     */
    public function aturanValidasi(): array
    {
        $aturan = [];
        foreach (self::DEFINISI as $kunci => $definisi) {
            $aturan[$this->namaField($kunci)] = $definisi['tipe'] === 'bool'
                ? ['nullable', 'boolean']
                : ['required', 'integer', 'min:'.$definisi['min'], 'max:'.$definisi['max']];
        }

        return $aturan;
    }

    public function namaField(string $kunci): string
    {
        return str_replace('.', '__', $kunci);
    }

    /**
     * Simpan semua pengaturan, catat yang berubah di log aktivitas, lalu kosongkan cache.
     *
     * @param  array<string, mixed>  $input  hasil validasi dengan nama field (garis bawah ganda)
     */
    public function simpan(array $input, User $admin): int
    {
        $lama = $this->nilai();
        $berubah = [];

        DB::transaction(function () use ($input, $admin, $lama, &$berubah): void {
            foreach (self::DEFINISI as $kunci => $definisi) {
                $baru = $this->cast($definisi, $input[$this->namaField($kunci)] ?? false);
                if ($baru === $lama[$kunci]) {
                    continue;
                }

                Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) (int) $baru, 'diubah_oleh' => $admin->id]);
                config([$definisi['config'] => $this->keConfig($definisi, $baru)]);
                $berubah[$kunci] = ['dari' => $lama[$kunci], 'ke' => $baru];
            }
        });

        if ($berubah !== []) {
            Cache::forget(self::KUNCI_CACHE);
            $this->audit->record('pengaturan.diubah', null, $berubah, $admin);
        }

        return count($berubah);
    }

    /**
     * @fitur Pengaturan > Keamanan: keluarkan semua sesi selain milik Super Admin yang menekan tombol.
     *
     * Menghapus sesi tersimpan dan mengganti remember_token, jadi "Ingat saya" di perangkat lain ikut gugur.
     */
    public function keluarkanSemuaSesi(User $admin): int
    {
        $jumlah = 0;
        if (config('session.driver') === 'database') {
            $jumlah = DB::table(config('session.table', 'sessions'))
                ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', '!=', $admin->id))
                ->delete();
        }

        User::query()->whereKeyNot($admin->id)->each(function (User $user): void {
            $user->forceFill(['remember_token' => Str::random(60)])->saveQuietly();
        });

        $this->audit->record('pengaturan.sesi_dikeluarkan', null, ['sesi' => $jumlah], $admin);

        return $jumlah;
    }

    /**
     * @fitur Pengaturan > Privasi: hapus log aktivitas yang melewati masa simpan.
     */
    public function bersihkanLog(?User $admin = null): int
    {
        $batas = now()->subDays((int) config('aksara.privasi.log_simpan_hari'));
        $jumlah = AuditLog::query()->where('created_at', '<', $batas)->delete();

        if ($admin !== null) {
            $this->audit->record('pengaturan.log_dibersihkan', null, ['dihapus' => $jumlah], $admin);
        }

        return $jumlah;
    }

    /**
     * @param  array{tipe: string, min?: int, max?: int}  $definisi
     */
    private function cast(array $definisi, mixed $nilai): bool|int
    {
        if ($definisi['tipe'] === 'bool') {
            return filter_var($nilai, FILTER_VALIDATE_BOOLEAN);
        }

        return max($definisi['min'], min($definisi['max'], (int) $nilai));
    }

    /**
     * @param  array{tipe: string, kali?: int}  $definisi
     */
    private function keConfig(array $definisi, bool|int $nilai): bool|int
    {
        return $definisi['tipe'] === 'bool' ? (bool) $nilai : (int) $nilai * ($definisi['kali'] ?? 1);
    }
}
