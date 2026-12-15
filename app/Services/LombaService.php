<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\TahapanLomba;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LombaService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Katalog publik: hanya status non-draf.
     *
     * @param  array{bidang?: ?string, status?: ?string, jenjang?: ?string, q?: ?string}  $filter
     */
    public function katalog(array $filter): LengthAwarePaginator
    {
        return Lomba::query()
            ->publik()
            ->filter($filter)
            ->with(['bidang', 'tenggatBerikutnya'])
            ->orderByRaw("CASE status WHEN 'dibuka' THEN 0 WHEN 'ditutup' THEN 1 ELSE 2 END")
            ->latest('tahun')
            ->orderBy('nama')
            ->paginate(config('aksara.paginasi.publik'))
            ->withQueryString();
    }

    /**
     * @return array<int, string>
     */
    public function daftarJenjang(): array
    {
        return Lomba::publik()->whereNotNull('jenjang')->distinct()->orderBy('jenjang')->pluck('jenjang')->all();
    }

    /**
     * @param  array{bidang?: ?string, status?: ?string, q?: ?string}  $filter
     */
    public function paginateAdmin(array $filter): LengthAwarePaginator
    {
        return Lomba::query()
            ->filter($filter)
            ->with('bidang')
            ->withCount(['pendaftaran', 'tahapan'])
            ->latest()
            ->paginate(config('aksara.paginasi.admin'))
            ->withQueryString();
    }

    /**
     * @return Collection<int, Lomba>
     */
    public function dibuka(?int $bidangId = null): Collection
    {
        return Lomba::dibuka()->when($bidangId, fn ($q, int $id) => $q->where('bidang_id', $id))->with('bidang')->orderBy('nama')->get();
    }

    /**
     * @return Collection<int, Lomba>
     */
    public function semuaUntukFilter(): Collection
    {
        return Lomba::orderByDesc('tahun')->orderBy('nama')->get(['id', 'nama', 'tahun']);
    }

    /**
     * Tenggat terdekat dari lomba publik.
     *
     * @return Collection<int, TahapanLomba>
     */
    public function tenggatTerdekat(int $jumlah): Collection
    {
        return TahapanLomba::query()
            ->tenggat()
            ->mendatang()
            ->lombaPublik()
            ->with('lomba.bidang')
            ->limit($jumlah)
            ->get();
    }

    public function detailPublik(Lomba $lomba): Lomba
    {
        return $lomba->load(['bidang', 'tahapan', 'pengumuman' => fn ($q) => $q->terbit()->urutPublik()->limit(5)]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $pembuat): Lomba
    {
        $data = $this->lengkapiNama($data);

        return DB::transaction(function () use ($data, $pembuat): Lomba {
            $lomba = Lomba::create([
                ...$data,
                'slug' => $this->slugUnik($data['nama'], (int) $data['tahun']),
                'dibuat_oleh' => $pembuat->id,
            ]);

            $this->audit->record('lomba.dibuat', $lomba, ['status' => $lomba->status->value]);

            return $lomba;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Lomba $lomba, array $data): Lomba
    {
        $data = $this->lengkapiNama($data, $lomba);

        return DB::transaction(function () use ($lomba, $data): Lomba {
            $statusLama = $lomba->status->value;

            if ($lomba->nama !== $data['nama'] || $lomba->tahun !== (int) $data['tahun']) {
                $data['slug'] = $this->slugUnik($data['nama'], (int) $data['tahun'], $lomba->id);
            }
            $lomba->update($data);

            if ($statusLama !== $lomba->status->value) {
                $this->audit->record('lomba.status_diubah', $lomba, ['dari' => $statusLama, 'ke' => $lomba->status->value]);
            }

            return $lomba;
        });
    }

    public function delete(Lomba $lomba): void
    {
        if ($lomba->pendaftaran()->exists()) {
            throw ValidationException::withMessages(['lomba' => 'Lomba sudah memiliki pendaftaran. Ubah status menjadi selesai, bukan dihapus.']);
        }

        $this->audit->record('lomba.dihapus', $lomba, ['nama' => $lomba->nama]);
        $lomba->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function addTahapan(Lomba $lomba, array $data): TahapanLomba
    {
        $data['urutan'] ??= ((int) $lomba->tahapan()->max('urutan')) + 1;

        return $lomba->tahapan()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateTahapan(TahapanLomba $tahapan, array $data): TahapanLomba
    {
        $tahapan->update($data);

        return $tahapan;
    }

    public function deleteTahapan(TahapanLomba $tahapan): void
    {
        $tahapan->delete();
    }

    /**
     * Nama mengikuti bidang dan kategori. Nama lama dipertahankan selama bidang dan kategorinya tidak diganti.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function lengkapiNama(array $data, ?Lomba $lama = null): array
    {
        $data['kategori'] ??= null;

        if ($data['kategori'] === null) {
            return $data;
        }

        $tetap = $lama?->kategori === $data['kategori'] && $lama->bidang_id === (int) $data['bidang_id'];
        $data['nama'] = $tetap ? $lama->nama : BidangLomba::findOrFail($data['bidang_id'])->namaLomba($data['kategori']);

        return $data;
    }

    private function slugUnik(string $nama, int $tahun, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama.' '.$tahun);
        $slug = $dasar;
        $i = 2;

        while (Lomba::withTrashed()->where('slug', $slug)->when($abaikanId, fn ($q, int $id) => $q->whereKeyNot($id))->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }
}
