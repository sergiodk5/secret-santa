<?php

namespace App\Http\Controllers;

use App\Actions\Groups\DrawNames;
use App\Enums\GroupStatus;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DrawController extends Controller
{
    public function store(Group $group, DrawNames $drawNames): RedirectResponse
    {
        Gate::authorize('draw', $group);

        $drawNames->handle($group);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Names are drawn! Everyone got an email.')]);

        return to_route('groups.show', $group);
    }

    public function reveal(Group $group): RedirectResponse
    {
        Gate::authorize('reveal', $group);

        $group->forceFill(['status' => GroupStatus::Revealed])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('All matches are revealed.')]);

        return to_route('groups.show', $group);
    }
}
