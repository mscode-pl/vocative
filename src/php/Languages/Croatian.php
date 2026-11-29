<?php

namespace MSCode\Vocative\Languages;

use MSCode\Vocative\BaseLanguage;

// Mirrors src/js/hr.
final class Croatian extends BaseLanguage
{
    public function code(): string
    {
        return 'hr';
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
        return $gender === 'f' ? 'Gospođo' : 'Gospodine';
    }
}
