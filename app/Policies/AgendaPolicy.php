<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Agenda;
use App\Models\User;

class AgendaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin();
    }
}
