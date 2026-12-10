<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengumuman extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengumuman';

    protected $fillable = ['penulis_id', 'lomba_id', 'judul', 'isi', 'terbit_pada', 'disematkan'];

    protected function casts(): array
    {
        return [
            'terbit_pada' => 'datetime',
            'disematkan' => 'boolean',
        ];
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'lomba_id');
    }

    public function isTerbit(): bool
    {
        return $this->terbit_pada !== null && $this->terbit_pada->lte(now());
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->whereNotNull('terbit_pada')->where('terbit_pada', '<=', now());
    }

    public function scopeUrutPublik(Builder $query): void
    {
        $query->orderByDesc('disematkan')->orderByDesc('terbit_pada');
    }
}
