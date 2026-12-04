<?php

use App\Enums\MessageSender;
use App\Models\Assignment;
use App\Models\Membership;
use App\Notifications\NewSecretSantaMessage;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

test('a Santa asks their giftee and only the giftee is notified', function () {
    $assignment = Assignment::factory()->create();
    Notification::fake();

    $this->actingAs($assignment->giver->user)->post(route('assignments.messages.store', $assignment), [
        'body' => 'What size are you?',
    ]);

    $message = $assignment->messages()->sole();
    expect($message->sender)->toBe(MessageSender::Santa)
        ->and($message->body)->toBe('What size are you?');
    Notification::assertSentTo($assignment->receiver->user, NewSecretSantaMessage::class);
    Notification::assertNotSentTo($assignment->giver->user, NewSecretSantaMessage::class);
});

test('a giftee answers and their Santa is notified', function () {
    $assignment = Assignment::factory()->create();
    Notification::fake();

    $this->actingAs($assignment->receiver->user)->post(route('assignments.messages.store', $assignment), [
        'body' => 'Medium, thanks!',
    ]);

    expect($assignment->messages()->sole()->sender)->toBe(MessageSender::Giftee);
    Notification::assertSentTo($assignment->giver->user, NewSecretSantaMessage::class);
});

test('other members cannot read or write in a thread that is not theirs', function () {
    $assignment = Assignment::factory()->create();
    $otherMember = Membership::factory()->for($assignment->group)->create()->user;
    Notification::fake();

    $response = $this->actingAs($otherMember)->post(route('assignments.messages.store', $assignment), [
        'body' => 'Snooping',
    ]);

    $response->assertNotFound();
    expect($assignment->messages()->count())->toBe(0);
    Notification::assertNothingSent();
});

test('the giftee sees their Santa’s questions without learning who asks', function () {
    $assignment = Assignment::factory()->create();
    $assignment->messages()->create(['sender' => MessageSender::Santa, 'body' => 'Favourite colour?']);

    $response = $this->actingAs($assignment->receiver->user)->get(route('groups.wishlist.show', $assignment->group));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('santaThread.assignment_id', $assignment->id)
        ->where('santaThread.messages.0.body', 'Favourite colour?')
        ->where('santaThread.messages.0.from_me', false)
        ->etc()
    );
    expect(array_keys($response->inertiaProps('santaThread')))->toBe(['assignment_id', 'messages']);
});
