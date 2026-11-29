const LETTERS = /^[\p{L}\p{M}'’-]+/u;
const PUNCTUATION_TAIL = /^[.,!?;:)]+$/;
const CAMEL_BREAK = /\p{Ll}(?=\p{Lu})/u;

// Account names such as "Kasia9632", "KasiaDy12653" or "ania.k" keep only the leading name.
function cleanWord(token: string): string {
  const word = token.replace(/^[^\p{L}]+/u, '');
  const head = word.match(LETTERS)?.[0] ?? '';
  const rest = word.slice(head.length);
  const camel = head.match(CAMEL_BREAK);
  if (camel?.index === undefined && (rest === '' || PUNCTUATION_TAIL.test(rest))) return word;
  const kept = camel?.index === undefined ? head.replace(/-+$/, '') : head.slice(0, camel.index + 1);
  // A single letter left over from "xX_123" is not a name.
  return [...kept].length < 2 ? '' : kept;
}

export function clean(name: string): string {
  let dropped = false;
  const out = name.replace(/(\s*)(\S+)/gu, (_, space: string, token: string) => {
    const word = cleanWord(token);
    if (word === '') dropped = true;
    return word === '' ? '' : space + word;
  });
  return dropped ? out.trim() : out;
}

// Splits "Anna Maria" or "Jan-Paweł" into words, keeping the separators in place.
export function mapWords(name: string, fn: (word: string, index: number) => string): string {
  let index = 0;
  return name.replace(/[\p{L}\p{M}'’]+/gu, (word) => fn(word, index++));
}

export function firstWord(name: string): string | undefined {
  return name.match(/[\p{L}\p{M}'’]+/u)?.[0];
}

// Keeps the caller's casing for the part of the word that did not change.
export function restoreCase(source: string, lower: string): string {
  const upper = source === source.toUpperCase() && source !== source.toLowerCase();
  let out = '';
  for (let i = 0; i < lower.length; i++) {
    const original = source[i];
    if (original !== undefined && original.toLowerCase() === lower[i]) out += original;
    else out += upper ? lower[i].toUpperCase() : lower[i];
  }
  return out;
}
