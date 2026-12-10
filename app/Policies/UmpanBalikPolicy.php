<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\UmpanBalik;
use App\Models\User;

class UmpanBalikPolicy
{
    /**
     * Umpan balik tidak pernah dapat dihapus, termasuk oleh Super Admin.
     */
    public function delete(User $user, UmpanBalik $umpanBalik): bool
    {
        return false;
    }

    public function update(User $user, UmpanBalik $umpanBalik): bool
    {
        return false;
    }
}
