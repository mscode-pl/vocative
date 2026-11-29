import type { Gender } from '../types.js';

export function ruleGender(name: string): Gender {
  return /(?:a|e|ie)$/.test(name) ? 'f' : 'm';
}

const SOFT_E: Record<string, string> = { ně: 'ň', dě: 'ď', tě: 'ť' };

function masculine(name: string): string {
  if (name.endsWith('a')) return `${name.slice(0, -1)}o`;
  if (/[eéiíoóuůúyý]$/.test(name)) return name;
  // A fleeting -e- drops before -ku: Marek, Marku; Zdeněk, Zdeňku.
  const fleeting = name.match(/^(.*[^aeiouyáéíóúůý])(ě|e)k$/);
  if (fleeting) {
    const stem = fleeting[2] === 'ě' ? fleeting[1].replace(/[ndt]$/, (c) => SOFT_E[`${c}ě`]) : fleeting[1];
    return `${stem}ku`;
  }
  if (/(?:ch|[kgh])$/.test(name)) return `${name}u`;
  if (/[^aeiouyáéíóúůý]r$/.test(name)) return `${name.slice(0, -1)}ře`;
  if (/[šžčřcjďťňsxz]$/.test(name)) return `${name}i`;
  return `${name}e`;
}

// Works on a single lowercase word.
export function ruleVocative(name: string, gender: Gender | null): string {
  if ((gender ?? ruleGender(name)) === 'f') return name.endsWith('a') ? `${name.slice(0, -1)}o` : name;
  return masculine(name);
}
