<?php

declare(strict_types=1);

namespace App\Enums;

enum PendaftaranStatus: string
{
    use HasBadge;

    case Draf = 'draf';
    case Diajukan = 'diajukan';
    case Terverifikasi = 'terverifikasi';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Diajukan => 'Diajukan',
            self::Terverifikasi => 'Terverifikasi',
            self::Ditolak => 'Ditolak',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Draf => 'neutral',
            self::Diajukan => 'info',
            self::Terverifikasi => 'success',
            self::Ditolak => 'danger',
        };
    }

    /**
     * Ketua tim masih boleh mengubah berkas dan mengajukan ulang pada status ini.
     */
    public function dapatDiubahMahasiswa(): bool
    {
        return in_array($this, [self::Draf, self::Ditolak], true);
    }
}
