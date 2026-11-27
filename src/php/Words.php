<?php

namespace MSCode\Vocative;

/** @internal */
final class Words
{
    private const WORD = "/[\\p{L}\\p{M}'’]+/u";

    /** @param callable(string): string $fn */
    public static function map(string $name, callable $fn): string
    {
        return (string) preg_replace_callback(self::WORD, fn (array $m) => $fn($m[0]), $name);
    }

    public static function first(string $name): ?string
    {
        return preg_match(self::WORD, $name, $m) ? $m[0] : null;
    }

    // Keeps the caller's casing for the part of the word that did not change.
    public static function restoreCase(string $source, string $lower): string
    {
        $upper = $source === mb_strtoupper($source) && $source !== mb_strtolower($source);
        $original = mb_str_split($source);
        $out = '';
        foreach (mb_str_split($lower) as $i => $char) {
            $kept = $original[$i] ?? null;
            if ($kept !== null && mb_strtolower($kept) === $char) {
                $out .= $kept;
            } else {
                $out .= $upper ? mb_strtoupper($char) : $char;
            }
        }

        return $out;
    }
}
