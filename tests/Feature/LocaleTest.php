<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests get the language their browser prefers', function () {
    $response = $this->get(route('login'), ['Accept-Language' => 'el-GR,el;q=0.9,en;q=0.8']);

    $response->assertInertia(fn (Assert $page) => $page->where('locale', 'el'));
});

test('a guest can switch language for the rest of their visit', function () {
    $this->from(route('login'))->put(route('locale.update'), ['locale' => 'el'])
        ->assertRedirect(route('login'));

    $response = $this->get(route('login'), ['Accept-Language' => 'en']);

    $response->assertInertia(fn (Assert $page) => $page->where('locale', 'el'));
});

test('switching language is saved on the account', function () {
    $user = User::factory()->create(['locale' => 'en']);

    $this->actingAs($user)->put(route('locale.update'), ['locale' => 'el']);

    expect($user->refresh()->locale)->toBe('el');
});

test('the account language wins over the browser language', function () {
    $user = User::factory()->create(['locale' => 'el']);

    $response = $this->actingAs($user)->get(route('groups.index'), ['Accept-Language' => 'en']);

    $response->assertInertia(fn (Assert $page) => $page->where('locale', 'el'));
});

test('unsupported languages are rejected', function () {
    $user = User::factory()->create(['locale' => 'en']);

    $response = $this->actingAs($user)->put(route('locale.update'), ['locale' => 'fr']);

    $response->assertSessionHasErrors('locale');
    expect($user->refresh()->locale)->toBe('en');
});

test('new users keep the language they signed up in', function () {
    $this->put(route('locale.update'), ['locale' => 'el']);

    $this->post(route('register.store'), [
        'name' => 'Eleni',
        'email' => 'eleni@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(User::sole()->locale)->toBe('el');
});

test('validation messages follow the chosen language', function () {
    $user = User::factory()->create(['locale' => 'el']);

    $response = $this->actingAs($user)->post(route('groups.store'), [
        'name' => 'Οικογένεια',
        'budget' => '20',
        'budget_currency' => 'EUR',
        'gift_date' => now()->subDay()->toDateString(),
        'locale' => 'el',
    ]);

    $response->assertSessionHasErrors(['gift_date' => 'Η μέρα των δώρων δεν μπορεί να είναι στο παρελθόν.']);
});
