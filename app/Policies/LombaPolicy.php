<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\LombaStatus;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LombaPolicy
{
    /**
     * Publik hanya melihat lomba non-draf; admin melihat semua.
     */
    public function view(?User $user, Lomba $lomba): Response
    {
        return $lomba->status !== LombaStatus::Draf || ($user?->isAdmin() ?? false)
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

    public function update(User $user, Lomba $lomba): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Lomba $lomba): bool
    {
        return $user->isAdmin();
    }
}
