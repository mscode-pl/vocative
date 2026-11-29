import { ruleGender, ruleVocative } from '../bcms/rules.js';
import { createLanguage } from '../core.js';
import type { Gender, Language, SalutationOptions } from '../types.js';

export const croatian: Language = createLanguage({
  code: 'hr',
  vocatives: {},
  genders: {},
  ruleGender,
  ruleVocative,
  title: (gender) => (gender === 'f' ? 'Gospođo' : 'Gospodine'),
});

export const { vocative, gender, salutation } = croatian;

export type { Gender, Language, SalutationOptions };
