<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Prestasi;
use Illuminate\Support\Collection;

class PrestasiService
{
    /**
     * Prestasi terverifikasi yang boleh tampil di publik, terbaru lebih dulu.
     *
     * @return Collection<int, Prestasi>
     */
    public function terbaru(int $jumlah): Collection
    {
        return Prestasi::ditampilkan()
            ->with(['lomba.bidang', 'tim'])
            ->orderByDesc('tahun')
            ->latest()
            ->limit($jumlah)
            ->get();
    }

    /**
     * @return array{total: int, tahun_ini: int, lomba: int}
     */
    public function ringkasan(): array
    {
        $tahunIni = (int) now()->format('Y');

        return [
            'total' => Prestasi::ditampilkan()->count(),
            'tahun_ini' => Prestasi::ditampilkan()->where('tahun', $tahunIni)->count(),
            'lomba' => Prestasi::ditampilkan()->distinct()->count('lomba_id'),
        ];
    }
}
