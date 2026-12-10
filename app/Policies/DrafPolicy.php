<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Draf;
use App\Models\User;

class DrafPolicy
{
    public function view(User $user, Draf $draf): bool
    {
        $tim = $draf->tim;

        return $user->isAdmin() || $tim->isPembimbing($user) || $tim->isAnggotaDiterima($user);
    }

    public function download(User $user, Draf $draf): bool
    {
        return $this->view($user, $draf);
    }

    /**
     * Umpan balik hanya oleh dosen pembimbing tim itu.
     */
    public function review(User $user, Draf $draf): bool
    {
        return $draf->tim->isPembimbing($user);
    }
}
