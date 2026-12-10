<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BidangLomba;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BidangLombaService
{
    public function __construct(private AuditService $audit) {}

    /**
     * @return Collection<int, BidangLomba>
     */
    public function semua(): Collection
    {
        return BidangLomba::urut()->get();
    }

    /**
     * @return Collection<int, BidangLomba>
     */
    public function semuaDenganJumlahLomba(): Collection
    {
        return BidangLomba::urut()->withCount(['lomba', 'lomba as lomba_publik_count' => fn ($q) => $q->publik()])->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): BidangLomba
    {
        $data['slug'] = Str::slug($data['nama']);
        $data['warna'] = strtoupper($data['warna']);

        return BidangLomba::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(BidangLomba $bidang, array $data): BidangLomba
    {
        $data['slug'] = Str::slug($data['nama']);
        $data['warna'] = strtoupper($data['warna']);
        $bidang->update($data);

        return $bidang;
    }

    public function delete(BidangLomba $bidang): void
    {
        if ($bidang->lomba()->withTrashed()->exists() || $bidang->tim()->withTrashed()->exists()) {
            throw ValidationException::withMessages(['bidang' => 'Bidang masih dipakai oleh lomba atau tim, tidak dapat dihapus.']);
        }

        $this->audit->record('bidang.dihapus', $bidang, ['nama' => $bidang->nama]);
        $bidang->delete();
    }
}
