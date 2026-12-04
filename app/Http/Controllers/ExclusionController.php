<?php

namespace App\Http\Controllers;

use App\Models\Exclusion;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExclusionController extends Controller
{
    public function store(Request $request, Group $group): RedirectResponse
    {
        Gate::authorize('manageExclusions', $group);

        $memberOfGroup = Rule::exists('memberships', 'id')->where('group_id', $group->id);

        $validated = $request->validate([
            'first_membership_id' => ['required', 'integer', $memberOfGroup],
            'second_membership_id' => ['required', 'integer', 'different:first_membership_id', $memberOfGroup],
        ], [
            'second_membership_id.different' => __('Pick two different people.'),
        ]);

        $pair = [
            'first_membership_id' => min($validated['first_membership_id'], $validated['second_membership_id']),
            'second_membership_id' => max($validated['first_membership_id'], $validated['second_membership_id']),
        ];

        if ($group->exclusions()->where($pair)->exists()) {
            throw ValidationException::withMessages([
                'second_membership_id' => __('These two are already kept apart.'),
            ]);
        }

        $group->exclusions()->create($pair);

        return back();
    }

    public function destroy(Group $group, Exclusion $exclusion): RedirectResponse
    {
        Gate::authorize('manageExclusions', $group);

        $exclusion->delete();

        return back();
    }
}
