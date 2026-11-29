import type { Gender, Language, SalutationOptions } from './types.js';
import { clean, firstWord, mapWords, restoreCase } from './words.js';

export interface LanguageRules {
  code: string;
  vocatives: Record<string, string>;
  genders: Record<string, Gender | null>;
  // Both rules get one lowercase word.
  ruleGender(word: string): Gender | null;
  ruleVocative(word: string, gender: Gender | null): string;
  title(gender: Gender, name: string): string;
}

export function createLanguage(rules: LanguageRules): Language {
  const lookupGender = (word: string): Gender | null => {
    const key = word.toLowerCase();
    return Object.hasOwn(rules.genders, key) ? rules.genders[key] : rules.ruleGender(key);
  };

  const gender = (name: string): Gender | null => {
    const word = firstWord(clean(name));
    return word ? lookupGender(word) : null;
  };

  const vocative = (input: string): string => {
    const name = clean(input);
    const first = firstWord(name);
    if (!first) return name;
    const resolved = lookupGender(first);
    return mapWords(name, (word) => {
      // Initials ("Jan K.") stay as they are.
      if ([...word].length === 1) return word;
      const key = word.toLowerCase();
      const form = Object.hasOwn(rules.vocatives, key)
        ? rules.vocatives[key]
        : rules.ruleVocative(key, resolved ?? rules.ruleGender(key));
      return restoreCase(word, form);
    });
  };

  const salutation = (name: string, options: SalutationOptions = {}): string => {
    const form = vocative(name.trim());
    if (!options.formal) return form;
    const resolved = gender(name);
    return resolved && form ? `${rules.title(resolved, form)} ${form}` : form;
  };

  return { code: rules.code, vocative, gender, salutation };
}
