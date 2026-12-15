<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prestasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'prestasi';

    protected $fillable = ['bidang_id', 'kategori', 'tim_id', 'judul_karya', 'peringkat', 'tahun', 'bukti_path', 'media_path', 'ditampilkan', 'diverifikasi_oleh'];

    protected function casts(): array
    {
        return [
            'ditampilkan' => 'boolean',
            'tahun' => 'integer',
        ];
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(BidangLomba::class, 'bidang_id');
    }

    /**
     * Nama bidang dan kategori, misalnya "KMIPN, Hackathon".
     */
    public function namaLomba(): string
    {
        return blank($this->kategori) ? $this->bidang->nama : $this->bidang->namaLomba($this->kategori, ', ');
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function isVideo(): bool
    {
        return in_array(pathinfo((string) $this->media_path, PATHINFO_EXTENSION), config('aksara.juara.video.ekstensi'), true);
    }

    /**
     * Penanda `v` berganti saat media diganti, supaya browser tidak memakai simpanan lama.
     */
    public function urlMedia(): ?string
    {
        return $this->media_path
            ? route('prestasi.media', ['prestasi' => $this, 'v' => substr(md5($this->media_path), 0, 8)])
            : null;
    }

    public function scopeDitampilkan(Builder $query): void
    {
        $query->where('ditampilkan', true);
    }
}
