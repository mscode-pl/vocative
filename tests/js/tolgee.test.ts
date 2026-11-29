import { FormatIcu } from '@tolgee/format-icu';
import { TolgeeCore } from '@tolgee/core';
import { describe, expect, it } from 'vitest';
import { gender, polish } from '../../src/js/pl/index.js';
import { VocativePlugin } from '../../src/js/tolgee.js';
import { ukrainian } from '../../src/js/uk/index.js';

async function setup(language: string) {
  const tolgee = TolgeeCore()
    .use(FormatIcu())
    .use(VocativePlugin({ languages: [polish, ukrainian] }))
    .init({
      language,
      staticData: {
        pl: {
          hello: 'Cześć {name, vocative}!',
          dear: '{gender, select, f {Droga} m {Drogi} other {Witaj}} {name, vocative}, masz {count, plural, one {# wiadomość} few {# wiadomości} other {# wiadomości}}.',
          plain: 'Konto: {name}',
        },
        'pl-PL': { hello: 'Dzień dobry, {name, vocative}' },
        en: { hello: 'Hi {name, vocative}!' },
        uk: { hello: 'Привіт, {name, vocative}!' },
      },
    });
  await tolgee.run();
  return tolgee;
}

describe('Tolgee plugin', () => {
  it('puts the name in the vocative for the current language', async () => {
    const tolgee = await setup('pl');
    expect(tolgee.t('hello', { name: 'Mateusz' })).toBe('Cześć Mateuszu!');
    expect(tolgee.t('plain', { name: 'Anna' })).toBe('Konto: Anna');
  });

  it('works next to select and plural', async () => {
    const tolgee = await setup('pl');
    const name = 'Anna';
    expect(tolgee.t('dear', { name, gender: gender(name) ?? 'other', count: 3 })).toBe('Droga Anno, masz 3 wiadomości.');
  });

  it('falls back to the base language of a regional code', async () => {
    const tolgee = await setup('pl-PL');
    expect(tolgee.t('hello', { name: 'Paweł' })).toBe('Dzień dobry, Pawle');
  });

  it('picks the rules of the language being shown', async () => {
    const tolgee = await setup('uk');
    expect(tolgee.t('hello', { name: 'Олександр' })).toBe('Привіт, Олександре!');
  });

  it('leaves the name as it is in a language without rules', async () => {
    const tolgee = await setup('en');
    expect(tolgee.t('hello', { name: 'Anna' })).toBe('Hi Anna!');
  });

  it('keeps apostrophes literal and drops braces without breaking ICU', async () => {
    const tolgee = await setup('pl');
    expect(tolgee.t('hello', { name: "O'Brian" })).toBe("Cześć O'Brianie!");
    expect(tolgee.t('hello', { name: 'Jan {1}' })).toBe('Cześć Janie!');
  });
});
