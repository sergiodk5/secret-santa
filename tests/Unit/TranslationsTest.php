<?php

test('every frontend text has a Greek translation', function () {
    $root = dirname(__DIR__, 2);
    $greek = json_decode(file_get_contents("{$root}/lang/el.json"), true, flags: JSON_THROW_ON_ERROR);

    $files = new RegexIterator(
        new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$root}/resources/js")),
        '/\.(vue|ts)$/',
    );

    $missing = [];

    foreach ($files as $file) {
        preg_match_all('/\$t\(\s*([\'"])(.*?)(?<!\\\\)\1/s', file_get_contents($file->getPathname()), $matches);

        foreach ($matches[2] as $key) {
            $key = str_replace("\\'", "'", $key);

            if (! array_key_exists($key, $greek)) {
                $missing[] = $key;
            }
        }
    }

    expect(array_values(array_unique($missing)))->toBe([]);
});
