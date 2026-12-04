<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    public function respond(User $user, Invitation $invitation): bool
    {
        return $invitation->isUsable() && $invitation->isFor($user);
    }
}
