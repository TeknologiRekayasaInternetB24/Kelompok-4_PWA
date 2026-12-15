<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agenda extends Model
{
    use HasFactory;

    protected $table = 'agenda';

    protected $fillable = ['nama', 'mulai', 'selesai', 'bulan', 'waktu'];

    protected function casts(): array
    {
        return [
            'mulai' => 'immutable_date',
            'selesai' => 'immutable_date',
            'bulan' => 'immutable_date',
        ];
    }

    /**
     * Tanpa bidang berarti agenda umum untuk semua bidang.
     */
    public function bidang(): BelongsToMany
    {
        return $this->belongsToMany(BidangLomba::class, 'agenda_bidang', 'agenda_id', 'bidang_id')->orderBy('urutan');
    }

    /**
     * Jenis jadwal untuk formulir: tanggal, bulan, atau menyusul.
     */
    public function jenisJadwal(): string
    {
        return $this->mulai ? 'tanggal' : ($this->bulan ? 'bulan' : 'menyusul');
    }

    public function awalBulan(): ?CarbonImmutable
    {
        return ($this->mulai ?? $this->bulan)?->startOfMonth();
    }

    /**
     * Teks waktu untuk ditampilkan, null bila jadwalnya menyusul.
     */
    public function labelWaktu(): ?string
    {
        if ($this->mulai) {
            return $this->mulai->translatedFormat('d F Y').($this->selesai && ! $this->selesai->isSameDay($this->mulai) ? ' sampai '.$this->selesai->translatedFormat('d F Y') : '');
        }

        return $this->bulan ? ($this->waktu ?? $this->bulan->translatedFormat('F Y')) : null;
    }
}
