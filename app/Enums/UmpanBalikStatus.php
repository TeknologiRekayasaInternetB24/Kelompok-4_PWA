<?php

declare(strict_types=1);

namespace App\Enums;

enum UmpanBalikStatus: string
{
    use HasBadge;

    case Revisi = 'revisi';
    case Disetujui = 'disetujui';

    public function label(): string
    {
        return match ($this) {
            self::Revisi => 'Revisi',
            self::Disetujui => 'Disetujui',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Revisi => 'danger',
            self::Disetujui => 'success',
        };
    }

    public function statusReview(): StatusReview
    {
        return match ($this) {
            self::Revisi => StatusReview::PerluRevisi,
            self::Disetujui => StatusReview::Disetujui,
        };
    }
}
