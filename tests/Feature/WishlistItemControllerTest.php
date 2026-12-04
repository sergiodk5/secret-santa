<?php

use App\Http\Controllers\WishlistItemController;
use App\Models\Group;
use App\Models\Membership;
use App\Models\WishlistItem;

describe('store', function () {
    test('a wish is added at the end of the list', function () {
        $membership = Membership::factory()->create();
        WishlistItem::factory()->for($membership)->create(['position' => 4]);

        $this->actingAs($membership->user)->post(route('groups.wishlist.items.store', $membership->group), [
            'title' => '  Wool scarf  ',
            'url' => 'https://example.com/scarf',
            'note' => '',
        ]);

        $item = WishlistItem::query()->latest('id')->first();
        expect($item->title)->toBe('Wool scarf')
            ->and($item->url)->toBe('https://example.com/scarf')
            ->and($item->note)->toBeNull()
            ->and($item->position)->toBe(5);
    });

    test('links other than http and https are rejected', function (string $url) {
        $membership = Membership::factory()->create();

        $response = $this->actingAs($membership->user)->post(route('groups.wishlist.items.store', $membership->group), [
            'title' => 'Trap',
            'url' => $url,
        ]);

        $response->assertSessionHasErrors('url');
        expect($membership->wishlistItems()->count())->toBe(0);
    })->with([
        'javascript' => 'javascript:alert(1)',
        'data' => 'data:text/html,hello',
        'ftp' => 'ftp://example.com/file',
    ]);

    test('a list stops accepting wishes at the limit', function () {
        $membership = Membership::factory()->create();
        WishlistItem::factory()->count(WishlistItemController::MAX_ITEMS)->for($membership)->create();

        $response = $this->actingAs($membership->user)->post(route('groups.wishlist.items.store', $membership->group), [
            'title' => 'One too many',
        ]);

        $response->assertSessionHasErrors('title');
        expect($membership->wishlistItems()->count())->toBe(WishlistItemController::MAX_ITEMS);
    });

    test('wishes cannot be added after the draw', function () {
        $membership = Membership::factory()->for(Group::factory()->drawn())->create();

        $response = $this->actingAs($membership->user)->post(route('groups.wishlist.items.store', $membership->group), [
            'title' => 'Late wish',
        ]);

        $response->assertForbidden();
        expect($membership->wishlistItems()->count())->toBe(0);
    });
});

describe('update', function () {
    test('a member can change their own wish', function () {
        $item = WishlistItem::factory()->create(['title' => 'Old']);

        $this->actingAs($item->membership->user)->put(route('groups.wishlist.items.update', [$item->membership->group, $item->id]), [
            'title' => 'New',
        ]);

        expect($item->refresh()->title)->toBe('New');
    });

    test('a member cannot change someone else’s wish', function () {
        $item = WishlistItem::factory()->create(['title' => 'Mine']);
        $otherMember = Membership::factory()->for($item->membership->group)->create()->user;

        $response = $this->actingAs($otherMember)->put(route('groups.wishlist.items.update', [$item->membership->group, $item->id]), [
            'title' => 'Hacked',
        ]);

        $response->assertNotFound();
        expect($item->refresh()->title)->toBe('Mine');
    });
});

describe('destroy', function () {
    test('removing the last wish marks the list as not ready', function () {
        $membership = Membership::factory()->wishlistReady()->create();
        $item = WishlistItem::factory()->for($membership)->create();

        $this->actingAs($membership->user)->delete(route('groups.wishlist.items.destroy', [$membership->group, $item->id]));

        $this->assertModelMissing($item);
        expect($membership->refresh()->isWishlistReady())->toBeFalse();
    });
});

describe('move', function () {
    test('moving a wish up swaps it with the one above', function () {
        $membership = Membership::factory()->create();
        $first = WishlistItem::factory()->for($membership)->create(['position' => 1]);
        $second = WishlistItem::factory()->for($membership)->create(['position' => 2]);

        $this->actingAs($membership->user)->post(route('groups.wishlist.items.move', [$membership->group, $second->id]), [
            'direction' => 'up',
        ]);

        expect($membership->wishlistItems()->pluck('id')->all())->toBe([$second->id, $first->id]);
    });
});
