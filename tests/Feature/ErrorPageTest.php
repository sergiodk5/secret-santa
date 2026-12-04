<?php

use App\Models\Group;
use App\Models\Membership;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Inertia\Testing\AssertableInertia as Assert;

test('a missing page shows the friendly 404 page', function () {
    $response = $this->get('/this-page-does-not-exist');

    $response->assertNotFound()->assertInertia(fn (Assert $page) => $page
        ->component('errors/Show')
        ->where('status', 404)
    );
});

test('the 404 page follows the visitor’s language', function () {
    $response = $this->get('/this-page-does-not-exist', ['Accept-Language' => 'el']);

    $response->assertInertia(fn (Assert $page) => $page->where('locale', 'el'));
});

test('a forbidden action shows the friendly 403 page', function () {
    $group = Group::factory()->create();
    $member = Membership::factory()->for($group)->create()->user;

    $response = $this->actingAs($member)->delete(route('groups.destroy', $group));

    $response->assertForbidden()->assertInertia(fn (Assert $page) => $page
        ->component('errors/Show')
        ->where('status', 403)
    );
});

test('maintenance shows the friendly 503 page', function () {
    Route::get('/test-maintenance', fn () => abort(503))->middleware('web');

    $response = $this->get('/test-maintenance');

    $response->assertServiceUnavailable()->assertInertia(fn (Assert $page) => $page->where('status', 503));
});

test('server errors show the friendly 500 page when debugging is off', function () {
    config(['app.debug' => false]);
    Route::get('/test-boom', fn () => throw new RuntimeException('Boom'))->middleware('web');

    $response = $this->get('/test-boom');

    $response->assertInternalServerError()->assertInertia(fn (Assert $page) => $page
        ->component('errors/Show')
        ->where('status', 500)
    );
});

test('server errors keep Laravel’s debug page while debugging', function () {
    config(['app.debug' => true]);
    Route::get('/test-boom', fn () => throw new RuntimeException('Boom'))->middleware('web');

    $response = $this->get('/test-boom');

    $response->assertInternalServerError()->assertSee('Boom');
    expect($response->original)->not->toBeInstanceOf(View::class);
});
