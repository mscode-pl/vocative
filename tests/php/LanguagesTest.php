<?php

use MSCode\Vocative\Vocative;

function fixtureRows(string $file): array
{
    return json_decode(file_get_contents(__DIR__."/../fixtures/{$file}"), true, flags: JSON_THROW_ON_ERROR);
}

dataset('names', function () {
    foreach (['uk', 'cs', 'sr', 'hr'] as $code) {
        foreach (fixtureRows("{$code}.json") as $c) {
            yield "{$code} {$c['name']}" => [$code, $c];
        }
    }
});

dataset('language cases', function () {
    foreach (['uk', 'cs', 'sr', 'hr'] as $code) {
        foreach (fixtureRows("{$code}-cases.json") as $c) {
            yield "{$code} \"{$c['name']}\"" => [$code, $c];
        }
    }
});

it('inflects real names', function (string $code, array $c) {
    $language = Vocative::for($code);
    expect($language->vocative($c['name']))->toBe($c['vocative'])
        ->and($language->gender($c['name']))->toBe($c['gender']);
})->with('names');

it('handles edge cases in every language', function (string $code, array $c) {
    $language = Vocative::for($code);
    expect($language->vocative($c['name']))->toBe($c['vocative'])
        ->and($language->gender($c['name']))->toBe($c['gender']);
    if (array_key_exists('formal', $c)) {
        expect($language->salutation($c['name'], formal: true))->toBe($c['formal']);
    }
})->with('language cases');
