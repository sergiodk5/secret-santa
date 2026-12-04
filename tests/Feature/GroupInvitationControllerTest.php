<?php

use App\Mail\InvitationMail;
use App\Models\Group;
use App\Models\Invitation;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

describe('store', function () {
    test('the owner invites several people and each gets an email in the group language', function () {
        $group = Group::factory()->create(['locale' => 'el']);
        Mail::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.invitations.store', $group), [
            'emails' => "Maria@Example.com, nikos@example.com\nmaria@example.com",
        ]);

        $response->assertRedirect()->assertSessionHasNoErrors();
        expect($group->invitations()->orderBy('email')->pluck('email')->all())
            ->toBe(['maria@example.com', 'nikos@example.com']);
        Mail::assertQueuedCount(2);
        Mail::assertQueued(InvitationMail::class, fn (InvitationMail $mail) => $mail->hasTo('maria@example.com') && $mail->locale === 'el');
    });

    test('people already in the group are not invited again', function () {
        $group = Group::factory()->create();
        $member = Membership::factory()->for($group)->for(User::factory()->state(['email' => 'stella@example.com']))->create();
        Mail::fake();

        $this->actingAs($group->owner)->post(route('groups.invitations.store', $group), [
            'emails' => 'STELLA@example.com, new@example.com',
        ]);

        expect($group->invitations()->pluck('email')->all())->toBe(['new@example.com']);
        Mail::assertQueuedCount(1);
    });

    test('an invalid address rejects the whole list', function () {
        $group = Group::factory()->create();
        Mail::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.invitations.store', $group), [
            'emails' => 'good@example.com, not-an-email',
        ]);

        $response->assertSessionHasErrors('emails.1');
        expect($group->invitations()->count())->toBe(0);
        Mail::assertNothingQueued();
    });

    test('members cannot invite people', function () {
        $group = Group::factory()->create();
        $member = Membership::factory()->for($group)->create()->user;
        Mail::fake();

        $response = $this->actingAs($member)->post(route('groups.invitations.store', $group), [
            'emails' => 'friend@example.com',
        ]);

        $response->assertForbidden();
        Mail::assertNothingQueued();
    });

    test('nobody can be invited after the draw', function () {
        $group = Group::factory()->drawn()->create();
        Mail::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.invitations.store', $group), [
            'emails' => 'late@example.com',
        ]);

        $response->assertForbidden();
        Mail::assertNothingQueued();
    });
});

describe('resend', function () {
    test('resending replaces the link and extends the expiry', function () {
        $this->freezeTime();
        $group = Group::factory()->create();
        $invitation = Invitation::factory()->for($group)->create(['expires_at' => now()->addDay()]);
        $oldHash = $invitation->token_hash;
        Mail::fake();

        $this->actingAs($group->owner)->post(route('groups.invitations.resend', [$group, $invitation]));

        $invitation->refresh();
        expect($invitation->token_hash)->not->toBe($oldHash)
            ->and($invitation->expires_at->toDateTimeString())->toBe(now()->addDays(30)->toDateTimeString());
        Mail::assertQueued(InvitationMail::class, fn (InvitationMail $mail) => $mail->hasTo($invitation->email));
    });

    test('an invitation of another group cannot be resent', function () {
        $group = Group::factory()->create();
        $otherInvitation = Invitation::factory()->create();
        Mail::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.invitations.resend', [$group, $otherInvitation]));

        $response->assertNotFound();
        Mail::assertNothingQueued();
    });
});

describe('destroy', function () {
    test('the owner can cancel an invitation', function () {
        $group = Group::factory()->create();
        $invitation = Invitation::factory()->for($group)->create();

        $this->actingAs($group->owner)->delete(route('groups.invitations.destroy', [$group, $invitation]));

        $this->assertModelMissing($invitation);
    });
});
