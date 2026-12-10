<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PeranTim;
use App\Enums\StatusUndangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaTim extends Model
{
    use HasFactory;

    protected $table = 'anggota_tim';

    protected $fillable = ['tim_id', 'user_id', 'peran_tim', 'status_undangan'];

    protected function casts(): array
    {
        return [
            'peran_tim' => PeranTim::class,
            'status_undangan' => StatusUndangan::class,
        ];
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeMenunggu(Builder $query): void
    {
        $query->where('status_undangan', StatusUndangan::Menunggu->value);
    }
}
