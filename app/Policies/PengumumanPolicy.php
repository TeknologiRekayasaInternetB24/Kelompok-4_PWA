<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PengumumanPolicy
{
    /**
     * Publik hanya melihat pengumuman yang sudah terbit.
     */
    public function view(?User $user, Pengumuman $pengumuman): Response
    {
        return $pengumuman->isTerbit() || ($user?->isAdmin() ?? false)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Pengumuman $pengumuman): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Pengumuman $pengumuman): bool
    {
        return $user->isAdmin();
    }
}
