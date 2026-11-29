import { createLanguage } from '../core.js';
import type { Gender, Language, SalutationOptions } from '../types.js';
import { GENDER, VOCATIVE } from './data.js';
import { ruleGender, ruleVocative } from './rules.js';

export const ukrainian: Language = createLanguage({
  code: 'uk',
  vocatives: VOCATIVE,
  genders: GENDER,
  ruleGender,
  ruleVocative,
  title: (gender) => (gender === 'f' ? 'Пані' : 'Пане'),
});

export const { vocative, gender, salutation } = ukrainian;

export type { Gender, Language, SalutationOptions };
