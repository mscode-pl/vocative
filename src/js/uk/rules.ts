import type { Gender } from '../types.js';

const CYRILLIC = /[а-яґєії]/;
const VOWEL = /[аеєиіїоуюя'’ʼ]/;

export function ruleGender(name: string): Gender | null {
  if (!CYRILLIC.test(name)) return null;
  return /[ая]$/.test(name) ? 'f' : 'm';
}

function softA(name: string): string {
  const before = name.slice(-2, -1);
  // Марія, Софія take -є; a doubled consonant (Ілля) takes -е; the rest (Наталя, Оля) take -ю.
  if (VOWEL.test(before)) return `${name.slice(0, -1)}є`;
  if (before === name.slice(-3, -2)) return `${name.slice(0, -1)}е`;
  return `${name.slice(0, -1)}ю`;
}

// Works on a single lowercase word. Names outside Cyrillic come back unchanged.
export function ruleVocative(name: string, gender: Gender | null): string {
  if (!CYRILLIC.test(name)) return name;
  if (name.endsWith('а')) return `${name.slice(0, -1)}о`;
  if (name.endsWith('я')) return softA(name);
  if (gender === 'f') return name;
  if (name.endsWith('ко')) return `${name.slice(0, -1)}у`;
  if (name.endsWith('о')) return `${name.slice(0, -1)}е`;
  if (/[еєиіїую]$/.test(name)) return name;
  if (name.endsWith('й')) return `${name.slice(0, -1)}ю`;
  if (name.endsWith('ь')) return `${name.slice(0, -1)}ю`;
  if (/[кгґх]$/.test(name)) return `${name}у`;
  return `${name}е`;
}
