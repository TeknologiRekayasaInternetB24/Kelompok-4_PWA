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

    protected $fillable = ['lomba_id', 'tim_id', 'judul_karya', 'peringkat', 'tahun', 'bukti_path', 'ditampilkan', 'diverifikasi_oleh'];

    protected function casts(): array
    {
        return [
            'ditampilkan' => 'boolean',
            'tahun' => 'integer',
        ];
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'lomba_id');
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function scopeDitampilkan(Builder $query): void
    {
        $query->where('ditampilkan', true);
    }
}
