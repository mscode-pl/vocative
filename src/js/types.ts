export type Gender = 'm' | 'f';

export interface SalutationOptions {
  formal?: boolean;
}

export interface Language {
  readonly code: string;
  vocative(name: string): string;
  gender(name: string): Gender | null;
  salutation(name: string, options?: SalutationOptions): string;
}
