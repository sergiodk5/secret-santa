<?php

namespace App\Http\Controllers;

use App\Enums\MessageSender;
use App\Models\Assignment;
use App\Notifications\NewSecretSantaMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        Gate::authorize('message', $assignment);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $isSanta = $assignment->isGivenBy($request->user());

        $message = $assignment->messages()->create([
            'sender' => $isSanta ? MessageSender::Santa : MessageSender::Giftee,
            'body' => trim($validated['body']),
        ]);

        $recipient = $isSanta ? $assignment->receiver->user : $assignment->giver->user;
        $recipient->notify(new NewSecretSantaMessage($message));

        return back();
    }
}
