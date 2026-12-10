<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UmpanBalikStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Umpan balik tidak pernah dihapus agar riwayat revisi utuh.
 */
class UmpanBalik extends Model
{
    use HasFactory;

    protected $table = 'umpan_balik';

    protected $fillable = ['draf_id', 'dosen_id', 'isi', 'status'];

    protected function casts(): array
    {
        return [
            'status' => UmpanBalikStatus::class,
        ];
    }

    public function draf(): BelongsTo
    {
        return $this->belongsTo(Draf::class, 'draf_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }
}
