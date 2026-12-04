<?php

use App\Models\Exclusion;
use App\Models\Group;
use App\Models\Membership;

test('the owner keeps two members apart', function () {
    $group = Group::factory()->create();
    $first = Membership::factory()->for($group)->create();
    $second = Membership::factory()->for($group)->create();

    $this->actingAs($group->owner)->post(route('groups.exclusions.store', $group), [
        'first_membership_id' => $second->id,
        'second_membership_id' => $first->id,
    ])->assertSessionHasNoErrors();

    $exclusion = $group->exclusions()->sole();
    expect($exclusion->first_membership_id)->toBe($first->id)
        ->and($exclusion->second_membership_id)->toBe($second->id);
});

test('the same pair cannot be added twice in either order', function () {
    $group = Group::factory()->create();
    $first = Membership::factory()->for($group)->create();
    $second = Membership::factory()->for($group)->create();
    Exclusion::factory()->for($group)->create(['first_membership_id' => $first->id, 'second_membership_id' => $second->id]);

    $response = $this->actingAs($group->owner)->post(route('groups.exclusions.store', $group), [
        'first_membership_id' => $second->id,
        'second_membership_id' => $first->id,
    ]);

    $response->assertSessionHasErrors('second_membership_id');
    expect($group->exclusions()->count())->toBe(1);
});

test('only members of the group can be kept apart', function () {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create();
    $outsider = Membership::factory()->create();

    $response = $this->actingAs($group->owner)->post(route('groups.exclusions.store', $group), [
        'first_membership_id' => $member->id,
        'second_membership_id' => $outsider->id,
    ]);

    $response->assertSessionHasErrors('second_membership_id');
    expect($group->exclusions()->count())->toBe(0);
});

test('a person cannot be kept apart from themselves', function () {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create();

    $response = $this->actingAs($group->owner)->post(route('groups.exclusions.store', $group), [
        'first_membership_id' => $member->id,
        'second_membership_id' => $member->id,
    ]);

    $response->assertSessionHasErrors('second_membership_id');
});

test('members cannot manage exclusions', function () {
    $group = Group::factory()->create();
    $first = Membership::factory()->for($group)->create();
    $second = Membership::factory()->for($group)->create();

    $response = $this->actingAs($first->user)->post(route('groups.exclusions.store', $group), [
        'first_membership_id' => $first->id,
        'second_membership_id' => $second->id,
    ]);

    $response->assertForbidden();
    expect($group->exclusions()->count())->toBe(0);
});

test('the owner can remove an exclusion before the draw', function () {
    $exclusion = Exclusion::factory()->create();

    $this->actingAs($exclusion->group->owner)->delete(route('groups.exclusions.destroy', [$exclusion->group, $exclusion]));

    $this->assertModelMissing($exclusion);
});

test('exclusions cannot change after the draw', function () {
    $exclusion = Exclusion::factory()->for(Group::factory()->drawn())->create();

    $response = $this->actingAs($exclusion->group->owner)->delete(route('groups.exclusions.destroy', [$exclusion->group, $exclusion]));

    $response->assertForbidden();
    $this->assertModelExists($exclusion);
});
