<?php

use App\Actions\Groups\PickMatches;
use Random\Engine\Mt19937;
use Random\Randomizer;

function pickMatches(int $seed = 1): PickMatches
{
    return new PickMatches(new Randomizer(new Mt19937($seed)));
}

test('everyone gives once and receives once, never to themselves', function (int $seed) {
    $people = [1, 2, 3, 4, 5, 6, 7];

    $matches = pickMatches($seed)->handle($people, []);

    expect(array_keys($matches))->toEqualCanonicalizing($people)
        ->and(array_values($matches))->toEqualCanonicalizing($people);

    foreach ($matches as $giver => $receiver) {
        expect($receiver)->not->toBe($giver);
    }
})->with([1, 2, 3, 42, 2026]);

test('excluded people never draw each other in either direction', function (int $seed) {
    $matches = pickMatches($seed)->handle([1, 2, 3, 4, 5], [[1, 2], [3, 4]]);

    expect($matches[1])->not->toBe(2)
        ->and($matches[2])->not->toBe(1)
        ->and($matches[3])->not->toBe(4)
        ->and($matches[4])->not->toBe(3);
})->with([1, 2, 3, 42, 2026]);

test('mutual pairs are avoided when another draw exists', function (int $seed) {
    $matches = pickMatches($seed)->handle([1, 2, 3, 4], []);

    foreach ($matches as $giver => $receiver) {
        expect($matches[$receiver])->not->toBe($giver);
    }
})->with([1, 2, 3, 42, 2026]);

test('a mutual pair is used when it is the only possible draw', function () {
    $matches = pickMatches()->handle([1, 2, 3, 4], [[1, 3], [1, 4], [2, 3], [2, 4]]);

    expect($matches)->toEqual([1 => 2, 2 => 1, 3 => 4, 4 => 3]);
});

test('it reports when exclusions make a draw impossible', function () {
    $matches = pickMatches()->handle([1, 2, 3], [[1, 2], [1, 3]]);

    expect($matches)->toBeNull();
});
