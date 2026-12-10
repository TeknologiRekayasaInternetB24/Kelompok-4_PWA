<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\StatusReview;
use App\Enums\UmpanBalikStatus;
use App\Models\Bimbingan;
use App\Models\Draf;
use App\Models\Tim;
use App\Models\UmpanBalik;
use App\Models\User;
use App\Support\BerkasStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Jadwal bimbingan, draf berversi, dan umpan balik dosen.
 */
class PembinaanService
{
    public function __construct(private AuditService $audit, private BerkasStorage $storage) {}

    /**
     * @return Collection<int, Bimbingan>
     */
    public function jadwalMahasiswa(User $user): Collection
    {
        return Bimbingan::whereHas('tim', fn (Builder $t) => $t->milikAnggota($user))
            ->with(['tim', 'dosen'])
            ->orderByDesc('jadwal')
            ->get();
    }

    /**
     * @return Collection<int, Bimbingan>
     */
    public function jadwalDosen(User $dosen): Collection
    {
        return Bimbingan::where('dosen_id', $dosen->id)
            ->whereHas('tim', fn (Builder $t) => $t->binaan($dosen))
            ->with('tim.bidang')
            ->orderByDesc('jadwal')
            ->get();
    }

    /**
     * @return Collection<int, Draf>
     */
    public function drafMenungguDosen(User $dosen): Collection
    {
        return Draf::menungguReview()
            ->whereHas('tim', fn (Builder $t) => $t->binaan($dosen))
            ->with(['tim.bidang', 'pengunggah'])
            ->latest()
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function schedule(Tim $tim, array $data, User $dosen): Bimbingan
    {
        return $tim->bimbingan()->create([...$data, 'dosen_id' => $dosen->id]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateSchedule(Bimbingan $bimbingan, array $data): Bimbingan
    {
        $bimbingan->update($data);

        return $bimbingan;
    }

    /**
     * Unggah draf baru; versi naik otomatis per tim dan draf lama tidak pernah ditimpa.
     */
    public function uploadDraf(Tim $tim, string $judul, UploadedFile $file, User $user, ?int $bimbinganId = null): Draf
    {
        if ($bimbinganId !== null && ! $tim->bimbingan()->whereKey($bimbinganId)->exists()) {
            throw ValidationException::withMessages(['bimbingan_id' => 'Jadwal bimbingan tidak sesuai dengan tim.']);
        }

        $meta = $this->storage->store($file, 'draf/'.$tim->id);

        try {
            return DB::transaction(function () use ($tim, $judul, $meta, $user, $bimbinganId): Draf {
                Tim::whereKey($tim->id)->lockForUpdate()->first();
                $versi = ((int) $tim->draf()->max('versi')) + 1;

                return $tim->draf()->create([
                    ...$meta,
                    'versi' => $versi,
                    'judul' => $judul,
                    'bimbingan_id' => $bimbinganId,
                    'diunggah_oleh' => $user->id,
                    'status_review' => StatusReview::Menunggu,
                ]);
            });
        } catch (QueryException $e) {
            $this->storage->delete($meta['path']);

            throw $e;
        }
    }

    public function giveFeedback(Draf $draf, string $isi, UmpanBalikStatus $status, User $dosen): UmpanBalik
    {
        return DB::transaction(function () use ($draf, $isi, $status, $dosen): UmpanBalik {
            $umpanBalik = $draf->umpanBalik()->create([
                'dosen_id' => $dosen->id,
                'isi' => $isi,
                'status' => $status,
            ]);

            $draf->update(['status_review' => $status->statusReview()]);

            return $umpanBalik;
        });
    }
}
