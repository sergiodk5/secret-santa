<?php

test('the end-to-end helper routes do not exist outside the e2e environment', function (string $method, string $uri) {
    $response = $this->json($method, $uri, ['email' => 'someone@example.com']);

    $response->assertNotFound();
})->with([
    'create users' => ['POST', '/__e2e/users'],
    'log in as anyone' => ['POST', '/__e2e/login'],
    'build groups' => ['POST', '/__e2e/groups'],
    'read emails' => ['GET', '/__e2e/mails'],
]);
