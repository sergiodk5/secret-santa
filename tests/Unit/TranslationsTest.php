<?php

function translationKeysIn(string $directory, string $extensions, string $pattern): array
{
    $files = new RegexIterator(
        new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory)),
        "/\.({$extensions})$/",
    );

    $keys = [];

    foreach ($files as $file) {
        preg_match_all($pattern, file_get_contents($file->getPathname()), $matches);

        foreach ($matches[2] as $key) {
            $keys[] = str_replace("\\'", "'", $key);
        }
    }

    return $keys;
}

test('every text has a Greek translation', function (string $directory, string $extensions, string $pattern) {
    $root = dirname(__DIR__, 2);
    $greek = json_decode(file_get_contents("{$root}/lang/el.json"), true, flags: JSON_THROW_ON_ERROR);

    $missing = array_filter(
        translationKeysIn("{$root}/{$directory}", $extensions, $pattern),
        fn (string $key) => ! array_key_exists($key, $greek),
    );

    expect(array_values(array_unique($missing)))->toBe([]);
})->with([
    'frontend' => ['resources/js', 'vue|ts', '/\$t\(\s*([\'"])(.*?)(?<!\\\\)\1/s'],
    'backend' => ['app', 'php', '/(__|trans_choice)\(\s*\'((?:[^\'\\\\]|\\\\.)*)\'/'],
    'emails' => ['resources/views', 'php', '/(__|trans_choice)\(\s*\'((?:[^\'\\\\]|\\\\.)*)\'/'],
]);
