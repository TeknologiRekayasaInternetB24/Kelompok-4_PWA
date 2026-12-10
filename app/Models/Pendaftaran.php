<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PendaftaranStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendaftaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pendaftaran';

    protected $fillable = ['tim_id', 'lomba_id', 'status', 'catatan', 'diajukan_pada', 'diverifikasi_oleh', 'diverifikasi_pada'];

    protected function casts(): array
    {
        return [
            'status' => PendaftaranStatus::class,
            'diajukan_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'lomba_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class, 'pendaftaran_id');
    }

    /**
     * Jenis berkas wajib (dari config) yang belum diunggah.
     *
     * @return array<int, string>
     */
    public function jenisBerkasWajibKurang(): array
    {
        $wajib = collect(config('aksara.berkas.jenis'))->filter(fn (array $j): bool => $j['wajib'])->keys();
        $ada = $this->berkas()->pluck('jenis');

        return $wajib->diff($ada)->values()->all();
    }

    public function berkasWajibLengkap(): bool
    {
        return $this->jenisBerkasWajibKurang() === [];
    }

    public function scopeStatus(Builder $query, ?string $status): void
    {
        $query->when($status, fn (Builder $q, string $s) => $q->where('status', $s));
    }

    public function scopeLomba(Builder $query, ?int $lombaId): void
    {
        $query->when($lombaId, fn (Builder $q, int $id) => $q->where('lomba_id', $id));
    }

    public function scopeTimBinaan(Builder $query, User $dosen): void
    {
        $query->whereHas('tim', fn (Builder $t) => $t->binaan($dosen));
    }
}
