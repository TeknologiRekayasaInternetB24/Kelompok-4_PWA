<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahapanLomba extends Model
{
    use HasFactory;

    protected $table = 'tahapan_lomba';

    protected $fillable = ['lomba_id', 'nama_tahap', 'mulai', 'selesai', 'is_tenggat', 'urutan', 'keterangan'];

    protected function casts(): array
    {
        return [
            'mulai' => 'immutable_date',
            'selesai' => 'immutable_date',
            'is_tenggat' => 'boolean',
        ];
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'lomba_id');
    }

    /**
     * Jarak tahapan dari hari ini dalam kalimat pendek: "Hari ini", "Besok", "5 hari lagi",
     * "Sedang berlangsung", atau "Sudah lewat".
     */
    public function labelJarak(): string
    {
        $hariIni = CarbonImmutable::today();
        $akhir = $this->selesai ?? $this->mulai;

        if ($akhir->lt($hariIni)) {
            return 'Sudah lewat';
        }

        if ($this->mulai->lt($hariIni)) {
            return 'Sedang berlangsung';
        }

        $sisa = (int) $hariIni->diffInDays($this->mulai);

        return match ($sisa) {
            0 => 'Hari ini',
            1 => 'Besok',
            default => "{$sisa} hari lagi",
        };
    }

    public function scopeTenggat(Builder $query): void
    {
        $query->where('is_tenggat', true);
    }

    public function scopeMendatang(Builder $query): void
    {
        $query->whereDate('mulai', '>=', today())->orderBy('mulai');
    }

    /**
     * Tahapan yang beririsan dengan rentang tanggal.
     */
    public function scopeDalamRentang(Builder $query, string $awal, string $akhir): void
    {
        $query->where(function (Builder $q) use ($awal, $akhir): void {
            $q->whereBetween('mulai', [$awal, $akhir])
                ->orWhere(fn (Builder $w) => $w->where('mulai', '<', $awal)->where('selesai', '>=', $awal));
        });
    }

    public function scopeLombaPublik(Builder $query): void
    {
        $query->whereHas('lomba', fn (Builder $l) => $l->publik());
    }
}
