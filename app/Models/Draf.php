<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Draf extends Model
{
    use HasFactory;

    protected $table = 'draf';

    protected $fillable = ['tim_id', 'bimbingan_id', 'versi', 'judul', 'nama_asli', 'path', 'mime', 'ukuran', 'diunggah_oleh', 'status_review'];

    protected $hidden = ['path'];

    protected function casts(): array
    {
        return [
            'status_review' => StatusReview::class,
            'versi' => 'integer',
        ];
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function bimbingan(): BelongsTo
    {
        return $this->belongsTo(Bimbingan::class, 'bimbingan_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function umpanBalik(): HasMany
    {
        return $this->hasMany(UmpanBalik::class, 'draf_id')->latest();
    }

    public function scopeMenungguReview(Builder $query): void
    {
        $query->where('status_review', StatusReview::Menunggu->value);
    }
}
