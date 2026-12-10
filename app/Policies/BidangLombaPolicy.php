<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BidangLomba;
use App\Models\User;

class BidangLombaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, BidangLomba $bidang): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, BidangLomba $bidang): bool
    {
        return $user->isAdmin();
    }
}
