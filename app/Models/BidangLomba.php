<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function scopeUrut(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('nama');
    }
}
