<?php

namespace App\Http\Controllers;

use App\Actions\Groups\CreateGroup;
use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Group;
use App\Models\Invitation;
use App\Models\Membership;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GroupController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $groups = $user->groups()
            ->with('owner:id,name')
            ->withCount([
                'memberships',
                'memberships as ready_memberships_count' => fn (Builder $query) => $query->whereNotNull('wishlist_ready_at'),
            ])
            ->orderByDesc('groups.created_at')
            ->orderByDesc('groups.id')
            ->get();

        [$ownedGroups, $joinedGroups] = $groups->partition(fn (Group $group) => $group->isOwnedBy($user));

        $invitations = Invitation::query()
            ->usable()
            ->where('email', Str::lower($user->email))
            ->with('group.owner:id,name', 'inviter:id,name')
            ->latest()
            ->get()
            ->map(fn (Invitation $invitation) => [
                'id' => $invitation->id,
                'inviter_name' => $invitation->inviter->name,
                'group' => $this->summary($invitation->group->loadCount([
                    'memberships',
                    'memberships as ready_memberships_count' => fn (Builder $query) => $query->whereNotNull('wishlist_ready_at'),
                ])),
            ]);

        return Inertia::render('groups/Index', [
            'invitations' => $invitations,
            'ownedGroups' => $ownedGroups->map($this->summary(...))->values(),
            'joinedGroups' => $joinedGroups->map($this->summary(...))->values(),
            'currencies' => config('app.supported_currencies'),
            'locales' => config('app.supported_locales'),
        ]);
    }

    public function store(StoreGroupRequest $request, CreateGroup $createGroup): RedirectResponse
    {
        $group = $createGroup->handle($request->user(), $request->groupAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Group created.')]);

        return to_route('groups.show', $group);
    }

    public function show(Request $request, Group $group): Response
    {
        $group->load('owner:id,name')->loadCount([
            'memberships',
            'memberships as ready_memberships_count' => fn (Builder $query) => $query->whereNotNull('wishlist_ready_at'),
        ]);

        $members = $group->memberships()
            ->with('user:id,name')
            ->get()
            ->sortBy(fn (Membership $membership) => [$membership->user_id !== $group->owner_id, $membership->user->name])
            ->map(fn (Membership $membership) => [
                'id' => $membership->id,
                'name' => $membership->user->name,
                'is_owner' => $membership->user_id === $group->owner_id,
                'is_you' => $membership->user_id === $request->user()->id,
                'wishlist_ready' => $membership->isWishlistReady(),
                'can_remove' => $request->user()->can('removeMember', [$group, $membership]),
            ])
            ->values();

        $myMembership = $group->membershipFor($request->user())->loadCount('wishlistItems');

        $canInvite = $request->user()->can('invite', $group);

        $invitations = $canInvite
            ? $group->invitations()->pending()->latest('updated_at')->get()->map(fn (Invitation $invitation) => [
                'id' => $invitation->id,
                'email' => $invitation->email,
                'sent_at' => $invitation->updated_at?->toIso8601String(),
                'expired' => $invitation->isExpired(),
            ])
            : [];

        return Inertia::render('groups/Show', [
            'group' => $this->summary($group),
            'members' => $members,
            'invitations' => $invitations,
            'myWishlist' => [
                'items_count' => $myMembership->wishlist_items_count,
                'ready' => $myMembership->isWishlistReady(),
            ],
            'can' => [
                'update' => $request->user()->can('update', $group),
                'delete' => $request->user()->can('delete', $group),
                'invite' => $canInvite,
                'leave' => $request->user()->can('leave', $group),
            ],
            'currencies' => config('app.supported_currencies'),
            'locales' => config('app.supported_locales'),
        ]);
    }

    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->groupAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Group updated.')]);

        return to_route('groups.show', $group);
    }

    public function destroy(Group $group): RedirectResponse
    {
        Gate::authorize('delete', $group);

        $group->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Group deleted.')]);

        return to_route('groups.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(Group $group): array
    {
        return [
            'id' => $group->id,
            'name' => $group->name,
            'budget_amount' => $group->budget_amount,
            'budget_currency' => $group->budget_currency,
            'gift_date' => $group->gift_date?->toDateString(),
            'locale' => $group->locale,
            'status' => $group->status->value,
            'owner_name' => $group->owner->name,
            'members_count' => $group->memberships_count,
            'ready_count' => $group->ready_memberships_count,
        ];
    }
}
