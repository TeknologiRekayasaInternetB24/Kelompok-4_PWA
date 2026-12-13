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

    /**
     * @fitur Hapus akun: hanya Super Admin. Larangan menghapus akun sendiri dijaga PenggunaService::hapus().
     */
    public function delete(User $user, User $target): bool
    {
        return $user->isSuperAdmin();
    }

    public function restore(User $user, User $target): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * @fitur KTM saat minta akun: hanya admin yang boleh menyetujui akun itu yang boleh melihat KTM-nya.
     */
    public function viewKtm(User $user, User $target): bool
    {
        return $this->approve($user, $target);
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
