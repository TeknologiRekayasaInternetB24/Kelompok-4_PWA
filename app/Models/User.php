<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Enums\StatusUndangan;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $table = 'users';

    /**
     * Status akun dan peran sengaja tidak fillable: hanya diubah oleh Service admin.
     *
     * @var list<string>
     */
    protected $fillable = ['nama', 'email', 'password', 'nim_nip', 'peran_diminta'];

    /**
     * @var list<string>
     */
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status_akun' => StatusAkun::class,
            'disetujui_pada' => 'datetime',
        ];
    }

    public function peran(): ?Peran
    {
        $name = $this->getRoleNames()->first();

        return $name ? Peran::tryFrom($name) : null;
    }

    public function hasPeran(Peran ...$peran): bool
    {
        return $this->hasAnyRole(array_map(fn (Peran $p): string => $p->value, $peran));
    }

    public function isAdmin(): bool
    {
        return $this->hasPeran(Peran::Admin, Peran::SuperAdmin);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasPeran(Peran::SuperAdmin);
    }

    public function isAktif(): bool
    {
        return $this->status_akun === StatusAkun::Aktif;
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function keanggotaan(): HasMany
    {
        return $this->hasMany(AnggotaTim::class, 'user_id');
    }

    /**
     * Tim tempat pengguna berstatus anggota diterima.
     */
    public function tim(): BelongsToMany
    {
        return $this->belongsToMany(Tim::class, 'anggota_tim', 'user_id', 'tim_id')
            ->withPivot(['peran_tim', 'status_undangan'])
            ->wherePivot('status_undangan', StatusUndangan::Diterima->value)
            ->withTimestamps();
    }

    public function timBinaan(): HasMany
    {
        return $this->hasMany(Tim::class, 'dosen_pembimbing_id');
    }

    public function scopeStatus(Builder $query, StatusAkun $status): void
    {
        $query->where('status_akun', $status->value);
    }

    public function scopeBerperan(Builder $query, Peran $peran): void
    {
        $query->role($peran->value);
    }

    public function scopeCari(Builder $query, ?string $kata): void
    {
        if (blank($kata)) {
            return;
        }

        $like = '%'.mb_strtolower($kata).'%';
        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw('LOWER(nama) LIKE ?', [$like])
                ->orWhereRaw('LOWER(email) LIKE ?', [$like])
                ->orWhereRaw('LOWER(nim_nip) LIKE ?', [$like]);
        });
    }
}
