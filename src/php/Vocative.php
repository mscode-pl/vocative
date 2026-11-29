<?php

namespace MSCode\Vocative;

use InvalidArgumentException;
use MSCode\Vocative\Languages\Croatian;
use MSCode\Vocative\Languages\Czech;
use MSCode\Vocative\Languages\Polish;
use MSCode\Vocative\Languages\Serbian;
use MSCode\Vocative\Languages\Ukrainian;

final class Vocative
{
    private const LANGUAGES = [
        'pl' => Polish::class,
        'cs' => Czech::class,
        'hr' => Croatian::class,
        'sr' => Serbian::class,
        'uk' => Ukrainian::class,
    ];

    public static function pl(): Polish
    {
        return new Polish();
    }

    public static function cs(): Czech
    {
        return new Czech();
    }

    public static function hr(): Croatian
    {
        return new Croatian();
    }

    public static function sr(): Serbian
    {
        return new Serbian();
    }

    public static function uk(): Ukrainian
    {
        return new Ukrainian();
    }

    // Regional codes such as "pl-PL" or "sr_Latn" fall back to the base language.
    public static function for(string $code): Language
    {
        $key = strtolower($code);
        $class = self::LANGUAGES[$key] ?? self::LANGUAGES[preg_split('/[-_]/', $key)[0]] ?? null;
        if ($class === null) {
            throw new InvalidArgumentException("No vocative rules for language \"{$code}\". Available: ".implode(', ', array_keys(self::LANGUAGES)).'.');
        }

        return new $class();
    }

    /** @return list<string> */
    public static function languages(): array
    {
        return array_keys(self::LANGUAGES);
    }
}
