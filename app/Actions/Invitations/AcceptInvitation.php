<?php

namespace App\Actions\Invitations;

use App\Models\Invitation;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AcceptInvitation
{
    public function handle(Invitation $invitation, User $user): Membership
    {
        return DB::transaction(function () use ($invitation, $user): Membership {
            $membership = $invitation->group->memberships()->firstOrCreate(['user_id' => $user->id]);

            $invitation->forceFill(['accepted_at' => now()])->save();

            return $membership;
        });
    }
}
