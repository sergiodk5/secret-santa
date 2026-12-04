<?php

namespace App\Actions\Groups;

use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateGroup
{
    /**
     * @param  array{name: string, budget_amount: int, budget_currency: string, gift_date: string|null, locale: string}  $attributes
     */
    public function handle(User $owner, array $attributes): Group
    {
        return DB::transaction(function () use ($owner, $attributes): Group {
            $group = $owner->ownedGroups()->create($attributes);

            $group->memberships()->create(['user_id' => $owner->id]);

            return $group;
        });
    }
}
