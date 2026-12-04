<?php

use App\Models\Group;
use App\Models\Membership;
use App\Models\User;

test('members can view their group and outsiders cannot', function () {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create()->user;
    $outsider = User::factory()->create();

    expect($member->can('view', $group))->toBeTrue()
        ->and($outsider->can('view', $group))->toBeFalse();
});

test('only the owner can manage an open group', function (string $ability) {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create()->user;

    expect($group->owner->can($ability, $group))->toBeTrue()
        ->and($member->can($ability, $group))->toBeFalse();
})->with(['update', 'delete', 'invite', 'manageExclusions', 'draw']);

test('invitations and exclusions are closed once names are drawn', function (string $ability, string $state) {
    $group = Group::factory()->{$state}()->create();

    expect($group->owner->can($ability, $group))->toBeFalse();
})->with(['invite', 'manageExclusions'])->with(['drawn', 'revealed']);

test('the owner can redo the draw until matches are revealed', function () {
    $drawn = Group::factory()->drawn()->create();
    $revealed = Group::factory()->revealed()->create();

    expect($drawn->owner->can('draw', $drawn))->toBeTrue()
        ->and($revealed->owner->can('draw', $revealed))->toBeFalse();
});

test('the owner can reveal matches only after the draw', function () {
    $open = Group::factory()->create();
    $drawn = Group::factory()->drawn()->create();
    $revealed = Group::factory()->revealed()->create();

    expect($open->owner->can('reveal', $open))->toBeFalse()
        ->and($drawn->owner->can('reveal', $drawn))->toBeTrue()
        ->and($revealed->owner->can('reveal', $revealed))->toBeFalse();
});

test('the owner can remove another member of an open group', function () {
    $group = Group::factory()->create();
    $membership = Membership::factory()->for($group)->create();

    expect($group->owner->can('removeMember', [$group, $membership]))->toBeTrue();
});

test('the owner cannot remove themselves', function () {
    $group = Group::factory()->create();
    $ownerMembership = $group->membershipFor($group->owner);

    expect($group->owner->can('removeMember', [$group, $ownerMembership]))->toBeFalse();
});

test('the owner cannot remove a membership of another group', function () {
    $group = Group::factory()->create();
    $otherMembership = Membership::factory()->create();

    expect($group->owner->can('removeMember', [$group, $otherMembership]))->toBeFalse();
});

test('members cannot be removed after the draw', function () {
    $group = Group::factory()->drawn()->create();
    $membership = Membership::factory()->for($group)->create();

    expect($group->owner->can('removeMember', [$group, $membership]))->toBeFalse();
});

test('members can leave an open group but the owner cannot', function () {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create()->user;

    expect($member->can('leave', $group))->toBeTrue()
        ->and($group->owner->can('leave', $group))->toBeFalse();
});

test('members cannot leave after the draw', function () {
    $group = Group::factory()->drawn()->create();
    $member = Membership::factory()->for($group)->create()->user;

    expect($member->can('leave', $group))->toBeFalse();
});

test('members can edit their wishlist only before the draw', function () {
    $open = Group::factory()->create();
    $drawn = Group::factory()->drawn()->create();
    $openMember = Membership::factory()->for($open)->create()->user;
    $drawnMember = Membership::factory()->for($drawn)->create()->user;

    expect($openMember->can('editWishlist', $open))->toBeTrue()
        ->and($drawnMember->can('editWishlist', $drawn))->toBeFalse()
        ->and(User::factory()->create()->can('editWishlist', $open))->toBeFalse();
});

test('members see every match only after the reveal', function () {
    $drawn = Group::factory()->drawn()->create();
    $revealed = Group::factory()->revealed()->create();

    expect($drawn->owner->can('viewAllAssignments', $drawn))->toBeFalse()
        ->and($revealed->owner->can('viewAllAssignments', $revealed))->toBeTrue()
        ->and(User::factory()->create()->can('viewAllAssignments', $revealed))->toBeFalse();
});
