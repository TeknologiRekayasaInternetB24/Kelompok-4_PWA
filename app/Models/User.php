<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AlasanHapusAkun;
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
    protected $fillable = ['nama', 'email', 'password', 'nim_nip', 'program_studi', 'angkatan', 'peran_diminta'];

    /**
     * @var list<string>
     */
    protected $hidden = ['password', 'remember_token', 'ktm_path'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status_akun' => StatusAkun::class,
            'disetujui_pada' => 'datetime',
            'angkatan' => 'integer',
            'alasan_hapus' => AlasanHapusAkun::class,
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

    /**
     * @fitur Hapus akun: Super Admin yang menghapus akun ini.
     */
    public function penghapus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dihapus_oleh');
    }

    /**
     * @fitur Foto profil: alamat foto, atau null bila belum ada atau fitur dimatikan di Pengaturan.
     * Parameter v berganti saat foto diganti supaya browser tidak memakai salinan lama.
     */
    public function urlFoto(): ?string
    {
        if ($this->foto === null || ! config('aksara.privasi.foto_profil')) {
            return null;
        }

        return route('foto.show', ['user' => $this->id, 'v' => substr(md5($this->foto), 0, 8)]);
    }

    /**
     * Nama panggilan untuk sapaan: gelar depan (Dr., Ir.) dan gelar belakang (setelah koma) dibuang,
     * lalu diambil kata pertama. "Dr. Rina Pratiwi, S.T., M.T." menjadi "Rina".
     */
    public function namaSapaan(): string
    {
        $kata = collect(explode(' ', trim(explode(',', $this->nama)[0])))
            ->reject(fn (string $bagian): bool => $bagian === '' || str_ends_with($bagian, '.'));

        return $kata->first() ?? $this->nama;
    }

    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->nama, 0, 1));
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
