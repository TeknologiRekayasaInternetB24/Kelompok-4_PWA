<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PengumumanService
{
    public function __construct(private AuditService $audit) {}

    public function paginatePublik(): LengthAwarePaginator
    {
        return Pengumuman::terbit()->urutPublik()->with('lomba.bidang')->paginate(config('aksara.paginasi.publik'));
    }

    /**
     * @return Collection<int, Pengumuman>
     */
    public function terbaru(int $jumlah): Collection
    {
        return Pengumuman::terbit()->urutPublik()->with(['lomba.bidang', 'penulis'])->limit($jumlah)->get();
    }

    public function paginateAdmin(): LengthAwarePaginator
    {
        return Pengumuman::with(['penulis', 'lomba'])->latest()->paginate(config('aksara.paginasi.admin'));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $penulis): Pengumuman
    {
        return Pengumuman::create([...$data, 'penulis_id' => $penulis->id]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Pengumuman $pengumuman, array $data): Pengumuman
    {
        $pengumuman->update($data);

        return $pengumuman;
    }

    public function delete(Pengumuman $pengumuman): void
    {
        $this->audit->record('pengumuman.dihapus', $pengumuman, ['judul' => $pengumuman->judul]);
        $pengumuman->delete();
    }
}
