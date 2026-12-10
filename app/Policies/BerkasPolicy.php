<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Berkas;
use App\Models\User;

class BerkasPolicy
{
    /**
     * Anggota diterima tim, dosen pembimbing, dan admin.
     */
    public function download(User $user, Berkas $berkas): bool
    {
        $tim = $berkas->pendaftaran->tim;

        return $user->isAdmin() || $tim->isPembimbing($user) || $tim->isAnggotaDiterima($user);
    }

    public function delete(User $user, Berkas $berkas): bool
    {
        $pendaftaran = $berkas->pendaftaran;

        return $pendaftaran->tim->isKetua($user) && $pendaftaran->status->dapatDiubahMahasiswa();
    }
}
