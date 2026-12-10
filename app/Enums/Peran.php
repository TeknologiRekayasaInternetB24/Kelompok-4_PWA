<?php

declare(strict_types=1);

namespace App\Enums;

enum Peran: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Dosen = 'dosen';
    case Mahasiswa = 'mahasiswa';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Dosen => 'Dosen',
            self::Mahasiswa => 'Mahasiswa',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::SuperAdmin, self::Admin => 'admin.dashboard',
            self::Dosen => 'dosen.dashboard',
            self::Mahasiswa => 'mahasiswa.dashboard',
        };
    }

    /**
     * Peran yang boleh diminta lewat form permintaan akun.
     *
     * @return array<string, string>
     */
    public static function dapatDiminta(): array
    {
        return [
            self::Mahasiswa->value => self::Mahasiswa->label(),
            self::Dosen->value => self::Dosen->label(),
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
