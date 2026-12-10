<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pendaftaran;
use App\Models\User;

class PendaftaranPolicy
{
    public function view(User $user, Pendaftaran $pendaftaran): bool
    {
        $tim = $pendaftaran->tim;

        return $user->isAdmin() || $tim->isPembimbing($user) || $tim->isAnggotaDiterima($user);
    }

    /**
     * Ketua mengubah berkas dan mengajukan selama belum terverifikasi.
     */
    public function update(User $user, Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->tim->isKetua($user) && $pendaftaran->status->dapatDiubahMahasiswa();
    }

    public function verify(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isAdmin() || $pendaftaran->tim->isPembimbing($user);
    }

    public function export(User $user): bool
    {
        return $user->isAdmin();
    }
}
