<?php

use App\Models\Group;
use App\Models\Membership;

describe('destroy', function () {
    test('the owner can remove a member', function () {
        $group = Group::factory()->create();
        $membership = Membership::factory()->for($group)->create();

        $response = $this->actingAs($group->owner)->delete(route('groups.members.destroy', [$group, $membership]));

        $response->assertRedirect();
        $this->assertModelMissing($membership);
    });

    test('members cannot be removed after the draw', function () {
        $group = Group::factory()->drawn()->create();
        $membership = Membership::factory()->for($group)->create();

        $response = $this->actingAs($group->owner)->delete(route('groups.members.destroy', [$group, $membership]));

        $response->assertForbidden();
        $this->assertModelExists($membership);
    });

    test('a membership of another group cannot be removed through this group', function () {
        $group = Group::factory()->create();
        $otherMembership = Membership::factory()->create();

        $response = $this->actingAs($group->owner)->delete(route('groups.members.destroy', [$group, $otherMembership]));

        $response->assertNotFound();
        $this->assertModelExists($otherMembership);
    });
});

describe('leave', function () {
    test('a member can leave an open group', function () {
        $group = Group::factory()->create();
        $membership = Membership::factory()->for($group)->create();

        $response = $this->actingAs($membership->user)->post(route('groups.leave', $group));

        $response->assertRedirect(route('groups.index'));
        $this->assertModelMissing($membership);
    });

    test('the owner cannot leave their own group', function () {
        $group = Group::factory()->create();

        $response = $this->actingAs($group->owner)->post(route('groups.leave', $group));

        $response->assertForbidden();
        expect($group->hasMember($group->owner))->toBeTrue();
    });
});
