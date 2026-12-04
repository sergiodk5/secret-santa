<?php

use App\Enums\GroupStatus;
use App\Models\Assignment;
use App\Models\Exclusion;
use App\Models\Group;
use App\Models\Membership;
use App\Models\Message;
use App\Notifications\NamesDrawn;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

describe('draw', function () {
    test('the owner draws names and everyone is notified', function () {
        $group = Group::factory()->withMembers(4)->create();
        Notification::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.draw', $group));

        $response->assertRedirect(route('groups.show', $group));
        $memberships = $group->memberships()->pluck('id')->sort()->values()->all();
        $assignments = $group->assignments()->get();
        expect($assignments->pluck('giver_membership_id')->sort()->values()->all())->toBe($memberships)
            ->and($assignments->pluck('receiver_membership_id')->sort()->values()->all())->toBe($memberships)
            ->and($assignments->every(fn (Assignment $assignment) => $assignment->giver_membership_id !== $assignment->receiver_membership_id))->toBeTrue()
            ->and($group->refresh()->status)->toBe(GroupStatus::Drawn);
        Notification::assertSentTo($group->members()->get(), NamesDrawn::class, fn (NamesDrawn $notification) => ! $notification->isRedraw);
    });

    test('names cannot be drawn with fewer than three people', function () {
        $group = Group::factory()->withMembers(1)->create();
        Notification::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.draw', $group));

        $response->assertSessionHasErrors('draw');
        expect($group->assignments()->count())->toBe(0)
            ->and($group->refresh()->status)->toBe(GroupStatus::Open);
        Notification::assertNothingSent();
    });

    test('exclusions that make a draw impossible are reported and nothing is drawn', function () {
        $group = Group::factory()->withMembers(2)->create();
        [$owner, $second, $third] = $group->memberships()->orderBy('id')->get();
        Exclusion::factory()->for($group)->create(['first_membership_id' => $owner->id, 'second_membership_id' => $second->id]);
        Exclusion::factory()->for($group)->create(['first_membership_id' => $owner->id, 'second_membership_id' => $third->id]);
        Notification::fake();

        $response = $this->actingAs($group->owner)->post(route('groups.draw', $group));

        $response->assertSessionHasErrors('draw');
        expect($group->assignments()->count())->toBe(0);
        Notification::assertNothingSent();
    });

    test('drawing again replaces the matches and their messages', function () {
        $group = Group::factory()->withMembers(3)->create();
        $this->actingAs($group->owner)->post(route('groups.draw', $group));
        $oldAssignment = $group->assignments()->first();
        $message = Message::factory()->for($oldAssignment)->create();
        Notification::fake();

        $this->actingAs($group->owner)->post(route('groups.draw', $group));

        $this->assertModelMissing($oldAssignment);
        $this->assertModelMissing($message);
        expect($group->assignments()->count())->toBe(4);
        Notification::assertSentTo($group->owner, NamesDrawn::class, fn (NamesDrawn $notification) => $notification->isRedraw);
    });

    test('members cannot draw names', function () {
        $group = Group::factory()->withMembers(3)->create();
        $member = Membership::factory()->for($group)->create()->user;

        $response = $this->actingAs($member)->post(route('groups.draw', $group));

        $response->assertForbidden();
        expect($group->assignments()->count())->toBe(0);
    });
});

describe('reveal', function () {
    test('the owner reveals matches after the draw', function () {
        $group = Group::factory()->drawn()->create();

        $this->actingAs($group->owner)->post(route('groups.reveal', $group));

        expect($group->refresh()->status)->toBe(GroupStatus::Revealed);
    });

    test('matches cannot be revealed before the draw', function () {
        $group = Group::factory()->create();

        $response = $this->actingAs($group->owner)->post(route('groups.reveal', $group));

        $response->assertForbidden();
        expect($group->refresh()->status)->toBe(GroupStatus::Open);
    });

    test('the group page lists every match only after the reveal', function () {
        $group = Group::factory()->withMembers(3)->create();
        $this->actingAs($group->owner)->post(route('groups.draw', $group));

        $this->actingAs($group->owner)->get(route('groups.show', $group))
            ->assertInertia(fn (Assert $page) => $page->where('revealedMatches', []));

        $this->actingAs($group->owner)->post(route('groups.reveal', $group));

        $this->actingAs($group->owner)->get(route('groups.show', $group))
            ->assertInertia(fn (Assert $page) => $page->has('revealedMatches', 4));
    });
});
