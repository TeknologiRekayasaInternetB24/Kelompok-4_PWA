<?php

declare(strict_types=1);

namespace App\Enums;

enum TimStatus: string
{
    use HasBadge;

    case Aktif = 'aktif';
    case Bubar = 'bubar';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Bubar => 'Bubar',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Aktif => 'success',
            self::Bubar => 'neutral',
        };
    }
}
