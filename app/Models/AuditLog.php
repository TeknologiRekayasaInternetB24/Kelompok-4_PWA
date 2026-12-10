<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'audit_logs';

    protected $fillable = ['user_id', 'aksi', 'subjek_type', 'subjek_id', 'detail', 'ip'];

    protected function casts(): array
    {
        return [
            'detail' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function subjekLabel(): string
    {
        return $this->subjek_type ? class_basename($this->subjek_type).' #'.$this->subjek_id : '-';
    }

    public function scopeAksi(Builder $query, ?string $aksi): void
    {
        $query->when($aksi, fn (Builder $q, string $a) => $q->where('aksi', 'like', $a.'%'));
    }
}
