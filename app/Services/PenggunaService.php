<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AlasanHapusAkun;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Enums\TimStatus;
use App\Models\Tim;
use App\Models\User;
use App\Support\BerkasStorage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenggunaService
{
    public function __construct(private AuditService $audit, private BerkasStorage $storage) {}

    /**
     * @param  array{status?: ?string, peran?: ?string, q?: ?string}  $filter
     */
    public function paginate(array $filter): LengthAwarePaginator
    {
        return User::query()
            ->with('roles')
            ->when(($filter['status'] ?? null) === 'terhapus', fn ($q) => $q->onlyTrashed()->with('penghapus'))
            ->when(! in_array($filter['status'] ?? null, [null, '', 'terhapus'], true), fn ($q) => $q->where('status_akun', $filter['status']))
            ->when($filter['peran'] ?? null, fn ($q, string $p) => $q->role($p))
            ->cari($filter['q'] ?? null)
            ->orderByRaw("CASE WHEN status_akun = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(config('aksara.paginasi.admin'))
            ->withQueryString();
    }

    public function jumlahMenunggu(): int
    {
        return User::status(StatusAkun::Menunggu)->count();
    }

    /**
     * @return Collection<int, User>
     */
    public function daftarDosenAktif(): Collection
    {
        return User::berperan(Peran::Dosen)->status(StatusAkun::Aktif)->orderBy('nama')->get();
    }

    /**
     * Peran yang boleh ditetapkan oleh pengguna admin ini.
     *
     * @return array<string, string>
     */
    public function peranDapatDitetapkan(User $admin): array
    {
        $peran = [Peran::Mahasiswa, Peran::Dosen, Peran::Admin];
        if ($admin->isSuperAdmin()) {
            $peran[] = Peran::SuperAdmin;
        }

        return collect($peran)->mapWithKeys(fn (Peran $p): array => [$p->value => $p->label()])->all();
    }

    public function approve(User $user, Peran $peran, User $admin): User
    {
        $this->pastikanBolehMenetapkan($peran, $admin);

        return DB::transaction(function () use ($user, $peran, $admin): User {
            $user->status_akun = StatusAkun::Aktif;
            $user->disetujui_oleh = $admin->id;
            $user->disetujui_pada = now();
            $user->save();
            $user->syncRoles([$peran->value]);

            $this->audit->record('akun.disetujui', $user, ['peran' => $peran->value], $admin);

            return $user;
        });
    }

    public function reject(User $user, ?string $alasan, User $admin): User
    {
        $user->status_akun = StatusAkun::Nonaktif;
        $user->save();

        $this->audit->record('akun.ditolak', $user, ['alasan' => $alasan], $admin);

        return $user;
    }

    /**
     * @param  array{nama: string, email: string, nim_nip?: ?string, peran: string, status_akun: string}  $data
     */
    public function update(User $user, array $data, User $admin): User
    {
        $peran = Peran::from($data['peran']);
        $this->pastikanBolehMenetapkan($peran, $admin);

        if ($user->is($admin) && $data['status_akun'] !== StatusAkun::Aktif->value) {
            throw ValidationException::withMessages(['status_akun' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        return DB::transaction(function () use ($user, $data, $peran, $admin): User {
            $peranLama = $user->peran()?->value;
            $statusLama = $user->status_akun->value;

            $user->fill([
                'nama' => $data['nama'],
                'email' => mb_strtolower($data['email']),
                'nim_nip' => $data['nim_nip'] ?? null,
            ]);
            $user->status_akun = StatusAkun::from($data['status_akun']);
            if ($user->status_akun === StatusAkun::Aktif && $user->disetujui_pada === null) {
                $user->disetujui_oleh = $admin->id;
                $user->disetujui_pada = now();
            }
            $user->save();
            $user->syncRoles([$peran->value]);

            if ($peranLama !== $peran->value) {
                $this->audit->record('akun.peran_diubah', $user, ['dari' => $peranLama, 'ke' => $peran->value], $admin);
            }
            if ($statusLama !== $user->status_akun->value) {
                $this->audit->record('akun.status_diubah', $user, ['dari' => $statusLama, 'ke' => $user->status_akun->value], $admin);
            }

            return $user;
        });
    }

    private function pastikanBolehMenetapkan(Peran $peran, User $admin): void
    {
        if ($peran === Peran::SuperAdmin && ! $admin->isSuperAdmin()) {
            throw ValidationException::withMessages(['peran' => 'Hanya Super Admin yang dapat menetapkan peran Super Admin.']);
        }
    }

    /**
     * @fitur Hapus akun (Super Admin)
     *
     * Hapus lunak dengan alasan tercatat. Riwayat tim, pendaftaran, dan bimbingan tetap utuh,
     * sehingga akun bisa dipulihkan. KTM dan foto ikut dihapus dari penyimpanan demi privasi,
     * lalu semua sesi akun itu diakhiri.
     *
     * @throws ValidationException jika akun masih memegang tanggung jawab aktif
     */
    public function hapus(User $user, AlasanHapusAkun $alasan, ?string $catatan, User $admin): void
    {
        $this->pastikanBolehDihapus($user, $admin);

        DB::transaction(function () use ($user, $alasan, $catatan, $admin): void {
            $this->storage->delete($user->ktm_path);
            $this->storage->delete($user->foto);

            $user->forceFill([
                'foto' => null,
                'ktm_path' => null,
                'alasan_hapus' => $alasan->value,
                'catatan_hapus' => $catatan,
                'dihapus_oleh' => $admin->id,
                'remember_token' => Str::random(60),
            ])->save();
            $user->delete();

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
            }

            $this->audit->record('akun.dihapus', $user, ['alasan' => $alasan->value, 'catatan' => $catatan], $admin);
        });
    }

    /**
     * @fitur Hapus akun > Pulihkan: kembalikan akun yang terhapus (status tetap seperti sebelum dihapus).
     */
    public function pulihkan(User $user, User $admin): void
    {
        DB::transaction(function () use ($user, $admin): void {
            $user->restore();
            $user->forceFill(['alasan_hapus' => null, 'catatan_hapus' => null, 'dihapus_oleh' => null])->save();

            $this->audit->record('akun.dipulihkan', $user, [], $admin);
        });
    }

    /**
     * Tanggung jawab aktif yang menghalangi penghapusan, sebagai kalimat untuk ditampilkan.
     *
     * @return array<int, string>
     */
    public function penghalangHapus(User $user): array
    {
        $penghalang = [];

        $timDiketuai = Tim::query()->where('ketua_id', $user->id)->where('status', TimStatus::Aktif)->pluck('nama');
        if ($timDiketuai->isNotEmpty()) {
            $penghalang[] = 'Masih menjadi ketua tim aktif: '.$timDiketuai->implode(', ').'. Ganti ketua atau bubarkan timnya dulu.';
        }

        $timBinaan = Tim::query()->where('dosen_pembimbing_id', $user->id)->where('status', TimStatus::Aktif)->pluck('nama');
        if ($timBinaan->isNotEmpty()) {
            $penghalang[] = 'Masih membimbing tim aktif: '.$timBinaan->implode(', ').'. Ganti pembimbingnya di menu Tim & Pembimbing.';
        }

        if ($user->isSuperAdmin() && User::berperan(Peran::SuperAdmin)->count() <= 1) {
            $penghalang[] = 'Ini satu-satunya Super Admin. Tetapkan Super Admin lain dulu.';
        }

        return $penghalang;
    }

    private function pastikanBolehDihapus(User $user, User $admin): void
    {
        if ($user->is($admin)) {
            throw ValidationException::withMessages(['alasan' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        $penghalang = $this->penghalangHapus($user);
        if ($penghalang !== []) {
            throw ValidationException::withMessages(['alasan' => $penghalang]);
        }
    }
}
