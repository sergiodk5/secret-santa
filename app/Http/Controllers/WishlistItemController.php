<?php

namespace App\Http\Controllers;

use App\Http\Requests\WishlistItemRequest;
use App\Models\Group;
use App\Models\Membership;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WishlistItemController extends Controller
{
    public const int MAX_ITEMS = 20;

    public function store(WishlistItemRequest $request, Group $group): RedirectResponse
    {
        $membership = $group->membershipFor($request->user());

        if ($membership->wishlistItems()->count() >= self::MAX_ITEMS) {
            throw ValidationException::withMessages([
                'title' => __('A wishlist can have up to :max wishes.', ['max' => self::MAX_ITEMS]),
            ]);
        }

        $membership->wishlistItems()->create([
            ...$request->itemAttributes(),
            'position' => (int) $membership->wishlistItems()->max('position') + 1,
        ]);

        return back();
    }

    public function update(WishlistItemRequest $request, Group $group, int $item): RedirectResponse
    {
        $this->ownItem($request, $group, $item)->update($request->itemAttributes());

        return back();
    }

    public function destroy(Request $request, Group $group, int $item): RedirectResponse
    {
        Gate::authorize('editWishlist', $group);

        $wishlistItem = $this->ownItem($request, $group, $item);
        $membership = $wishlistItem->membership;
        $wishlistItem->delete();

        if (! $membership->wishlistItems()->exists()) {
            $membership->forceFill(['wishlist_ready_at' => null])->save();
        }

        return back();
    }

    public function move(Request $request, Group $group, int $item): RedirectResponse
    {
        Gate::authorize('editWishlist', $group);

        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];
        $wishlistItem = $this->ownItem($request, $group, $item);

        $neighbour = $wishlistItem->membership->wishlistItems()
            ->reorder()
            ->where('position', $direction === 'up' ? '<' : '>', $wishlistItem->position)
            ->orderBy('position', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if ($neighbour !== null) {
            DB::transaction(function () use ($wishlistItem, $neighbour): void {
                [$wishlistItem->position, $neighbour->position] = [$neighbour->position, $wishlistItem->position];
                $wishlistItem->save();
                $neighbour->save();
            });
        }

        return back();
    }

    private function ownItem(Request $request, Group $group, int $itemId): WishlistItem
    {
        /** @var Membership $membership */
        $membership = $group->membershipFor($request->user());

        return $membership->wishlistItems()->whereKey($itemId)->firstOrFail();
    }
}
