<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\BaseLanguage;

// Mirrors src/js/sr; accepts Cyrillic and Latin script.
final class Serbian extends BaseLanguage
{
    public function code(): string
    {
        return 'sr';
    }

    protected function vocatives(): array
    {
        return [];
    }

    protected function genders(): array
    {
        return [];
    }

    protected function guessGender(string $word): ?string
    {
        return SerboCroatian::gender($word);
    }

    protected function inflect(string $word, ?string $gender): string
    {
        return SerboCroatian::vocative($word, $gender);
    }

    protected function title(string $gender, string $name): string
    {
        $cyrillic = SerboCroatian::isCyrillic(mb_strtolower($name));
        if ($gender === 'f') {
            return $cyrillic ? 'Госпођо' : 'Gospođo';
        }

        return $cyrillic ? 'Господине' : 'Gospodine';
    }
}
