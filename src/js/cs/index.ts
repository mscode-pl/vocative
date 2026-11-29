import { createLanguage } from '../core.js';
import type { Gender, Language, SalutationOptions } from '../types.js';
import { GENDER, VOCATIVE } from './data.js';
import { ruleGender, ruleVocative } from './rules.js';

export const czech: Language = createLanguage({
  code: 'cs',
  vocatives: VOCATIVE,
  genders: GENDER,
  ruleGender,
  ruleVocative,
  title: (gender) => (gender === 'f' ? 'Paní' : 'Pane'),
});

export const { vocative, gender, salutation } = czech;

export type { Gender, Language, SalutationOptions };
