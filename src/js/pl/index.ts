import type { Gender, Language, SalutationOptions } from '../types.js';
import { firstWord, mapWords, restoreCase } from '../words.js';
import { GENDER, VOCATIVE } from './data.js';
import { ruleGender, ruleVocative } from './rules.js';

const lookupGender = (word: string): Gender | null => {
  const key = word.toLowerCase();
  return Object.hasOwn(GENDER, key) ? GENDER[key] : ruleGender(key);
};

export function gender(name: string): Gender | null {
  const word = firstWord(name);
  return word ? lookupGender(word) : null;
}

export function vocative(name: string): string {
  const first = firstWord(name);
  if (!first) return name;
  const resolved = lookupGender(first);
  return mapWords(name, (word) => {
    // Initials ("Jan K.") stay as they are.
    if (word.length === 1) return word;
    const key = word.toLowerCase();
    const form = Object.hasOwn(VOCATIVE, key) ? VOCATIVE[key] : ruleVocative(key, resolved ?? ruleGender(key));
    return restoreCase(word, form);
  });
}

export function salutation(name: string, options: SalutationOptions = {}): string {
  const form = vocative(name.trim());
  if (!options.formal) return form;
  const resolved = gender(name);
  if (resolved === 'f') return `Pani ${form}`;
  if (resolved === 'm') return `Panie ${form}`;
  return form;
}

export const polish: Language = { code: 'pl', vocative, gender, salutation };

export type { Gender, Language, SalutationOptions };
