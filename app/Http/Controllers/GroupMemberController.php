<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Membership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class GroupMemberController extends Controller
{
    public function destroy(Group $group, Membership $membership): RedirectResponse
    {
        Gate::authorize('removeMember', [$group, $membership]);

        $name = $membership->user->name;
        $membership->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':name was removed from the group.', ['name' => $name])]);

        return back();
    }

    public function leave(Request $request, Group $group): RedirectResponse
    {
        Gate::authorize('leave', $group);

        $group->memberships()->whereBelongsTo($request->user())->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('You left “:name”.', ['name' => $group->name])]);

        return to_route('groups.index');
    }
}
