<?php

namespace App\Http\Controllers;

use App\Enums\MessageSender;
use App\Models\Group;
use App\Models\Message;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MatchController extends Controller
{
    public function show(Request $request, Group $group): Response|RedirectResponse
    {
        $assignment = $group->membershipFor($request->user())
            ?->givingAssignment()
            ->with(['receiver.user:id,name', 'receiver.wishlistItems', 'messages'])
            ->first();

        if ($group->isOpen() || $assignment === null) {
            return to_route('groups.show', $group);
        }

        return Inertia::render('matches/Show', [
            'group' => [
                'id' => $group->id,
                'name' => $group->name,
                'budget_amount' => $group->budget_amount,
                'budget_currency' => $group->budget_currency,
                'gift_date' => $group->gift_date?->toDateString(),
            ],
            'assignmentId' => $assignment->id,
            'receiverName' => $assignment->receiver->user->name,
            'wishes' => $assignment->receiver->wishlistItems->map(fn (WishlistItem $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'url' => $item->url,
                'note' => $item->note,
            ]),
            'thread' => $assignment->messages->map(fn (Message $message) => $message->toThreadEntry(MessageSender::Santa)),
        ]);
    }
}
