<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin tidak boleh menyentuh akun super admin.
     */
    public function update(User $user, User $target): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        return ! $target->isSuperAdmin() || $user->isSuperAdmin();
    }

    public function approve(User $user, User $target): bool
    {
        return $this->update($user, $target);
    }

    public function viewLog(User $user): bool
    {
        return $user->isAdmin();
    }

    public function manageSettings(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
