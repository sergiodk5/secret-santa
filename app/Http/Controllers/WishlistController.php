<?php

namespace App\Http\Controllers;

use App\Enums\MessageSender;
use App\Models\Group;
use App\Models\Membership;
use App\Models\Message;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    public function show(Request $request, Group $group): Response
    {
        $membership = $group->membershipFor($request->user());

        return Inertia::render('wishlists/Show', [
            'group' => [
                'id' => $group->id,
                'name' => $group->name,
                'budget_amount' => $group->budget_amount,
                'budget_currency' => $group->budget_currency,
            ],
            'items' => $membership->wishlistItems->map(fn (WishlistItem $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'url' => $item->url,
                'note' => $item->note,
            ]),
            'ready' => $membership->isWishlistReady(),
            'canEdit' => $request->user()->can('editWishlist', $group),
            'maxItems' => WishlistItemController::MAX_ITEMS,
            'santaThread' => $this->santaThread($membership),
        ]);
    }

    /**
     * @return array{assignment_id: int, messages: Collection<int, array{id: int, body: string, from_me: bool, sent_at: string|null}>}|null
     */
    private function santaThread(Membership $membership): ?array
    {
        $assignment = $membership->receivingAssignment()->with('messages')->first();

        if ($assignment === null) {
            return null;
        }

        return [
            'assignment_id' => $assignment->id,
            'messages' => $assignment->messages->map(fn (Message $message) => $message->toThreadEntry(MessageSender::Giftee)),
        ];
    }

    public function ready(Request $request, Group $group): RedirectResponse
    {
        Gate::authorize('editWishlist', $group);

        $membership = $group->membershipFor($request->user());
        $ready = $request->boolean('ready');

        if ($ready && ! $membership->wishlistItems()->exists()) {
            throw ValidationException::withMessages([
                'ready' => __('Add at least one wish before marking your list ready.'),
            ]);
        }

        $membership->forceFill(['wishlist_ready_at' => $ready ? now() : null])->save();

        return back();
    }
}
