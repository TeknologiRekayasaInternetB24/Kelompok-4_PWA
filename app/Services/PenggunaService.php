<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenggunaService
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  array{status?: ?string, peran?: ?string, q?: ?string}  $filter
     */
    public function paginate(array $filter): LengthAwarePaginator
    {
        return User::query()
            ->with('roles')
            ->when($filter['status'] ?? null, fn ($q, string $s) => $q->where('status_akun', $s))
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
}
