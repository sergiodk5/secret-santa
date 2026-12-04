<?php

use App\Enums\MessageSender;
use App\Models\Assignment;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use App\Models\WishlistItem;
use Inertia\Testing\AssertableInertia as Assert;

test('the giver sees who they buy for, their wishes and their questions', function () {
    $assignment = Assignment::factory()->create();
    $wish = WishlistItem::factory()->for($assignment->receiver)->create();
    Message::factory()->for($assignment)->create(['sender' => MessageSender::Santa, 'body' => 'Size?']);
    Message::factory()->for($assignment)->fromGiftee()->create(['body' => 'Medium']);

    $response = $this->actingAs($assignment->giver->user)->get(route('groups.match.show', $assignment->group));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('matches/Show')
        ->where('receiverName', $assignment->receiver->user->name)
        ->where('wishes.0.id', $wish->id)
        ->where('thread.0.from_me', true)
        ->where('thread.1.from_me', false)
    );
});

test('the receiver never sees who is buying for them', function () {
    $assignment = Assignment::factory()->create();
    $receiver = $assignment->receiver->user;
    $receiversOwnAssignment = Assignment::factory()->for($assignment->group)->create(['giver_membership_id' => $assignment->receiver_membership_id]);

    $response = $this->actingAs($receiver)->get(route('groups.match.show', $assignment->group));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('assignmentId', $receiversOwnAssignment->id)
        ->where('receiverName', $receiversOwnAssignment->receiver->user->name)
    );
});

test('before the draw the match page sends people back to the group', function () {
    $group = Group::factory()->create();

    $response = $this->actingAs($group->owner)->get(route('groups.match.show', $group));

    $response->assertRedirect(route('groups.show', $group));
});

test('outsiders get a not found response', function () {
    $assignment = Assignment::factory()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('groups.match.show', $assignment->group));

    $response->assertNotFound();
});
