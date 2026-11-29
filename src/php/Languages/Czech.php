<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\BaseLanguage;

// Mirrors src/js/cs; tests/fixtures keeps both in step.
final class Czech extends BaseLanguage
{
    private const VOCATIVE = [
        'daniel' => 'danieli',
        'karel' => 'karle',
        'marcel' => 'marceli',
        'michael' => 'michaeli',
        'pavel' => 'pavle',
        'vavřinec' => 'vavřinci',
    ];

    private const GENDER = [
        'carmen' => 'f',
        'dagmar' => 'f',
        'ester' => 'f',
        'franta' => 'm',
        'honza' => 'm',
        'ingrid' => 'f',
        'jirka' => 'm',
        'miriam' => 'f',
        'míša' => null,
        'noemi' => 'f',
        'ondra' => 'm',
        'pepa' => 'm',
        'rút' => 'f',
        'saša' => null,
        'standa' => 'm',
    ];

    private const SOFT_E = ['n' => 'ň', 'd' => 'ď', 't' => 'ť'];

    public function code(): string
    {
        return 'cs';
    }

    protected function vocatives(): array
    {
        return self::VOCATIVE;
    }

    protected function genders(): array
    {
        return self::GENDER;
    }

    protected function guessGender(string $word): ?string
    {
        return preg_match('/(?:a|e|ie)$/u', $word) ? 'f' : 'm';
    }

    protected function inflect(string $word, ?string $gender): string
    {
        if (str_ends_with($word, 'a')) {
            return mb_substr($word, 0, -1).'o';
        }
        if (($gender ?? $this->guessGender($word)) === 'f' || preg_match('/[eéiíoóuůúyý]$/u', $word)) {
            return $word;
        }
        // A fleeting -e- drops before -ku: Marek, Marku; Zdeněk, Zdeňku.
        if (preg_match('/^(.*[^aeiouyáéíóúůý])(ě|e)k$/u', $word, $m)) {
            $stem = $m[2] === 'ě'
                ? (string) preg_replace_callback('/[ndt]$/u', fn (array $c) => self::SOFT_E[$c[0]], $m[1])
                : $m[1];

            return $stem.'ku';
        }

        return match (true) {
            (bool) preg_match('/(?:ch|[kgh])$/u', $word) => $word.'u',
            (bool) preg_match('/[^aeiouyáéíóúůý]r$/u', $word) => mb_substr($word, 0, -1).'ře',
            (bool) preg_match('/[šžčřcjďťňsxz]$/u', $word) => $word.'i',
            default => $word.'e',
        };
    }

    protected function title(string $gender, string $name): string
    {
        return $gender === 'f' ? 'Paní' : 'Pane';
    }
}
