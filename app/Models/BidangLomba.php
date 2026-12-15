<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class BidangLomba extends Model
{
    use HasFactory;

    protected $table = 'bidang_lomba';

    protected $fillable = ['nama', 'slug', 'deskripsi', 'warna', 'departemen_pj', 'urutan'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lomba(): HasMany
    {
        return $this->hasMany(Lomba::class, 'bidang_id');
    }

    public function tim(): HasMany
    {
        return $this->hasMany(Tim::class, 'bidang_id');
    }

    public function agenda(): BelongsToMany
    {
        return $this->belongsToMany(Agenda::class, 'agenda_bidang', 'bidang_id', 'agenda_id');
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class, 'bidang_id');
    }

    /**
     * @fitur Kategori, skema, atau divisi resmi bidang ini, dikelompokkan per judul (config aksara.kategori_lomba).
     *
     * @return array<string, array<int, string>>
     */
    public function kategoriResmi(): array
    {
        return config("aksara.kategori_lomba.{$this->slug}", []);
    }

    /**
     * Kategori yang boleh disimpan. Kategori lama pada data yang sedang diubah tetap diterima selama bidangnya sama.
     *
     * @return array<int, string>
     */
    public function kategoriSah(Lomba|Prestasi|null $lama = null): array
    {
        $kategori = Arr::flatten($this->kategoriResmi());

        if ($kategori !== [] && $lama?->kategori && $lama->bidang_id === $this->id) {
            $kategori[] = $lama->kategori;
        }

        return $kategori;
    }

    /**
     * Nama lomba dari bidang dan kategorinya. Nama bidang tidak diulang bila kategorinya sudah memuatnya.
     */
    public function namaLomba(string $kategori, string $pemisah = ' '): string
    {
        return str_starts_with($kategori, $this->nama) ? $kategori : $this->nama.$pemisah.$kategori;
    }

    public function scopeUrut(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('nama');
    }
}
