<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Peran;
use App\Models\Tim;
use App\Models\User;

class TimPolicy
{
    public function view(User $user, Tim $tim): bool
    {
        return $user->isAdmin() || $tim->isPembimbing($user) || $tim->isAnggotaDiterima($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPeran(Peran::Mahasiswa);
    }

    public function update(User $user, Tim $tim): bool
    {
        return $user->isAdmin() || $tim->isKetua($user);
    }

    public function invite(User $user, Tim $tim): bool
    {
        return $tim->isKetua($user);
    }

    public function assignPembimbing(User $user, Tim $tim): bool
    {
        return $user->isAdmin();
    }

    /**
     * Dosen menjadwalkan bimbingan hanya untuk tim binaannya.
     */
    public function schedule(User $user, Tim $tim): bool
    {
        return $tim->isPembimbing($user);
    }

    /**
     * Seluruh anggota diterima boleh mengunggah draf.
     */
    public function uploadDraf(User $user, Tim $tim): bool
    {
        return $tim->isAnggotaDiterima($user);
    }

    public function register(User $user, Tim $tim): bool
    {
        return $tim->isKetua($user);
    }
}
