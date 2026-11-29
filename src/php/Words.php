<?php

namespace MSCode\Vocative;

/** @internal */
final class Words
{
    private const WORD = "/[\\p{L}\\p{M}'’]+/u";

    // Account names such as "Kasia9632", "KasiaDy12653" or "ania.k" keep only the leading name.
    public static function clean(string $name): string
    {
        $dropped = false;
        $out = (string) preg_replace_callback('/(\s*)(\S+)/u', function (array $m) use (&$dropped): string {
            $word = self::cleanWord($m[2]);
            if ($word === '') {
                $dropped = true;

                return '';
            }

            return $m[1].$word;
        }, $name);

        return $dropped ? trim($out) : $out;
    }

    private static function cleanWord(string $token): string
    {
        $word = (string) preg_replace('/^[^\p{L}]+/u', '', $token);
        $head = preg_match("/^[\p{L}\p{M}'’-]+/u", $word, $m) ? $m[0] : '';
        $rest = substr($word, strlen($head));
        $camel = preg_match('/\p{Ll}(?=\p{Lu})/u', $head, $c, PREG_OFFSET_CAPTURE) ? $c[0] : null;
        if ($camel === null && ($rest === '' || preg_match('/^[.,!?;:)]+$/', $rest))) {
            return $word;
        }
        $kept = $camel === null ? rtrim($head, '-') : substr($head, 0, $camel[1] + strlen($camel[0]));

        // A single letter left over from "xX_123" is not a name.
        return mb_strlen($kept) < 2 ? '' : $kept;
    }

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
