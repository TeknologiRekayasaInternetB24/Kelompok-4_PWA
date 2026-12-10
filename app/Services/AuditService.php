<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Catat aksi penting. Jangan pernah memasukkan password atau token ke `$detail`.
     *
     * @param  array<string, mixed>  $detail
     */
    public function record(string $aksi, ?Model $subjek = null, array $detail = [], ?User $pelaku = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $pelaku?->id ?? Auth::id(),
            'aksi' => $aksi,
            'subjek_type' => $subjek ? $subjek::class : null,
            'subjek_id' => $subjek?->getKey(),
            'detail' => $detail ?: null,
            'ip' => Request::ip(),
        ]);
    }

    /**
     * @param  array{aksi?: ?string}  $filter
     */
    public function paginate(array $filter): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('pelaku')
            ->aksi($filter['aksi'] ?? null)
            ->latest('created_at')
            ->latest('id')
            ->paginate(config('aksara.paginasi.admin'))
            ->withQueryString();
    }
}
