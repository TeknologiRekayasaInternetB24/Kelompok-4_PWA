<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\Peran;
use App\Enums\PeranTim;
use App\Enums\StatusAkun;
use App\Enums\StatusUndangan;
use App\Models\AnggotaTim;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TimService
{
    public function __construct(private AuditService $audit) {}

    /**
     * @return Collection<int, Tim>
     */
    public function milikMahasiswa(User $user): Collection
    {
        return Tim::milikAnggota($user)
            ->with(['bidang', 'ketua', 'dosenPembimbing'])
            ->withCount(['anggotaDiterima', 'pendaftaran'])
            ->latest()
            ->get();
    }

    /**
     * Undangan tim yang menunggu jawaban mahasiswa ini.
     *
     * @return Collection<int, AnggotaTim>
     */
    public function undanganMenunggu(User $user): Collection
    {
        return AnggotaTim::menunggu()->where('user_id', $user->id)->with('tim.bidang', 'tim.ketua')->latest()->get();
    }

    /**
     * @return Collection<int, Tim>
     */
    public function binaanDosen(User $dosen, ?string $bidang = null): Collection
    {
        return Tim::binaan($dosen)
            ->bidang($bidang)
            ->with(['bidang', 'ketua'])
            ->withCount([
                'anggotaDiterima',
                'draf',
                'draf as draf_menunggu_count' => fn ($q) => $q->menungguReview(),
            ])
            ->orderBy('nama')
            ->get();
    }

    /**
     * @param  array{bidang?: ?string, q?: ?string}  $filter
     */
    public function paginateAdmin(array $filter): LengthAwarePaginator
    {
        return Tim::query()
            ->bidang($filter['bidang'] ?? null)
            ->when($filter['q'] ?? null, fn ($q, string $k) => $q->whereRaw('LOWER(nama) LIKE ?', ['%'.mb_strtolower($k).'%']))
            ->with(['bidang', 'ketua', 'dosenPembimbing'])
            ->withCount('anggotaDiterima')
            ->orderBy('nama')
            ->paginate(config('aksara.paginasi.admin'))
            ->withQueryString();
    }

    public function detail(Tim $tim): Tim
    {
        return $tim->load([
            'bidang', 'ketua', 'dosenPembimbing',
            'anggota' => fn ($q) => $q->with('user')->orderByRaw("CASE peran_tim WHEN 'ketua' THEN 0 ELSE 1 END"),
            'pendaftaran' => fn ($q) => $q->with('lomba')->latest(),
            'draf' => fn ($q) => $q->with(['pengunggah', 'umpanBalik.dosen'])->orderByDesc('versi'),
            'bimbingan' => fn ($q) => $q->with('dosen')->orderByDesc('jadwal'),
        ]);
    }

    /**
     * @param  array{nama: string, bidang_id: int}  $data
     */
    public function create(array $data, User $ketua): Tim
    {
        return DB::transaction(function () use ($data, $ketua): Tim {
            $tim = Tim::create([
                'nama' => $data['nama'],
                'bidang_id' => $data['bidang_id'],
                'ketua_id' => $ketua->id,
            ]);

            $tim->anggota()->create([
                'user_id' => $ketua->id,
                'peran_tim' => PeranTim::Ketua,
                'status_undangan' => StatusUndangan::Diterima,
            ]);

            return $tim;
        });
    }

    /**
     * @param  array{nama: string}  $data
     */
    public function update(Tim $tim, array $data): Tim
    {
        $tim->update(['nama' => $data['nama']]);

        return $tim;
    }

    /**
     * Undang mahasiswa aktif berdasarkan email atau NIM.
     */
    public function invite(Tim $tim, string $identitas): AnggotaTim
    {
        $identitas = trim($identitas);
        $user = User::query()
            ->where(fn ($q) => $q->where('email', mb_strtolower($identitas))->orWhere('nim_nip', $identitas))
            ->status(StatusAkun::Aktif)
            ->berperan(Peran::Mahasiswa)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages(['identitas' => 'Mahasiswa aktif dengan email atau NIM tersebut tidak ditemukan.']);
        }

        $ada = $tim->anggota()->where('user_id', $user->id)->first();
        if ($ada && $ada->status_undangan !== StatusUndangan::Ditolak) {
            throw ValidationException::withMessages(['identitas' => 'Mahasiswa ini sudah diundang atau sudah menjadi anggota tim.']);
        }

        $terisi = $tim->anggota()->where('status_undangan', '!=', StatusUndangan::Ditolak->value)->count();
        if ($terisi >= (int) config('aksara.tim.max_anggota')) {
            throw ValidationException::withMessages(['identitas' => 'Tim sudah mencapai batas '.config('aksara.tim.max_anggota').' anggota.']);
        }

        if ($ada) {
            $ada->update(['status_undangan' => StatusUndangan::Menunggu]);

            return $ada;
        }

        return $tim->anggota()->create([
            'user_id' => $user->id,
            'peran_tim' => PeranTim::Anggota,
            'status_undangan' => StatusUndangan::Menunggu,
        ]);
    }

    public function respondInvitation(AnggotaTim $undangan, bool $terima): AnggotaTim
    {
        if ($undangan->status_undangan !== StatusUndangan::Menunggu) {
            throw ValidationException::withMessages(['undangan' => 'Undangan ini sudah dijawab.']);
        }

        $undangan->update([
            'status_undangan' => $terima ? StatusUndangan::Diterima : StatusUndangan::Ditolak,
        ]);

        return $undangan;
    }

    public function removeMember(Tim $tim, AnggotaTim $anggota): void
    {
        if ($anggota->tim_id !== $tim->id || $anggota->peran_tim === PeranTim::Ketua) {
            throw ValidationException::withMessages(['anggota' => 'Ketua tim tidak dapat dikeluarkan.']);
        }

        $anggota->delete();
    }

    public function assignPembimbing(Tim $tim, ?int $dosenId, User $admin): Tim
    {
        if ($dosenId !== null) {
            $dosen = User::find($dosenId);
            if (! $dosen || ! $dosen->hasPeran(Peran::Dosen) || ! $dosen->isAktif()) {
                throw ValidationException::withMessages(['dosen_pembimbing_id' => 'Pembimbing harus pengguna aktif berperan dosen.']);
            }
        }

        $lama = $tim->dosen_pembimbing_id;
        $tim->update(['dosen_pembimbing_id' => $dosenId]);

        $this->audit->record('tim.pembimbing_ditetapkan', $tim, ['dari' => $lama, 'ke' => $dosenId], $admin);

        return $tim;
    }
}
