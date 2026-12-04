<?php

use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use App\Models\WishlistItem;
use Inertia\Testing\AssertableInertia as Assert;

describe('show', function () {
    test('a member sees only their own wishes, in order', function () {
        $membership = Membership::factory()->create();
        $second = WishlistItem::factory()->for($membership)->create(['title' => 'Socks', 'position' => 2]);
        $first = WishlistItem::factory()->for($membership)->create(['title' => 'Scarf', 'position' => 1]);
        WishlistItem::factory()->for(Membership::factory()->for($membership->group))->create();

        $response = $this->actingAs($membership->user)->get(route('groups.wishlist.show', $membership->group));

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('wishlists/Show')
            ->has('items', 2)
            ->where('items.0.id', $first->id)
            ->where('items.1.id', $second->id)
            ->where('canEdit', true)
        );
    });

    test('the list is read only after the draw', function () {
        $membership = Membership::factory()->for(Group::factory()->drawn())->create();

        $response = $this->actingAs($membership->user)->get(route('groups.wishlist.show', $membership->group));

        $response->assertInertia(fn (Assert $page) => $page->where('canEdit', false));
    });

    test('outsiders get a not found response', function () {
        $group = Group::factory()->create();

        $response = $this->actingAs(User::factory()->create())->get(route('groups.wishlist.show', $group));

        $response->assertNotFound();
    });
});

describe('ready', function () {
    test('a member with wishes can mark their list ready and undo it', function () {
        $membership = Membership::factory()->create();
        WishlistItem::factory()->for($membership)->create();

        $this->actingAs($membership->user)->put(route('groups.wishlist.ready', $membership->group), ['ready' => true]);
        expect($membership->refresh()->isWishlistReady())->toBeTrue();

        $this->actingAs($membership->user)->put(route('groups.wishlist.ready', $membership->group), ['ready' => false]);
        expect($membership->refresh()->isWishlistReady())->toBeFalse();
    });

    test('an empty list cannot be marked ready', function () {
        $membership = Membership::factory()->create();

        $response = $this->actingAs($membership->user)->put(route('groups.wishlist.ready', $membership->group), ['ready' => true]);

        $response->assertSessionHasErrors('ready');
        expect($membership->refresh()->isWishlistReady())->toBeFalse();
    });

    test('readiness cannot change after the draw', function () {
        $membership = Membership::factory()->for(Group::factory()->drawn())->create();
        WishlistItem::factory()->for($membership)->create();

        $response = $this->actingAs($membership->user)->put(route('groups.wishlist.ready', $membership->group), ['ready' => true]);

        $response->assertForbidden();
        expect($membership->refresh()->isWishlistReady())->toBeFalse();
    });
});
