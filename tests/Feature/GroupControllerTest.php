<?php

use App\Enums\GroupStatus;
use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

describe('index', function () {
    test('guests are redirected to the login page', function () {
        $response = $this->get(route('groups.index'));

        $response->assertRedirect(route('login'));
    });

    test('it separates groups the user organizes from groups they joined', function () {
        $user = User::factory()->create();
        $owned = Group::factory()->for($user, 'owner')->create();
        $joined = Group::factory()->create();
        Membership::factory()->for($joined)->for($user)->create();
        Group::factory()->create();

        $response = $this->actingAs($user)->get(route('groups.index'));

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('groups/Index')
            ->has('ownedGroups', 1)
            ->where('ownedGroups.0.id', $owned->id)
            ->has('joinedGroups', 1)
            ->where('joinedGroups.0.id', $joined->id)
            ->where('joinedGroups.0.owner_name', $joined->owner->name)
        );
    });
});

describe('store', function () {
    test('it creates a group with the creator as owner and first member', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('groups.store'), [
            'name' => 'Papadopoulos family',
            'budget' => '25.50',
            'budget_currency' => 'EUR',
            'gift_date' => now()->addWeek()->toDateString(),
            'locale' => 'el',
        ]);

        $group = Group::sole();
        $response->assertRedirect(route('groups.show', $group));
        expect($group->owner_id)->toBe($user->id)
            ->and($group->budget_amount)->toBe(2550)
            ->and($group->locale)->toBe('el')
            ->and($group->status)->toBe(GroupStatus::Open);
        expect($group->hasMember($user))->toBeTrue();
    });

    test('it rejects a gift day in the past and creates nothing', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('groups.store'), [
            'name' => 'Too late',
            'budget' => '20',
            'budget_currency' => 'EUR',
            'gift_date' => now()->subDay()->toDateString(),
            'locale' => 'en',
        ]);

        $response->assertSessionHasErrors('gift_date');
        expect(Group::count())->toBe(0);
    });
});

describe('show', function () {
    test('members see the group with the organizer listed first', function () {
        $group = Group::factory()->create();
        $member = Membership::factory()->for($group)->wishlistReady()->create()->user;

        $response = $this->actingAs($member)->get(route('groups.show', $group));

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('groups/Show')
            ->where('group.id', $group->id)
            ->where('group.ready_count', 1)
            ->has('members', 2)
            ->where('members.0.is_owner', true)
            ->where('members.1.is_you', true)
            ->where('members.1.wishlist_ready', true)
            ->where('can.update', false)
        );
    });

    test('outsiders get a not found response', function () {
        $group = Group::factory()->create();

        $response = $this->actingAs(User::factory()->create())->get(route('groups.show', $group));

        $response->assertNotFound();
    });
});

describe('update', function () {
    test('the owner can update the group', function () {
        $group = Group::factory()->create(['name' => 'Old name']);

        $response = $this->actingAs($group->owner)->put(route('groups.update', $group), [
            'name' => 'New name',
            'budget' => '40',
            'budget_currency' => 'USD',
            'gift_date' => null,
            'locale' => 'en',
        ]);

        $response->assertRedirect(route('groups.show', $group));
        $group->refresh();
        expect($group->name)->toBe('New name')
            ->and($group->budget_amount)->toBe(4000)
            ->and($group->budget_currency)->toBe('USD')
            ->and($group->gift_date)->toBeNull();
    });

    test('members cannot update the group', function () {
        $group = Group::factory()->create(['name' => 'Original']);
        $member = Membership::factory()->for($group)->create()->user;

        $response = $this->actingAs($member)->put(route('groups.update', $group), [
            'name' => 'Hijacked',
            'budget' => '40',
            'budget_currency' => 'EUR',
            'locale' => 'en',
        ]);

        $response->assertForbidden();
        expect($group->refresh()->name)->toBe('Original');
    });
});

describe('destroy', function () {
    test('the owner can delete the group', function () {
        $group = Group::factory()->create();

        $response = $this->actingAs($group->owner)->delete(route('groups.destroy', $group));

        $response->assertRedirect(route('groups.index'));
        $this->assertModelMissing($group);
    });

    test('members cannot delete the group', function () {
        $group = Group::factory()->create();
        $member = Membership::factory()->for($group)->create()->user;

        $response = $this->actingAs($member)->delete(route('groups.destroy', $group));

        $response->assertForbidden();
        $this->assertModelExists($group);
    });
});
