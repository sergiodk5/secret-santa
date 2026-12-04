<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function view(User $user, Assignment $assignment): bool
    {
        if ($assignment->isGivenBy($user)) {
            return true;
        }

        return $assignment->group->isRevealed() && $assignment->group->hasMember($user);
    }

    public function message(User $user, Assignment $assignment): bool
    {
        return $assignment->isGivenBy($user) || $assignment->isReceivedBy($user);
    }
}
