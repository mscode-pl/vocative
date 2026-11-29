import { isCyrillic, ruleGender, ruleVocative } from '../bcms/rules.js';
import { createLanguage } from '../core.js';
import type { Gender, Language, SalutationOptions } from '../types.js';

export const serbian: Language = createLanguage({
  code: 'sr',
  vocatives: {},
  genders: {},
  ruleGender,
  ruleVocative,
  title: (gender, name) => {
    const cyrillic = isCyrillic(name.toLowerCase());
    if (gender === 'f') return cyrillic ? 'Госпођо' : 'Gospođo';
    return cyrillic ? 'Господине' : 'Gospodine';
  },
});

export const { vocative, gender, salutation } = serbian;

export type { Gender, Language, SalutationOptions };
