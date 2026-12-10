<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BimbinganStatus;
use App\Enums\BimbinganTipe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bimbingan extends Model
{
    use HasFactory;

    protected $table = 'bimbingan';

    protected $fillable = ['tim_id', 'dosen_id', 'jadwal', 'tipe', 'lokasi_atau_link', 'status', 'catatan'];

    protected function casts(): array
    {
        return [
            'jadwal' => 'datetime',
            'tipe' => BimbinganTipe::class,
            'status' => BimbinganStatus::class,
        ];
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function draf(): HasMany
    {
        return $this->hasMany(Draf::class, 'bimbingan_id');
    }

    public function scopeMendatang(Builder $query): void
    {
        $query->where('jadwal', '>=', now())
            ->where('status', BimbinganStatus::Dijadwalkan->value)
            ->orderBy('jadwal');
    }
}
