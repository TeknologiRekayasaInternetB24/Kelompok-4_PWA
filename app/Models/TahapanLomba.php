<?php

declare(strict_types=1);

namespace App\Models;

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
