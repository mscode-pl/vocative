<?php

namespace MSCode\Vocative;

use InvalidArgumentException;
use MSCode\Vocative\Languages\Polish;

final class Vocative
{
    private const LANGUAGES = ['pl' => Polish::class];

    public static function pl(): Polish
    {
        return new Polish();
    }

    public static function for(string $code): Language
    {
        $class = self::LANGUAGES[strtolower($code)] ?? null;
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
