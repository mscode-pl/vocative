<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\BaseLanguage;

// Mirrors src/js/uk; tests/fixtures keeps both in step.
final class Ukrainian extends BaseLanguage
{
    private const VOCATIVE = [
        'ігор' => 'ігорю',
        'лазар' => 'лазарю',
        'любов' => 'любове',
    ];

    private const GENDER = [
        'валя' => null,
        'женя' => null,
        'ілля' => 'm',
        'кузьма' => 'm',
        'лука' => 'm',
        'любов' => 'f',
        'микола' => 'm',
        'мусій' => 'm',
        'нікіта' => 'm',
        'сава' => 'm',
        'саша' => null,
        'фома' => 'm',
        'хома' => 'm',
    ];

    private const CYRILLIC = '/[а-яґєії]/u';

    public function code(): string
    {
        return 'uk';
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
        if (! preg_match(self::CYRILLIC, $word)) {
            return null;
        }

        return preg_match('/[ая]$/u', $word) ? 'f' : 'm';
    }

    protected function inflect(string $word, ?string $gender): string
    {
        if (! preg_match(self::CYRILLIC, $word)) {
            return $word;
        }
        $stem = mb_substr($word, 0, -1);
        if (str_ends_with($word, 'а')) {
            return $stem.'о';
        }
        if (str_ends_with($word, 'я')) {
            $before = mb_substr($word, -2, 1);
            // Марія, Софія take -є; a doubled consonant (Ілля) takes -е; the rest (Наталя, Оля) take -ю.
            if (preg_match("/[аеєиіїоуюя'’ʼ]/u", $before)) {
                return $stem.'є';
            }
            if ($before === mb_substr($word, -3, 1)) {
                return $stem.'е';
            }

            return $stem.'ю';
        }
        if ($gender === 'f') {
            return $word;
        }

        return match (true) {
            str_ends_with($word, 'ко') => $stem.'у',
            str_ends_with($word, 'о') => $stem.'е',
            (bool) preg_match('/[еєиіїую]$/u', $word) => $word,
            str_ends_with($word, 'й'), str_ends_with($word, 'ь') => $stem.'ю',
            (bool) preg_match('/[кгґх]$/u', $word) => $word.'у',
            default => $word.'е',
        };
    }

    protected function title(string $gender, string $name): string
    {
        return $gender === 'f' ? 'Пані' : 'Пане';
    }
}
