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
