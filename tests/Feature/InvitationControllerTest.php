<?php

use App\Models\Group;
use App\Models\Invitation;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function invitationWithToken(array $attributes = [], ?Group $group = null): array
{
    $token = 'secret-token-'.fake()->unique()->numberBetween();

    $invitation = Invitation::factory()
        ->for($group ?? Group::factory())
        ->create([...$attributes, 'token_hash' => Invitation::hashToken($token)]);

    return [$invitation, $token];
}

describe('show', function () {
    test('a guest sees who invited them to which group', function () {
        [$invitation, $token] = invitationWithToken(['email' => 'maria@example.com']);

        $response = $this->get(route('invitations.show', $token));

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('invitations/Show')
            ->where('state', 'pending')
            ->where('invitation.group_name', $invitation->group->name)
            ->where('invitation.inviter_name', $invitation->group->owner->name)
            ->where('invitation.email', 'maria@example.com')
        );
    });

    test('an unknown link is reported as invalid', function () {
        $response = $this->get(route('invitations.show', 'does-not-exist'));

        $response->assertInertia(fn (Assert $page) => $page->where('state', 'invalid')->where('invitation', null));
    });

    test('expired and closed invitations say why they cannot be used', function (string $expectedState, array $attributes, Closure $group) {
        [, $token] = invitationWithToken($attributes, $group());

        $response = $this->get(route('invitations.show', $token));

        $response->assertInertia(fn (Assert $page) => $page->where('state', $expectedState));
    })->with([
        'expired' => ['expired', ['expires_at' => now()->subDay()], fn () => Group::factory()->create()],
        'already drawn' => ['closed', [], fn () => Group::factory()->drawn()->create()],
        'already used' => ['accepted', ['accepted_at' => now()], fn () => Group::factory()->create()],
    ]);
});

describe('signing up from an invitation', function () {
    test('the invited address is verified right away and the invitation opens again', function () {
        [, $token] = invitationWithToken(['email' => 'maria@example.com']);
        $this->get(route('invitations.show', $token));

        $response = $this->post(route('register.store'), [
            'name' => 'Maria',
            'email' => 'Maria@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('invitations.show', $token));
        expect(User::firstWhere('name', 'Maria')->hasVerifiedEmail())->toBeTrue();
    });

    test('a different address still has to be verified', function () {
        [, $token] = invitationWithToken(['email' => 'maria@example.com']);
        $this->get(route('invitations.show', $token));

        $this->post(route('register.store'), [
            'name' => 'Someone',
            'email' => 'someone@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        expect(User::firstWhere('name', 'Someone')->hasVerifiedEmail())->toBeFalse();
    });

    test('the sign up form is filled in with the invited address', function () {
        [, $token] = invitationWithToken(['email' => 'maria@example.com']);
        $this->get(route('invitations.show', $token));

        $response = $this->get(route('register'));

        $response->assertInertia(fn (Assert $page) => $page->where('invitedEmail', 'maria@example.com'));
    });
});

describe('accept', function () {
    test('the invited person joins through the link', function () {
        [$invitation, $token] = invitationWithToken(['email' => 'maria@example.com']);
        $user = User::factory()->create(['email' => 'maria@example.com']);
        $this->actingAs($user)->get(route('invitations.show', $token));

        $response = $this->actingAs($user)->post(route('invitations.accept', $invitation));

        $response->assertRedirect(route('groups.show', $invitation->group));
        expect($invitation->group->hasMember($user))->toBeTrue()
            ->and($invitation->refresh()->isAccepted())->toBeTrue();
    });

    test('the invited person can join from My groups without the link', function () {
        $user = User::factory()->create(['email' => 'Maria@example.com']);
        [$invitation] = invitationWithToken(['email' => 'maria@example.com']);

        $this->actingAs($user)->post(route('invitations.accept', $invitation));

        expect($invitation->group->hasMember($user))->toBeTrue();
    });

    test('another account cannot join even with the link', function () {
        [$invitation, $token] = invitationWithToken(['email' => 'maria@example.com']);
        $stranger = User::factory()->create(['email' => 'partner@example.com']);
        $this->actingAs($stranger)->get(route('invitations.show', $token))
            ->assertInertia(fn (Assert $page) => $page->where('state', 'wrong_account'));

        $response = $this->actingAs($stranger)->post(route('invitations.accept', $invitation));

        $response->assertForbidden();
        expect($invitation->group->hasMember($stranger))->toBeFalse();
    });

    test('an invitation cannot be used once names are drawn', function () {
        $user = User::factory()->create(['email' => 'maria@example.com']);
        [$invitation] = invitationWithToken(['email' => 'maria@example.com'], Group::factory()->drawn()->create());

        $response = $this->actingAs($user)->post(route('invitations.accept', $invitation));

        $response->assertForbidden();
        expect($invitation->group->hasMember($user))->toBeFalse();
    });

    test('an expired invitation cannot be used', function () {
        $user = User::factory()->create(['email' => 'maria@example.com']);
        [$invitation] = invitationWithToken(['email' => 'maria@example.com', 'expires_at' => now()->subMinute()]);

        $response = $this->actingAs($user)->post(route('invitations.accept', $invitation));

        $response->assertForbidden();
    });
});

describe('decline', function () {
    test('declining removes the invitation', function () {
        $user = User::factory()->create(['email' => 'maria@example.com']);
        [$invitation] = invitationWithToken(['email' => 'maria@example.com']);

        $response = $this->actingAs($user)->post(route('invitations.decline', $invitation));

        $response->assertRedirect(route('groups.index'));
        $this->assertModelMissing($invitation);
    });
});

test('open invitations for the user appear on My groups', function () {
    $user = User::factory()->create(['email' => 'maria@example.com']);
    [$invitation] = invitationWithToken(['email' => 'maria@example.com']);
    invitationWithToken(['email' => 'maria@example.com', 'expires_at' => now()->subDay()]);
    invitationWithToken(['email' => 'someone-else@example.com']);

    $response = $this->actingAs($user)->get(route('groups.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->has('invitations', 1)
        ->where('invitations.0.id', $invitation->id)
    );
});
