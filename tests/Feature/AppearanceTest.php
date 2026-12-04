<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('appearance follows the time of day unless chosen', function () {
    $response = $this->get(route('home'));

    $response->assertInertia(fn (Assert $page) => $page->where('appearance', 'auto'));
});

test('a chosen appearance is saved on the account and in a cookie', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('appearance.update'), ['appearance' => 'dark']);

    $response->assertCookie('appearance', 'dark', encrypted: false);
    expect($user->refresh()->appearance)->toBe('dark');
});

test('the account appearance wins over an old cookie on another device', function () {
    $user = User::factory()->create(['appearance' => 'light']);

    $response = $this->actingAs($user)->withUnencryptedCookie('appearance', 'dark')->get(route('groups.index'));

    $response->assertInertia(fn (Assert $page) => $page->where('appearance', 'light'));
});

test('unknown appearance values are rejected', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('appearance.update'), ['appearance' => 'system']);

    $response->assertSessionHasErrors('appearance');
    expect($user->refresh()->appearance)->toBeNull();
});
