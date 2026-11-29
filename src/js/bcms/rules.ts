// Shared by Serbian and Croatian. Rules and exceptions work on Latin script; Serbian Cyrillic is
// transliterated in and out, which is lossless because the two alphabets map one to one.
import type { Gender } from '../types.js';

const TO_LATIN: Record<string, string> = {
  а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', ђ: 'đ', е: 'e', ж: 'ž', з: 'z', и: 'i', ј: 'j', к: 'k', л: 'l', љ: 'lj',
  м: 'm', н: 'n', њ: 'nj', о: 'o', п: 'p', р: 'r', с: 's', т: 't', ћ: 'ć', у: 'u', ф: 'f', х: 'h', ц: 'c', ч: 'č',
  џ: 'dž', ш: 'š',
};
const TO_CYRILLIC: Record<string, string> = Object.fromEntries(Object.entries(TO_LATIN).map(([c, l]) => [l, c]));

const CYRILLIC = /[а-шђјљњћџ]/;

export const toLatin = (word: string) => [...word].map((c) => TO_LATIN[c] ?? c).join('');
export const toCyrillic = (word: string) => word.replace(/lj|nj|dž|./g, (l) => TO_CYRILLIC[l] ?? l);

export const isCyrillic = (word: string) => CYRILLIC.test(word);

// Names the rules get wrong. Keep this to exceptions.
const VOCATIVE: Record<string, string> = {
  aleksandar: 'aleksandre',
  dimitar: 'dimitre',
  petar: 'petre',
};

const GENDER: Record<string, Gender | null> = {
  andrija: 'm',
  dolores: 'f',
  ilija: 'm',
  ines: 'f',
  ivica: 'm',
  jovica: 'm',
  karmen: 'f',
  luka: 'm',
  nemanja: 'm',
  nikola: 'm',
  nives: 'f',
  perica: 'm',
  saša: null,
  siniša: 'm',
  toma: 'm',
};

const VELAR: Record<string, string> = { k: 'če', g: 'že', h: 'še' };

function latinGender(name: string): Gender {
  return name.endsWith('a') ? 'f' : 'm';
}

function latinVocative(name: string, gender: Gender): string {
  if (Object.hasOwn(VOCATIVE, name)) return VOCATIVE[name];
  if (name.endsWith('ica')) return `${name.slice(0, -1)}e`;
  if (gender === 'f' || /[aeiou]$/.test(name)) return name;
  const velar = VELAR[name.slice(-1)];
  if (velar) return `${name.slice(0, -1)}${velar}`;
  if (/(?:[čćšžđj]|lj|nj|dž)$/.test(name)) return `${name}u`;
  return `${name}e`;
}

export function ruleGender(name: string): Gender | null {
  const latin = toLatin(name);
  return Object.hasOwn(GENDER, latin) ? GENDER[latin] : latinGender(latin);
}

// Works on a single lowercase word.
export function ruleVocative(name: string, gender: Gender | null): string {
  const latin = toLatin(name);
  const form = latinVocative(latin, gender ?? latinGender(latin));
  return isCyrillic(name) ? toCyrillic(form) : form;
}
