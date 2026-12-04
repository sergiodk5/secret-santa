<?php

use App\Models\User;

test('unverified users are sent to the verification screen', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('groups.index'));

    $response->assertRedirect(route('verification.notice'));
});

test('the verification screen can be rendered', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('verification.notice'));

    $response->assertOk()->assertInertia(fn ($page) => $page->component('auth/VerifyEmail'));
});
