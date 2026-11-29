# Contributing

Bug reports with a name that comes out wrong are the most useful thing you can send. Include the name, what you got and what a native speaker would say.

## Adding a language

Every language implements the same four things in both JavaScript and PHP: `code`, `vocative(name)`, `gender(name)` and `salutation(name, formal)`. A language without a vocative case can still be added for `gender` and `salutation`; its `vocative` returns the name unchanged.

Using Czech (`cs`) as the example:

1. **Rules in TypeScript**: `src/js/cs/rules.ts` with `ruleVocative(name, gender)` and `ruleGender(name)` working on one lowercase word, and `src/js/cs/index.ts` passing them to `createLanguage()` from `src/js/core.ts` with the exceptions and the formal titles. The core handles cleaning account names, splitting words, initials, casing and exception lookup, so the rules never see them. Export `vocative`, `gender`, `salutation` and a `czech: Language` object, and add it to `src/js/index.ts`.
2. **Rules in PHP**: `src/php/Languages/Czech.php` extending `MSCode\Vocative\BaseLanguage`, and a `cs` entry in `Vocative::LANGUAGES` plus a `Vocative::cs()` shortcut.
3. **Exceptions**: names the rules get wrong go into generated data files, `src/js/cs/data.ts` and `src/php/Languages/CzechData.php`. If they come from a dataset, add a `scripts/cs/build-data.mjs` like the Polish one. Keep the lists to exceptions; the rules should carry most names.
4. **Fixtures**: `tests/fixtures/cs.json` with real names and their expected forms, and `tests/fixtures/cs-cases.json` for edge cases (casing, compound names, initials, an empty string). Add the code to the lists in `tests/js/languages.test.ts` and `tests/php/LanguagesTest.php`, so both ports are checked against the same expectations.
5. **Entry point**: `"./cs"` in the `exports` of `package.json`.
6. **README**: a row in the languages table.

### Data sources

Only use data you may redistribute under MIT-compatible terms: public domain, CC0, CC BY, BSD or MIT. Record the source and its license in `data/<code>/NOTICE.md`. Do not copy forms out of another vocative library unless its license allows it and you credit it there.

### Quality bar

- Measure the rules against a reference (a dictionary or a list checked by a native speaker) and put the hit rate in the pull request.
- Never throw on unknown input. Return the best guess, or the name unchanged.
- Gender returns `null` when a name is common for both sexes.

## Development

```bash
pnpm install && composer install
pnpm typecheck && pnpm test
vendor/bin/pest
```

Both test suites must pass. The JavaScript and PHP results have to match exactly.

## Releasing

1. Bump `version` in `package.json` and commit it as `🔖 chore(release): x.y.z`.
2. Push a signed tag: `git tag -s vx.y.z -m vx.y.z && git push origin master vx.y.z`.

The tag starts `.github/workflows/release.yml`, which checks the tag against `package.json`, runs the tests, publishes to npm with provenance and creates the GitHub release. Packagist picks up the tag by itself. To publish a tag that already exists, run the workflow by hand with that tag.
