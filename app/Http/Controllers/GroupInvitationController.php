<?php

namespace App\Http\Controllers;

use App\Actions\Invitations\SendInvitation;
use App\Http\Requests\StoreInvitationsRequest;
use App\Models\Group;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class GroupInvitationController extends Controller
{
    public function store(StoreInvitationsRequest $request, Group $group, SendInvitation $sendInvitation): RedirectResponse
    {
        $memberEmails = $group->members()->pluck('email')->map(fn (string $email) => mb_strtolower($email));

        $newEmails = collect($request->emails())->reject(fn (string $email) => $memberEmails->contains($email));

        $newEmails->each(fn (string $email) => $sendInvitation->handle($group, $request->user(), $email));

        $sentCount = $newEmails->count();
        $alreadyInGroupCount = count($request->emails()) - $sentCount;

        $message = trans_choice('{0} No new invitations sent.|{1} 1 invitation sent.|[2,*] :count invitations sent.', $sentCount, ['count' => $sentCount]);

        if ($alreadyInGroupCount > 0) {
            $message .= ' '.trans_choice('{1} 1 person is already in the group.|[2,*] :count people are already in the group.', $alreadyInGroupCount, ['count' => $alreadyInGroupCount]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back();
    }

    public function resend(Request $request, Group $group, Invitation $invitation, SendInvitation $sendInvitation): RedirectResponse
    {
        Gate::authorize('invite', $group);

        $sendInvitation->handle($group, $request->user(), $invitation->email);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Invitation sent again to :email.', ['email' => $invitation->email])]);

        return back();
    }

    public function destroy(Group $group, Invitation $invitation): RedirectResponse
    {
        Gate::authorize('invite', $group);

        $invitation->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Invitation cancelled.')]);

        return back();
    }
}
