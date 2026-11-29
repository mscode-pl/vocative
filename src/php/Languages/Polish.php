<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\BaseLanguage;

// Mirrors src/js/pl/rules.ts; tests/fixtures keeps both in step.
final class Polish extends BaseLanguage
{
    private const SOFTEN = ['si' => 'ś', 'zi' => 'ź', 'ci' => 'ć', 'ni' => 'ń', 'dzi' => 'dź'];

    private const SOFT_FINAL = ['ś' => 'siu', 'ź' => 'ziu', 'ć' => 'ciu', 'ń' => 'niu'];

    public function code(): string
    {
        return 'pl';
    }

    protected function vocatives(): array
    {
        return PolishData::VOCATIVE;
    }

    protected function genders(): array
    {
        return PolishData::GENDER;
    }

    protected function guessGender(string $word): ?string
    {
        return self::ruleGender($word);
    }

    protected function inflect(string $word, ?string $gender): string
    {
        return self::ruleVocative($word, $gender ?? self::ruleGender($word));
    }

    protected function title(string $gender, string $name): string
    {
        return $gender === 'f' ? 'Pani' : 'Panie';
    }

    public static function ruleGender(string $name): string
    {
        return str_ends_with($name, 'a') ? 'f' : 'm';
    }

    public static function ruleVocative(string $name, string $gender): string
    {
        return $gender === 'f' ? self::feminine($name) : self::masculine($name);
    }

    private static function feminine(string $name): string
    {
        if (! str_ends_with($name, 'a')) {
            return $name;
        }
        // Diminutives whose -i- only softens the consonant (Kasia, Ania, Jadzia) take -u, not -o.
        if (preg_match('/(?:dz|[szc])ia$/u', $name) || (preg_match('/nia$/u', $name) && mb_strlen($name) <= 6)) {
            return mb_substr($name, 0, -1).'u';
        }
        if (preg_match('/^[^aeiouy]?[aeiouy]la$/u', $name)) {
            return mb_substr($name, 0, -1).'u';
        }

        return mb_substr($name, 0, -1).'o';
    }

    private static function masculine(string $name): string
    {
        if (str_ends_with($name, 'a')) {
            return mb_substr($name, 0, -1).'o';
        }
        if (preg_match('/[eioóuyąę]$/u', $name)) {
            return $name;
        }
        if (preg_match('/^(.*[^aeiouy]i?)ek$/u', $name, $m)) {
            $stem = preg_replace_callback('/(dzi|si|zi|ci|ni)$/u', fn (array $s) => self::SOFTEN[$s[1]], $m[1]);

            return $stem.'ku';
        }
        if (preg_match('/weł$/u', $name)) {
            return mb_substr($name, 0, -2).'le';
        }
        if (preg_match('/[^aeiouy][dpt]er$/u', $name)) {
            return mb_substr($name, 0, -2).'rze';
        }

        $soft = self::SOFT_FINAL[mb_substr($name, -1)] ?? null;
        if ($soft !== null) {
            return mb_substr($name, 0, -1).$soft;
        }
        if (preg_match('/(?:sz|cz|rz|ż|dż|dz|ch|[jlckgh])$/u', $name)) {
            return $name.'u';
        }

        return match (true) {
            str_ends_with($name, 'st') => mb_substr($name, 0, -2).'ście',
            str_ends_with($name, 'sł') => mb_substr($name, 0, -2).'śle',
            str_ends_with($name, 't') => mb_substr($name, 0, -1).'cie',
            str_ends_with($name, 'd') => mb_substr($name, 0, -1).'dzie',
            str_ends_with($name, 'r') => $name.'ze',
            str_ends_with($name, 'ł') => mb_substr($name, 0, -1).'le',
            str_ends_with($name, 'x') => mb_substr($name, 0, -1).'ksie',
            default => $name.'ie',
        };
    }
}
