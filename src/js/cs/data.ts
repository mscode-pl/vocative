import type { Gender } from '../types.js';

// Names the rules get wrong. Keep this to exceptions.
export const VOCATIVE: Record<string, string> = {
  daniel: 'danieli',
  karel: 'karle',
  marcel: 'marceli',
  michael: 'michaeli',
  pavel: 'pavle',
  vavřinec: 'vavřinci',
};

export const GENDER: Record<string, Gender | null> = {
  carmen: 'f',
  dagmar: 'f',
  ester: 'f',
  franta: 'm',
  honza: 'm',
  ingrid: 'f',
  jirka: 'm',
  miriam: 'f',
  míša: null,
  noemi: 'f',
  ondra: 'm',
  pepa: 'm',
  rút: 'f',
  saša: null,
  standa: 'm',
};
