<?php

namespace App\Http\Controllers;

use App\Actions\Invitations\AcceptInvitation;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;
use Inertia\Inertia;
use Inertia\Response;

class InvitationController extends Controller
{
    public const string SESSION_KEY = 'opened_invitation_id';

    public function show(Request $request, string $token): Response
    {
        $invitation = Invitation::findByToken($token);

        if ($invitation === null) {
            return Inertia::render('invitations/Show', ['state' => 'invalid', 'invitation' => null]);
        }

        $invitation->load('group.owner', 'inviter');
        $group = $invitation->group;
        $user = $request->user();

        $request->session()->put(self::SESSION_KEY, $invitation->id);

        if ($user === null) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return Inertia::render('invitations/Show', [
            'state' => match (true) {
                $user !== null && $group->hasMember($user) => 'member',
                $invitation->isAccepted() => 'accepted',
                $invitation->isExpired() => 'expired',
                ! $group->isOpen() => 'closed',
                default => 'pending',
            },
            'invitation' => [
                'id' => $invitation->id,
                'email' => $invitation->email,
                'group_id' => $group->id,
                'group_name' => $group->name,
                'inviter_name' => $invitation->inviter->name,
                'budget' => Number::currency($group->budget_amount / 100, $group->budget_currency, app()->getLocale()),
                'gift_date' => $group->gift_date?->toDateString(),
            ],
        ]);
    }

    public function accept(Request $request, Invitation $invitation, AcceptInvitation $acceptInvitation): RedirectResponse
    {
        Gate::authorize('respond', [$invitation, $this->openedLink($request, $invitation)]);

        $acceptInvitation->handle($invitation, $request->user());
        $request->session()->forget(self::SESSION_KEY);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Welcome to “:name”!', ['name' => $invitation->group->name])]);

        return to_route('groups.show', $invitation->group);
    }

    public function decline(Request $request, Invitation $invitation): RedirectResponse
    {
        Gate::authorize('respond', [$invitation, $this->openedLink($request, $invitation)]);

        $invitation->delete();
        $request->session()->forget(self::SESSION_KEY);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Invitation declined.')]);

        return to_route('groups.index');
    }

    private function openedLink(Request $request, Invitation $invitation): bool
    {
        return $request->session()->get(self::SESSION_KEY) === $invitation->id;
    }
}
