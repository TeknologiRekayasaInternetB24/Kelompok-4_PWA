<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum status yang ditampilkan sebagai badge (label + nada warna).
 */
trait HasBadge
{
    abstract public function label(): string;

    /**
     * Nada warna: success, warning, danger, info, neutral.
     */
    abstract public function tone(): string;

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
