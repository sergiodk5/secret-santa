<?php

use App\Models\Assignment;
use App\Models\Group;
use App\Models\Membership;
use App\Models\User;

test('only the giver can see a match before the reveal', function () {
    $assignment = Assignment::factory()->create();
    $giver = $assignment->giver->user;
    $receiver = $assignment->receiver->user;
    $owner = $assignment->group->owner;

    expect($giver->can('view', $assignment))->toBeTrue()
        ->and($receiver->can('view', $assignment))->toBeFalse()
        ->and($owner->can('view', $assignment))->toBeFalse();
});

test('every member can see a match after the reveal', function () {
    $assignment = Assignment::factory()->for(Group::factory()->revealed())->create();
    $member = Membership::factory()->for($assignment->group)->create()->user;

    expect($member->can('view', $assignment))->toBeTrue()
        ->and(User::factory()->create()->can('view', $assignment))->toBeFalse();
});

test('only the giver and receiver can message each other', function () {
    $assignment = Assignment::factory()->create();
    $otherMember = Membership::factory()->for($assignment->group)->create()->user;

    expect($assignment->giver->user->can('message', $assignment))->toBeTrue()
        ->and($assignment->receiver->user->can('message', $assignment))->toBeTrue()
        ->and($otherMember->can('message', $assignment))->toBeFalse();
});
