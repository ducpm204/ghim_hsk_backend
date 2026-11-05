import { usePage } from '@inertiajs/react';
import { useSyncExternalStore } from 'react';
import en from '../locales/en';
import ja from '../locales/ja';
import vi from '../locales/vi';

type LocaleType = 'ja' | 'en' | 'vi';

let currentLocale: LocaleType = 'ja';

function getCookie(name: string): string | null {
  if (typeof document === 'undefined') {
    return null;
  }

  const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));

  return match ? decodeURIComponent(match[2]) : null;
}

if (typeof window !== 'undefined') {
  const cookieLocale = getCookie('locale') as LocaleType | null;
  const savedLocale = localStorage.getItem('locale') as LocaleType | null;
  const htmlLang = document.documentElement.lang as LocaleType | null;
  const initialLocale = cookieLocale || savedLocale || htmlLang || 'ja';

  currentLocale = ['en', 'ja', 'vi'].includes(initialLocale) ? initialLocale : 'ja';

  // Sync cookie if not set or out of sync
  if (!cookieLocale || cookieLocale !== initialLocale) {
    document.cookie = `locale=${initialLocale}; path=/; max-age=31536000; SameSite=Lax`;
  }

  if (!savedLocale || savedLocale !== initialLocale) {
    localStorage.setItem('locale', initialLocale);
  }
}

const locales: Record<LocaleType, any> = { ja, en, vi };

export function getLocale(): LocaleType {
  return currentLocale;
}

export function setLocale(locale: LocaleType) {
  currentLocale = locale;

  if (typeof window !== 'undefined') {
    localStorage.setItem('locale', locale);
    document.cookie = `locale=${locale}; path=/; max-age=31536000; SameSite=Lax`;
    document.documentElement.lang = locale;
    window.dispatchEvent(new Event('localeChange'));
  }
}

export function t(
  key: string,
  params?: Record<string, string | number>,
): string {
  return translate(currentLocale, key, params);
}

function translate(locale: LocaleType, key: string, params?: Record<string, string | number>): string {
  const dictionary = locales[locale] || locales['ja'];
  const parts = key.split('.');
  let result = dictionary;

  for (const part of parts) {
    if (result && typeof result === 'object' && part in result) {
      result = result[part];
    } else {
      return key;
    }
  }

  if (typeof result !== 'string') {
    return key;
  }

  if (params) {
    let text = result;

    for (const [k, v] of Object.entries(params)) {
      text = text.replace(new RegExp(`{${k}}`, 'g'), String(v));
    }

    return text;
  }

  return result;
}

function subscribeLocale(onChange: () => void) {
  window.addEventListener('localeChange', onChange);

  return () => window.removeEventListener('localeChange', onChange);
}

export function useTranslation() {
  const { locale } = usePage().props;
  const serverLocale = typeof locale === 'string' && locale in locales ? locale as LocaleType : 'ja';
  const localeState = useSyncExternalStore(subscribeLocale, getLocale, () => serverLocale);

  return {
    t: (key: string, params?: Record<string, string | number>) => translate(localeState, key, params),
    locale: localeState,
    setLocale,
  };
}
