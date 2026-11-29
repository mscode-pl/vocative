import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import { croatian, czech, type Language, serbian, ukrainian } from '../../src/js/index.js';

interface NameCase {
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

describe.each<[string, Language]>([
  ['uk', ukrainian],
  ['cs', czech],
  ['sr', serbian],
  ['hr', croatian],
])('%s', (code, language) => {
  it('has the right code', () => expect(language.code).toBe(code));

  it.each(load<NameCase>(`${code}.json`))('inflects $name', (c) => {
    expect(language.vocative(c.name)).toBe(c.vocative);
    expect(language.gender(c.name)).toBe(c.gender);
  });

  it.each(load<EdgeCase>(`${code}-cases.json`))('handles "$name"', (c) => {
    expect(language.vocative(c.name)).toBe(c.vocative);
    expect(language.gender(c.name)).toBe(c.gender);
    if (c.formal !== undefined) expect(language.salutation(c.name, { formal: true })).toBe(c.formal);
  });
});
