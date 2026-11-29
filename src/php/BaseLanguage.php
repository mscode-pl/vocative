<?php

namespace MSCode\Vocative;

// Mirrors src/js/core.ts; each language only supplies its rules and exceptions.
abstract class BaseLanguage implements Language
{
    /** @return array<string, string> */
    abstract protected function vocatives(): array;

    /** @return array<string, 'm'|'f'|null> */
    abstract protected function genders(): array;

    /** @return 'm'|'f'|null */
    abstract protected function guessGender(string $word): ?string;

    /** @param 'm'|'f'|null $gender */
    abstract protected function inflect(string $word, ?string $gender): string;

    /** @param 'm'|'f' $gender */
    abstract protected function title(string $gender, string $name): string;

    public function gender(string $name): ?string
    {
        $word = Words::first(Words::clean($name));

        return $word === null ? null : $this->lookupGender($word);
    }

    public function vocative(string $name): string
    {
        $name = Words::clean($name);
        $first = Words::first($name);
        if ($first === null) {
            return $name;
        }
        $resolved = $this->lookupGender($first);
        $vocatives = $this->vocatives();

        return Words::map($name, function (string $word) use ($resolved, $vocatives): string {
            // Initials ("Jan K.") stay as they are.
            if (mb_strlen($word) === 1) {
                return $word;
            }
            $key = mb_strtolower($word);
            $form = array_key_exists($key, $vocatives)
                ? $vocatives[$key]
                : $this->inflect($key, $resolved ?? $this->guessGender($key));

            return Words::restoreCase($word, $form);
        });
    }

    public function salutation(string $name, bool $formal = false): string
    {
        $form = $this->vocative(trim($name));
        if (! $formal) {
            return $form;
        }
        $resolved = $this->gender($name);

        return $resolved !== null && $form !== '' ? $this->title($resolved, $form).' '.$form : $form;
    }

    /** @return 'm'|'f'|null */
    private function lookupGender(string $word): ?string
    {
        $key = mb_strtolower($word);
        $genders = $this->genders();

        return array_key_exists($key, $genders) ? $genders[$key] : $this->guessGender($key);
    }
}
