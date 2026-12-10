<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusUndangan;
use App\Enums\TimStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tim extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tim';

    protected $fillable = ['nama', 'bidang_id', 'ketua_id', 'dosen_pembimbing_id', 'status'];

    protected function casts(): array
    {
        return [
            'status' => TimStatus::class,
        ];
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(BidangLomba::class, 'bidang_id');
    }

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function dosenPembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_pembimbing_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaTim::class, 'tim_id');
    }

    public function anggotaDiterima(): HasMany
    {
        return $this->anggota()->where('status_undangan', StatusUndangan::Diterima->value);
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'tim_id');
    }

    public function bimbingan(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'tim_id');
    }

    public function draf(): HasMany
    {
        return $this->hasMany(Draf::class, 'tim_id');
    }

    public function isKetua(User $user): bool
    {
        return $this->ketua_id === $user->id;
    }

    public function isAnggotaDiterima(User $user): bool
    {
        return $this->anggotaDiterima()->where('user_id', $user->id)->exists();
    }

    public function isPembimbing(User $user): bool
    {
        return $this->dosen_pembimbing_id !== null && $this->dosen_pembimbing_id === $user->id;
    }

    public function scopeMilikAnggota(Builder $query, User $user): void
    {
        $query->whereHas('anggotaDiterima', fn (Builder $a) => $a->where('user_id', $user->id));
    }

    public function scopeBinaan(Builder $query, User $dosen): void
    {
        $query->where('dosen_pembimbing_id', $dosen->id);
    }

    public function scopeBidang(Builder $query, ?string $slug): void
    {
        $query->when($slug, fn (Builder $q, string $s) => $q->whereHas('bidang', fn (Builder $b) => $b->where('slug', $s)));
    }
}
