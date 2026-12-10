<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AnggotaTim;
use App\Models\User;

class AnggotaTimPolicy
{
    /**
     * Hanya mahasiswa yang diundang yang dapat menjawab undangan.
     */
    public function respond(User $user, AnggotaTim $anggota): bool
    {
        return $anggota->user_id === $user->id;
    }

    public function delete(User $user, AnggotaTim $anggota): bool
    {
        return $anggota->tim->isKetua($user) || $user->isAdmin();
    }
}
