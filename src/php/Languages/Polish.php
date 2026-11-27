<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\Language;
use MSCode\Vocative\Words;

// Mirrors src/js/pl/rules.ts and src/js/pl/index.ts; tests/fixtures keeps both in step.
final class Polish implements Language
{
    private const SOFTEN = ['si' => 'ś', 'zi' => 'ź', 'ci' => 'ć', 'ni' => 'ń', 'dzi' => 'dź'];

    private const SOFT_FINAL = ['ś' => 'siu', 'ź' => 'ziu', 'ć' => 'ciu', 'ń' => 'niu'];

    public function code(): string
    {
        return 'pl';
    }

    public function gender(string $name): ?string
    {
        $word = Words::first($name);

        return $word === null ? null : $this->lookupGender($word);
    }

    public function vocative(string $name): string
    {
        $first = Words::first($name);
        if ($first === null) {
            return $name;
        }
        $resolved = $this->lookupGender($first);

        return Words::map($name, function (string $word) use ($resolved): string {
            // Initials ("Jan K.") stay as they are.
            if (mb_strlen($word) === 1) {
                return $word;
            }
            $key = mb_strtolower($word);
            $form = array_key_exists($key, PolishData::VOCATIVE)
                ? PolishData::VOCATIVE[$key]
                : self::ruleVocative($key, $resolved ?? self::ruleGender($key));

            return Words::restoreCase($word, $form);
        });
    }

    public function salutation(string $name, bool $formal = false): string
    {
        $form = $this->vocative(trim($name));
        if (! $formal) {
            return $form;
        }

        return match ($this->gender($name)) {
            'f' => "Pani {$form}",
            'm' => "Panie {$form}",
            default => $form,
        };
    }

    private function lookupGender(string $word): ?string
    {
        $key = mb_strtolower($word);

        return array_key_exists($key, PolishData::GENDER) ? PolishData::GENDER[$key] : self::ruleGender($key);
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
