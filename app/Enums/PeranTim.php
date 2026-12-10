<?php

declare(strict_types=1);

namespace App\Enums;

enum PeranTim: string
{
    use HasBadge;

    case Ketua = 'ketua';
    case Anggota = 'anggota';

    public function label(): string
    {
        return match ($this) {
            self::Ketua => 'Ketua',
            self::Anggota => 'Anggota',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Ketua => 'info',
            self::Anggota => 'neutral',
        };
    }
}
