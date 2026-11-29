<?php

namespace MSCode\Vocative\Languages;

/**
 * @internal Shared by Serbian and Croatian; mirrors src/js/bcms/rules.ts. Rules and exceptions
 * work on Latin script; Serbian Cyrillic is transliterated in and out, one letter to one.
 */
final class SerboCroatian
{
    private const TO_LATIN = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'ђ' => 'đ', 'е' => 'e', 'ж' => 'ž', 'з' => 'z',
        'и' => 'i', 'ј' => 'j', 'к' => 'k', 'л' => 'l', 'љ' => 'lj', 'м' => 'm', 'н' => 'n', 'њ' => 'nj', 'о' => 'o',
        'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'ћ' => 'ć', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c',
        'ч' => 'č', 'џ' => 'dž', 'ш' => 'š',
    ];

    private const VOCATIVE = [
        'aleksandar' => 'aleksandre',
        'dimitar' => 'dimitre',
        'petar' => 'petre',
    ];

    private const GENDER = [
        'andrija' => 'm',
        'dolores' => 'f',
        'ilija' => 'm',
        'ines' => 'f',
        'ivica' => 'm',
        'jovica' => 'm',
        'karmen' => 'f',
        'luka' => 'm',
        'nemanja' => 'm',
        'nikola' => 'm',
        'nives' => 'f',
        'perica' => 'm',
        'saša' => null,
        'siniša' => 'm',
        'toma' => 'm',
    ];

    private const VELAR = ['k' => 'če', 'g' => 'že', 'h' => 'še'];

    public static function isCyrillic(string $word): bool
    {
        return (bool) preg_match('/[а-шђјљњћџ]/u', $word);
    }

    /** @return 'm'|'f'|null */
    public static function gender(string $word): ?string
    {
        $latin = strtr($word, self::TO_LATIN);

        return array_key_exists($latin, self::GENDER) ? self::GENDER[$latin] : self::latinGender($latin);
    }

    /** @param 'm'|'f'|null $gender */
    public static function vocative(string $word, ?string $gender): string
    {
        $latin = strtr($word, self::TO_LATIN);
        $form = self::latinVocative($latin, $gender ?? self::latinGender($latin));

        return self::isCyrillic($word) ? strtr($form, array_flip(self::TO_LATIN)) : $form;
    }

    /** @return 'm'|'f' */
    private static function latinGender(string $word): string
    {
        return str_ends_with($word, 'a') ? 'f' : 'm';
    }

    private static function latinVocative(string $word, string $gender): string
    {
        if (array_key_exists($word, self::VOCATIVE)) {
            return self::VOCATIVE[$word];
        }
        if (str_ends_with($word, 'ica')) {
            return mb_substr($word, 0, -1).'e';
        }
        if ($gender === 'f' || preg_match('/[aeiou]$/u', $word)) {
            return $word;
        }
        $velar = self::VELAR[mb_substr($word, -1)] ?? null;
        if ($velar !== null) {
            return mb_substr($word, 0, -1).$velar;
        }
        if (preg_match('/(?:[čćšžđj]|lj|nj|dž)$/u', $word)) {
            return $word.'u';
        }

        return $word.'e';
    }
}
