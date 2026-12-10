<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusAkun: string
{
    use HasBadge;

    case Menunggu = 'menunggu';
    case Aktif = 'aktif';
    case Nonaktif = 'nonaktif';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Aktif => 'Aktif',
            self::Nonaktif => 'Nonaktif',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Menunggu => 'warning',
            self::Aktif => 'success',
            self::Nonaktif => 'danger',
        };
    }
}
