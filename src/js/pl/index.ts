import { createLanguage } from '../core.js';
import type { Gender, Language, SalutationOptions } from '../types.js';
import { GENDER, VOCATIVE } from './data.js';
import { ruleGender, ruleVocative } from './rules.js';

export const polish: Language = createLanguage({
  code: 'pl',
  vocatives: VOCATIVE,
  genders: GENDER,
  ruleGender,
  ruleVocative: (word, gender) => ruleVocative(word, gender ?? ruleGender(word)),
  title: (gender) => (gender === 'f' ? 'Pani' : 'Panie'),
});

export const { vocative, gender, salutation } = polish;

export type { Gender, Language, SalutationOptions };
