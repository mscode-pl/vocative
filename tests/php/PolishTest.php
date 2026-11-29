<?php

use MSCode\Vocative\Vocative;

function loadFixture(string $file): array
{
    return json_decode(file_get_contents(__DIR__."/../fixtures/{$file}"), true, flags: JSON_THROW_ON_ERROR);
}

dataset('dictionary', fn () => array_map(fn ($c) => [$c], loadFixture('pl.json')));
dataset('cases', fn () => array_map(fn ($c) => [$c], loadFixture('pl-cases.json')));

it('matches the dictionary', function (array $c) {
    $pl = Vocative::pl();
    expect($pl->vocative($c['name']))->toBe($c['vocative'])
        ->and($pl->gender($c['name']))->toBe($c['gender']);
})->with('dictionary');

it('handles edge cases', function (array $c) {
    $pl = Vocative::pl();
    expect($pl->vocative($c['name']))->toBe($c['vocative'])
        ->and($pl->gender($c['name']))->toBe($c['gender']);
    if (array_key_exists('formal', $c)) {
        expect($pl->salutation($c['name'], formal: true))->toBe($c['formal']);
    }
})->with('cases');

it('matches the snapshot of every common name', function () {
    $pl = Vocative::pl();
    $rows = loadFixture('pl-snapshot.json');
    $wrong = array_values(array_filter($rows, fn ($r) => $pl->vocative($r[0]) !== $r[1] || $pl->gender($r[0]) !== $r[2]));
    expect(count($rows))->toBeGreaterThan(3000)
        ->and($wrong)->toBe([]);
});

it('returns the vocative as the informal salutation', function () {
    expect(Vocative::pl()->salutation('Mateusz'))->toBe('Mateuszu');
});

it('picks a language by code', function () {
    expect(Vocative::for('PL')->vocative('Anna'))->toBe('Anno')
        ->and(Vocative::for('sr_Latn')->vocative('Petar'))->toBe('Petre')
        ->and(Vocative::languages())->toBe(['pl', 'cs', 'hr', 'sr', 'uk']);
});

it('rejects a language it does not know', function () {
    Vocative::for('xx');
})->throws(InvalidArgumentException::class, 'Available: pl, cs, hr, sr, uk');
