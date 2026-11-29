import type { Gender } from '../types.js';

// Names the rules get wrong. Keep this to exceptions.
export const VOCATIVE: Record<string, string> = {
  ігор: 'ігорю',
  лазар: 'лазарю',
  любов: 'любове',
};

export const GENDER: Record<string, Gender | null> = {
  валя: null,
  женя: null,
  ілля: 'm',
  кузьма: 'm',
  лука: 'm',
  любов: 'f',
  микола: 'm',
  мусій: 'm',
  нікіта: 'm',
  сава: 'm',
  саша: null,
  фома: 'm',
  хома: 'm',
};
