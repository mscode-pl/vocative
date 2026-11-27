import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import { polish } from '../../src/js/index.js';
import { gender, salutation, vocative } from '../../src/js/pl/index.js';

interface DictionaryCase {
  name: string;
  gender: 'm' | 'f';
  vocative: string;
}

interface EdgeCase {
  name: string;
  vocative: string;
  gender: 'm' | 'f' | null;
  formal?: string;
}

const load = <T>(file: string): T[] =>
  JSON.parse(readFileSync(new URL(`../fixtures/${file}`, import.meta.url), 'utf8'));

describe('polish', () => {
  it.each(load<DictionaryCase>('pl.json'))('matches the dictionary for $name', (c) => {
    expect(vocative(c.name)).toBe(c.vocative);
    expect(gender(c.name)).toBe(c.gender);
  });

  it.each(load<EdgeCase>('pl-cases.json'))('handles "$name"', (c) => {
    expect(vocative(c.name)).toBe(c.vocative);
    expect(gender(c.name)).toBe(c.gender);
    if (c.formal !== undefined) expect(salutation(c.name, { formal: true })).toBe(c.formal);
  });

  it('matches the snapshot of every common name', () => {
    const rows = load<[string, string, 'm' | 'f' | null]>('pl-snapshot.json');
    const wrong = rows.filter(([name, v, g]) => vocative(name) !== v || gender(name) !== g);
    expect(rows.length).toBeGreaterThan(3000);
    expect(wrong).toEqual([]);
  });

  it('returns the vocative as the informal salutation', () => {
    expect(salutation('Mateusz')).toBe('Mateuszu');
  });

  it('exposes the same functions on the language object', () => {
    expect(polish.code).toBe('pl');
    expect(polish.vocative('Anna')).toBe('Anno');
    expect(polish.gender('Kuba')).toBe('m');
  });
});
