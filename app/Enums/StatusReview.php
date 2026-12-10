<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusReview: string
{
    use HasBadge;

    case Menunggu = 'menunggu';
    case PerluRevisi = 'perlu_revisi';
    case Disetujui = 'disetujui';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu review',
            self::PerluRevisi => 'Perlu revisi',
            self::Disetujui => 'Disetujui',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Menunggu => 'warning',
            self::PerluRevisi => 'danger',
            self::Disetujui => 'success',
        };
    }
}
