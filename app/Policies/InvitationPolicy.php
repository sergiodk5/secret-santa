<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    public function respond(User $user, Invitation $invitation, bool $openedInvitationLink = false): bool
    {
        return $invitation->isUsable()
            && ($openedInvitationLink || $invitation->isFor($user));
    }
}
