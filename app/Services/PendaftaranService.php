<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PendaftaranStatus;
use App\Models\AuditLog;
use App\Models\Berkas;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Tim;
use App\Models\User;
use App\Support\BerkasStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PendaftaranService
{
    public function __construct(private AuditService $audit, private BerkasStorage $storage) {}

    /**
     * @return Collection<int, Pendaftaran>
     */
    public function milikMahasiswa(User $user): Collection
    {
        return Pendaftaran::whereHas('tim', fn (Builder $t) => $t->milikAnggota($user))
            ->with(['tim.bidang', 'lomba.bidang', 'lomba.tenggatBerikutnya'])
            ->withCount('berkas')
            ->latest()
            ->get();
    }

    /**
     * @param  array{lomba?: ?int, status?: ?string, q?: ?string}  $filter
     */
    public function query(array $filter, ?User $dosen = null): Builder
    {
        return Pendaftaran::query()
            ->when($dosen, fn (Builder $q, User $d) => $q->timBinaan($d))
            ->lomba(isset($filter['lomba']) ? (int) $filter['lomba'] : null)
            ->status($filter['status'] ?? null)
            ->when($filter['q'] ?? null, fn (Builder $q, string $k) => $q->whereHas('tim', fn (Builder $t) => $t->whereRaw('LOWER(nama) LIKE ?', ['%'.mb_strtolower($k).'%'])))
            ->with(['tim.bidang', 'tim.ketua', 'tim.dosenPembimbing', 'lomba'])
            ->withCount('berkas')
            ->orderByRaw("CASE status WHEN 'diajukan' THEN 0 WHEN 'draf' THEN 1 ELSE 2 END")
            ->latest();
    }

    /**
     * @param  array{lomba?: ?int, status?: ?string, q?: ?string}  $filter
     */
    public function paginate(array $filter, ?User $dosen = null): LengthAwarePaginator
    {
        return $this->query($filter, $dosen)->paginate(config('aksara.paginasi.admin'))->withQueryString();
    }

    public function detail(Pendaftaran $pendaftaran): Pendaftaran
    {
        return $pendaftaran->load(['tim.bidang', 'tim.ketua', 'tim.dosenPembimbing', 'tim.anggotaDiterima.user', 'lomba.bidang', 'berkas.pengunggah', 'verifikator']);
    }

    /**
     * Riwayat status dari audit log.
     *
     * @return Collection<int, AuditLog>
     */
    public function riwayat(Pendaftaran $pendaftaran): Collection
    {
        return AuditLog::where('subjek_type', Pendaftaran::class)
            ->where('subjek_id', $pendaftaran->id)
            ->with('pelaku')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }

    public function create(Tim $tim, Lomba $lomba, User $ketua): Pendaftaran
    {
        if (! $lomba->isDibuka()) {
            throw ValidationException::withMessages(['lomba_id' => 'Pendaftaran hanya untuk lomba yang sedang dibuka.']);
        }

        if ($tim->bidang_id !== $lomba->bidang_id) {
            throw ValidationException::withMessages(['lomba_id' => 'Bidang tim tidak sesuai dengan bidang lomba.']);
        }

        if ($tim->pendaftaran()->where('lomba_id', $lomba->id)->exists()) {
            throw ValidationException::withMessages(['lomba_id' => 'Tim ini sudah terdaftar pada lomba tersebut.']);
        }

        return DB::transaction(function () use ($tim, $lomba, $ketua): Pendaftaran {
            $pendaftaran = $tim->pendaftaran()->create([
                'lomba_id' => $lomba->id,
                'status' => PendaftaranStatus::Draf,
            ]);

            $this->audit->record('pendaftaran.dibuat', $pendaftaran, ['status' => PendaftaranStatus::Draf->value], $ketua);

            return $pendaftaran;
        });
    }

    public function uploadBerkas(Pendaftaran $pendaftaran, string $jenis, UploadedFile $file, User $user): Berkas
    {
        $this->pastikanDapatDiubah($pendaftaran);

        return DB::transaction(function () use ($pendaftaran, $jenis, $file, $user): Berkas {
            $maks = (int) config('aksara.berkas.maks_per_jenis');
            $lama = $pendaftaran->berkas()->where('jenis', $jenis)->oldest()->get();

            if ($lama->count() >= $maks) {
                $lama->take($lama->count() - $maks + 1)->each(fn (Berkas $b) => $b->delete());
            }

            return $pendaftaran->berkas()->create([
                ...$this->storage->store($file, 'berkas/'.$pendaftaran->id),
                'jenis' => $jenis,
                'diunggah_oleh' => $user->id,
            ]);
        });
    }

    public function deleteBerkas(Berkas $berkas): void
    {
        $this->pastikanDapatDiubah($berkas->pendaftaran);
        $berkas->delete();
    }

    public function submit(Pendaftaran $pendaftaran, User $ketua): Pendaftaran
    {
        $this->pastikanDapatDiubah($pendaftaran);

        $kurang = $pendaftaran->jenisBerkasWajibKurang();
        if ($kurang !== []) {
            $label = collect($kurang)->map(fn (string $j): string => config("aksara.berkas.jenis.{$j}.label"))->implode(', ');

            throw ValidationException::withMessages(['berkas' => 'Berkas wajib belum lengkap: '.$label.'.']);
        }

        return DB::transaction(function () use ($pendaftaran, $ketua): Pendaftaran {
            $pendaftaran->update([
                'status' => PendaftaranStatus::Diajukan,
                'diajukan_pada' => now(),
                'catatan' => null,
            ]);

            $this->audit->record('pendaftaran.diajukan', $pendaftaran, ['status' => PendaftaranStatus::Diajukan->value], $ketua);

            return $pendaftaran;
        });
    }

    public function verify(Pendaftaran $pendaftaran, bool $setujui, ?string $catatan, User $verifikator): Pendaftaran
    {
        if ($pendaftaran->status !== PendaftaranStatus::Diajukan) {
            throw ValidationException::withMessages(['status' => 'Hanya pendaftaran berstatus diajukan yang dapat diverifikasi.']);
        }

        if (! $setujui && blank($catatan)) {
            throw ValidationException::withMessages(['catatan' => 'Alasan penolakan wajib diisi.']);
        }

        return DB::transaction(function () use ($pendaftaran, $setujui, $catatan, $verifikator): Pendaftaran {
            $status = $setujui ? PendaftaranStatus::Terverifikasi : PendaftaranStatus::Ditolak;

            $pendaftaran->update([
                'status' => $status,
                'catatan' => $catatan,
                'diverifikasi_oleh' => $verifikator->id,
                'diverifikasi_pada' => now(),
            ]);

            $this->audit->record(
                $setujui ? 'pendaftaran.diverifikasi' : 'pendaftaran.ditolak',
                $pendaftaran,
                ['status' => $status->value, 'catatan' => $catatan],
                $verifikator,
            );

            return $pendaftaran;
        });
    }

    /**
     * Baris CSV rekap peserta.
     *
     * @param  array{lomba?: ?int, status?: ?string, q?: ?string}  $filter
     * @return \Generator<int, array<int, string>>
     */
    public function exportRows(array $filter): \Generator
    {
        yield ['Lomba', 'Tahun', 'Bidang', 'Tim', 'Ketua', 'Email Ketua', 'Anggota', 'Dosen Pembimbing', 'Status', 'Diajukan', 'Catatan'];

        foreach ($this->query($filter)->with('tim.anggotaDiterima.user')->lazy() as $p) {
            yield [
                $p->lomba->nama,
                (string) $p->lomba->tahun,
                $p->tim->bidang->nama,
                $p->tim->nama,
                $p->tim->ketua->nama,
                $p->tim->ketua->email,
                $p->tim->anggotaDiterima->map(fn ($a) => $a->user->nama.' ('.$a->user->nim_nip.')')->implode('; '),
                $p->tim->dosenPembimbing?->nama ?? '-',
                $p->status->label(),
                $p->diajukan_pada?->format('Y-m-d H:i') ?? '-',
                (string) $p->catatan,
            ];
        }
    }

    private function pastikanDapatDiubah(Pendaftaran $pendaftaran): void
    {
        if (! $pendaftaran->status->dapatDiubahMahasiswa()) {
            throw ValidationException::withMessages(['status' => 'Pendaftaran berstatus '.$pendaftaran->status->label().' tidak dapat diubah.']);
        }
    }
}
