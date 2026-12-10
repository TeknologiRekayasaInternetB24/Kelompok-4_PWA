<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Bimbingan;
use App\Models\User;

class BimbinganPolicy
{
    public function view(User $user, Bimbingan $bimbingan): bool
    {
        return $user->isAdmin() || $bimbingan->dosen_id === $user->id || $bimbingan->tim->isAnggotaDiterima($user);
    }

    public function update(User $user, Bimbingan $bimbingan): bool
    {
        return $bimbingan->dosen_id === $user->id && $bimbingan->tim->isPembimbing($user);
    }
}
