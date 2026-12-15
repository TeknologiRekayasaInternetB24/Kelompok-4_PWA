<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LombaStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lomba extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lomba';

    protected $fillable = [
        'bidang_id', 'kategori', 'nama', 'slug', 'penyelenggara', 'jenjang', 'tahun',
        'deskripsi', 'syarat', 'panduan', 'link_resmi', 'atribut', 'status', 'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'status' => LombaStatus::class,
            'atribut' => 'array',
            'tahun' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(BidangLomba::class, 'bidang_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function tahapan(): HasMany
    {
        return $this->hasMany(TahapanLomba::class, 'lomba_id')->orderBy('urutan')->orderBy('mulai');
    }

    public function tenggatBerikutnya(): HasOne
    {
        return $this->hasOne(TahapanLomba::class, 'lomba_id')
            ->where('is_tenggat', true)
            ->whereDate('mulai', '>=', today())
            ->orderBy('mulai');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'lomba_id');
    }

    public function pengumuman(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'lomba_id');
    }

    public function isDibuka(): bool
    {
        return $this->status === LombaStatus::Dibuka;
    }

    public function scopePublik(Builder $query): void
    {
        $query->whereIn('status', array_map(fn (LombaStatus $s): string => $s->value, LombaStatus::publik()));
    }

    public function scopeDibuka(Builder $query): void
    {
        $query->where('status', LombaStatus::Dibuka->value);
    }

    /**
     * @param  array{bidang?: ?string, status?: ?string, jenjang?: ?string, q?: ?string}  $filter
     */
    public function scopeFilter(Builder $query, array $filter): void
    {
        $query
            ->when($filter['bidang'] ?? null, fn (Builder $q, string $slug) => $q->whereHas('bidang', fn (Builder $b) => $b->where('slug', $slug)))
            ->when($filter['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filter['jenjang'] ?? null, fn (Builder $q, string $jenjang) => $q->where('jenjang', $jenjang))
            ->when($filter['q'] ?? null, function (Builder $q, string $kata): void {
                $like = '%'.mb_strtolower($kata).'%';
                $q->where(fn (Builder $w) => $w->whereRaw('LOWER(nama) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(penyelenggara) LIKE ?', [$like]));
            });
    }
}
