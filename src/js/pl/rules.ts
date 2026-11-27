// Kept free of runtime imports so scripts/pl/build-data.mjs can load this file directly with Node.
import type { Gender } from '../types.js';

export function ruleGender(name: string): Gender {
  return name.endsWith('a') ? 'f' : 'm';
}

const SOFTEN: Record<string, string> = { si: 'ś', zi: 'ź', ci: 'ć', ni: 'ń', dzi: 'dź' };
const SOFT_FINAL: Record<string, string> = { ś: 'siu', ź: 'ziu', ć: 'ciu', ń: 'niu' };

function feminine(name: string): string {
  if (!name.endsWith('a')) return name;
  // Diminutives whose -i- only softens the consonant (Kasia, Ania, Jadzia) take -u, not -o.
  if (/(?:dz|[szc])ia$/.test(name) || (/nia$/.test(name) && name.length <= 6)) return `${name.slice(0, -1)}u`;
  if (/^[^aeiouy]?[aeiouy]la$/.test(name)) return `${name.slice(0, -1)}u`;
  return `${name.slice(0, -1)}o`;
}

function masculine(name: string): string {
  if (name.endsWith('a')) return `${name.slice(0, -1)}o`;
  if (/[eioóuyąę]$/.test(name)) return name;

  const fleetingEk = name.match(/^(.*[^aeiouy]i?)ek$/);
  if (fleetingEk) {
    const stem = fleetingEk[1].replace(/(dzi|si|zi|ci|ni)$/, (soft) => SOFTEN[soft]);
    return `${stem}ku`;
  }
  if (/weł$/.test(name)) return `${name.slice(0, -2)}le`;
  if (/[^aeiouy][dpt]er$/.test(name)) return `${name.slice(0, -2)}rze`;

  const soft = SOFT_FINAL[name.slice(-1)];
  if (soft) return `${name.slice(0, -1)}${soft}`;
  if (/(?:sz|cz|rz|ż|dż|dz|ch|[jlckgh])$/.test(name)) return `${name}u`;
  if (name.endsWith('st')) return `${name.slice(0, -2)}ście`;
  if (name.endsWith('sł')) return `${name.slice(0, -2)}śle`;
  if (name.endsWith('t')) return `${name.slice(0, -1)}cie`;
  if (name.endsWith('d')) return `${name.slice(0, -1)}dzie`;
  if (name.endsWith('r')) return `${name}ze`;
  if (name.endsWith('ł')) return `${name.slice(0, -1)}le`;
  if (name.endsWith('x')) return `${name.slice(0, -1)}ksie`;
  return `${name}ie`;
}

// Works on a single lowercase word.
export function ruleVocative(name: string, gender: Gender): string {
  return gender === 'f' ? feminine(name) : masculine(name);
}
