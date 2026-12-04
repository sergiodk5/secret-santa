<?php

namespace App\Actions\Invitations;

use App\Mail\InvitationMail;
use App\Models\Group;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendInvitation
{
    public const int VALID_FOR_DAYS = 30;

    public function handle(Group $group, User $inviter, string $email): Invitation
    {
        $token = Str::random(48);

        $invitation = $group->invitations()->updateOrCreate(
            ['email' => Str::lower($email)],
            [
                'invited_by_id' => $inviter->id,
                'token_hash' => Invitation::hashToken($token),
                'expires_at' => now()->addDays(self::VALID_FOR_DAYS),
            ],
        );

        if ($invitation->isAccepted()) {
            $invitation->forceFill(['accepted_at' => null])->save();
        }

        Mail::to($invitation->email)
            ->locale($group->locale)
            ->send(new InvitationMail($invitation, $token));

        return $invitation;
    }
}
