<?php

declare(strict_types=1);

namespace App\Enums;

enum BimbinganStatus: string
{
    use HasBadge;

    case Dijadwalkan = 'dijadwalkan';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'Dijadwalkan',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Dijadwalkan => 'info',
            self::Selesai => 'success',
            self::Dibatalkan => 'neutral',
        };
    }
}
