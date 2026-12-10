<?php

declare(strict_types=1);

namespace App\Enums;

enum BimbinganTipe: string
{
    use HasBadge;

    case Online = 'online';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online',
            self::Offline => 'Offline',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Online => 'info',
            self::Offline => 'neutral',
        };
    }
}
