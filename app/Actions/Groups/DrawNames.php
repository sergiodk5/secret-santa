<?php

namespace App\Actions\Groups;

use App\Enums\GroupStatus;
use App\Models\Exclusion;
use App\Models\Group;
use App\Notifications\NamesDrawn;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class DrawNames
{
    public const int MINIMUM_PEOPLE = 3;

    public function __construct(private PickMatches $pickMatches) {}

    public function handle(Group $group): void
    {
        $isRedraw = $group->isDrawn();

        /** @var list<int> $people */
        $people = $group->memberships()->pluck('id')->all();

        if (count($people) < self::MINIMUM_PEOPLE) {
            throw ValidationException::withMessages([
                'draw' => __('You need at least :count people to draw names.', ['count' => self::MINIMUM_PEOPLE]),
            ]);
        }

        $exclusions = array_values($group->exclusions()
            ->get()
            ->map(fn (Exclusion $exclusion) => [$exclusion->first_membership_id, $exclusion->second_membership_id])
            ->all());

        $matches = $this->pickMatches->handle($people, $exclusions) ?? throw ValidationException::withMessages([
            'draw' => __('These exclusions make a draw impossible. Remove some and try again.'),
        ]);

        DB::transaction(function () use ($group, $matches): void {
            $group->assignments()->delete();

            foreach ($matches as $giver => $receiver) {
                $group->assignments()->create([
                    'giver_membership_id' => $giver,
                    'receiver_membership_id' => $receiver,
                ]);
            }

            $group->forceFill(['status' => GroupStatus::Drawn, 'drawn_at' => now()])->save();
        });

        Notification::send($group->members()->get(), new NamesDrawn($group, $isRedraw));
    }
}
