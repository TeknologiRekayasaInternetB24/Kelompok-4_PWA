<?php

declare(strict_types=1);

namespace App\Enums;

enum LombaStatus: string
{
    use HasBadge;

    case Draf = 'draf';
    case Dibuka = 'dibuka';
    case Ditutup = 'ditutup';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Dibuka => 'Dibuka',
            self::Ditutup => 'Ditutup',
            self::Selesai => 'Selesai',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Draf => 'neutral',
            self::Dibuka => 'success',
            self::Ditutup => 'warning',
            self::Selesai => 'info',
        };
    }

    /**
     * Status yang boleh tampil di halaman publik.
     *
     * @return array<int, self>
     */
    public static function publik(): array
    {
        return [self::Dibuka, self::Ditutup, self::Selesai];
    }
}
