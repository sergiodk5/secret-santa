<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssignmentPolicy
{
    public function view(User $user, Assignment $assignment): bool
    {
        if ($assignment->isGivenBy($user)) {
            return true;
        }

        return $assignment->group->isRevealed() && $assignment->group->hasMember($user);
    }

    public function message(User $user, Assignment $assignment): Response
    {
        return $assignment->isGivenBy($user) || $assignment->isReceivedBy($user)
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
