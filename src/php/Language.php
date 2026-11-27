<?php

namespace MSCode\Vocative;

interface Language
{
    public function code(): string;

    public function vocative(string $name): string;

    /** @return 'm'|'f'|null */
    public function gender(string $name): ?string;

    public function salutation(string $name, bool $formal = false): string;
}
