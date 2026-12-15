<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Prestasi;
use App\Models\Tim;
use App\Models\User;
use App\Support\BerkasStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class PrestasiService
{
    public function __construct(private AuditService $audit, private BerkasStorage $storage) {}

    /**
     * Prestasi terverifikasi yang boleh tampil di publik, terbaru lebih dulu.
     *
     * @return Collection<int, Prestasi>
     */
    public function terbaru(int $jumlah): Collection
    {
        return $this->publik()
            ->with(['bidang', 'tim'])
            ->orderByDesc('tahun')
            ->latest()
            ->limit($jumlah)
            ->get();
    }

    /**
     * @return array{total: int, tahun_ini: int, bidang: int}
     */
    public function ringkasan(): array
    {
        $tahunIni = (int) now()->format('Y');

        return [
            'total' => $this->publik()->count(),
            'tahun_ini' => $this->publik()->where('tahun', $tahunIni)->count(),
            'bidang' => $this->publik()->distinct()->count('bidang_id'),
        ];
    }

    public function paginateAdmin(): LengthAwarePaginator
    {
        return Prestasi::with(['bidang', 'tim'])->orderByDesc('tahun')->latest()->paginate(config('aksara.paginasi.admin'));
    }

    /**
     * @return Collection<int, string>
     */
    public function pilihanTim(): Collection
    {
        return Tim::orderBy('nama')->pluck('nama', 'id');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $admin): Prestasi
    {
        $prestasi = Prestasi::create([
            ...Arr::except($data, ['media', 'hapus_media']),
            'media_path' => $this->simpanMedia($data['media'] ?? null),
            'diverifikasi_oleh' => $admin->id,
        ]);
        $this->audit->record('prestasi.dibuat', $prestasi, ['peringkat' => $prestasi->peringkat]);

        return $prestasi;
    }

    /**
     * Media lama dihapus bila diganti berkas baru atau saat `hapus_media` dicentang.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Prestasi $prestasi, array $data): Prestasi
    {
        $lama = $prestasi->media_path;
        $baru = $this->simpanMedia($data['media'] ?? null);
        $ganti = $baru !== null || ($data['hapus_media'] ?? false);

        $prestasi->update([
            ...Arr::except($data, ['media', 'hapus_media']),
            'media_path' => $ganti ? $baru : $lama,
        ]);

        if ($ganti) {
            $this->storage->delete($lama);
        }
        $this->audit->record('prestasi.diperbarui', $prestasi, ['peringkat' => $prestasi->peringkat]);

        return $prestasi;
    }

    /**
     * Hapus lunak: arsip dan medianya tetap tersimpan, hanya tidak tampil lagi.
     */
    public function delete(Prestasi $prestasi): void
    {
        $this->audit->record('prestasi.dihapus', $prestasi, ['peringkat' => $prestasi->peringkat]);
        $prestasi->delete();
    }

    /**
     * @return Builder<Prestasi>
     */
    private function publik(): Builder
    {
        return Prestasi::ditampilkan();
    }

    private function simpanMedia(?UploadedFile $media): ?string
    {
        return $media ? $this->storage->store($media, 'juara')['path'] : null;
    }
}
