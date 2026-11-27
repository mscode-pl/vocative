import type { Language } from './types.js';

// Structural copies of the Tolgee types, so this entry point needs no Tolgee import.
interface FormatParams {
  translation: string;
  language: string;
  params: Record<string, unknown> | undefined;
}

interface PluginTools {
  addFormatter(formatter: { format(props: FormatParams): string } | undefined): void;
}

export interface VocativePluginOptions {
  languages: Language[];
}

const PLACEHOLDER = /\{\s*([^{},\s]+)\s*,\s*vocative\s*\}/g;

// ICU reads an apostrophe as the start of quoted text and braces as syntax.
const escapeIcu = (text: string) => text.replaceAll("'", "''").replace(/[{}]/g, "'$&'");

export function VocativePlugin(options: VocativePluginOptions) {
  const byCode = new Map(options.languages.map((language) => [language.code.toLowerCase(), language]));

  const format = ({ translation, language, params }: FormatParams): string => {
    if (!translation.includes('vocative')) return translation;
    const rules = byCode.get(language.toLowerCase()) ?? byCode.get(language.toLowerCase().split(/[-_]/)[0]);
    return translation.replace(PLACEHOLDER, (_match, param: string) => {
      const value = params?.[param];
      if (!rules || typeof value !== 'string') return `{${param}}`;
      return escapeIcu(rules.vocative(value));
    });
  };

  return <T>(tolgee: T, tools: PluginTools): T => {
    tools.addFormatter({ format });
    return tolgee;
  };
}
