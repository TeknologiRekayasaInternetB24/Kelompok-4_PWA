<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * @fitur Hapus akun: alasan wajib yang tercatat saat Super Admin menghapus akun.
 */
enum AlasanHapusAkun: string
{
    use HasBadge;

    case Lulus = 'lulus';
    case PindahTugas = 'pindah_tugas';
    case MengundurkanDiri = 'mengundurkan_diri';
    case TidakAktif = 'tidak_aktif';
    case AkunGanda = 'akun_ganda';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Lulus => 'Sudah lulus',
            self::PindahTugas => 'Pindah tugas atau keluar dari PENS',
            self::MengundurkanDiri => 'Mengundurkan diri dari AKSARA',
            self::TidakAktif => 'Lama tidak aktif',
            self::AkunGanda => 'Akun ganda',
            self::Lainnya => 'Alasan lain',
        };
    }

    public function tone(): string
    {
        return 'neutral';
    }
}
