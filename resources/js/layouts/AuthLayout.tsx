import { Link, usePage, router } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import { index as loginIndex } from '@/routes/admin/login';
import { useTranslation } from '@/utils/i18n';
import Toast from './Admin/Toast';

interface AuthLayoutProps {
  children: React.ReactNode;
}

export default function AuthLayout({ children }: AuthLayoutProps) {
  const { props } = usePage();
  const { t, locale, setLocale } = useTranslation();
  const [theme, setTheme] = useState<'light' | 'dark'>('dark');
  const [brandColor, setBrandColor] = useState('#10b981');
  const [isThemeCustomizerOpen, setIsThemeCustomizerOpen] = useState(false);
  const [isLangOpen, setIsLangOpen] = useState(false);
  const [isProcessing, setIsProcessing] = useState(false);

  useEffect(() => {
    const startListener = router.on('start', () => setIsProcessing(true));
    const finishListener = router.on('finish', () => setIsProcessing(false));

    return () => {
      startListener();
      finishListener();
    };
  }, []);

  const flash = props.flash as { success?: string; error?: string } | undefined;
  const errors = props.errors as Record<string, string> | undefined;

  const [toastMessage, setToastMessage] = useState('');
  const [toastType, setToastType] = useState<'success' | 'error'>('error');
  const [isToastVisible, setIsToastVisible] = useState(false);

  // Listen to flash messages and validation errors
  useEffect(() => {
    /* eslint-disable react-hooks/set-state-in-effect */
    if (flash?.success) {
      setToastMessage(flash.success);
      setToastType('success');
      setIsToastVisible(true);
      const timer = setTimeout(() => {
        setIsToastVisible(false);
      }, 4000);

      return () => clearTimeout(timer);
    }

    if (flash?.error) {
      setToastMessage(flash.error);
      setToastType('error');
      setIsToastVisible(true);
      const timer = setTimeout(() => {
        setIsToastVisible(false);
      }, 4000);

      return () => clearTimeout(timer);
    }

    if (errors && Object.keys(errors).length > 0) {
      const firstKey = Object.keys(errors)[0];
      const errMsg = errors[firstKey];

      if (errMsg) {
        setToastMessage(errMsg);
        setToastType('error');
        setIsToastVisible(true);
        const timer = setTimeout(() => {
          setIsToastVisible(false);
        }, 4000);

        return () => clearTimeout(timer);
      }
    }
  }, [flash, errors]);

  // Dark mode handler
  useEffect(() => {
    const savedTheme = localStorage.getItem('theme') as 'light' | 'dark' | null;
    const systemPrefersDark = window.matchMedia(
      '(prefers-color-scheme: dark)',
    ).matches;
    const initialTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');

     
    setTheme(initialTheme);

    if (initialTheme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  }, []);

  const toggleTheme = () => {
    const nextTheme = theme === 'light' ? 'dark' : 'light';
    setTheme(nextTheme);
    localStorage.setItem('theme', nextTheme);

    if (nextTheme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  };

  const hexToRgba = (hex: string, alpha: number) => {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);

    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
  };

  const adjustColorBrightness = (hex: string, percent: number) => {
    let R = parseInt(hex.substring(1, 3), 16);
    let G = parseInt(hex.substring(3, 5), 16);
    let B = parseInt(hex.substring(5, 7), 16);

    R = Math.max(0, Math.min(255, R + percent));
    G = Math.max(0, Math.min(255, G + percent));
    B = Math.max(0, Math.min(255, B + percent));

    const rHex = R.toString(16).padStart(2, '0');
    const gHex = G.toString(16).padStart(2, '0');
    const bHex = B.toString(16).padStart(2, '0');

    return `#${rHex}${gHex}${bHex}`;
  };

  const applyThemeColor = (hexColor: string) => {
    const hoverColor = adjustColorBrightness(hexColor, -15);
    const lightColor = hexToRgba(hexColor, 0.1);
    const lightColor15 = hexToRgba(hexColor, 0.15);

    document.documentElement.style.setProperty('--brand-color', hexColor);
    document.documentElement.style.setProperty(
      '--brand-color-hover',
      hoverColor,
    );
    document.documentElement.style.setProperty(
      '--brand-color-light',
      lightColor,
    );
    document.documentElement.style.setProperty(
      '--brand-color-light15',
      lightColor15,
    );

    setBrandColor(hexColor);
    setIsThemeCustomizerOpen(false);
    localStorage.setItem('theme-brand-color', hexColor);
  };

  // Load saved brand color on mount
  useEffect(() => {
    const savedColor = localStorage.getItem('theme-brand-color') || '#10b981';
     
    applyThemeColor(savedColor);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const presets = [
    { name: 'Emerald', value: '#10b981' },
    { name: 'Indigo', value: '#6366f1' },
    { name: 'Violet', value: '#8b5cf6' },
    { name: 'Rose', value: '#f43f5e' },
    { name: 'Amber', value: '#f59e0b' },
  ];

  const languages = [
    { code: 'ja', name: '日本語', flag: '🇯🇵' },
    { code: 'en', name: 'English', flag: '🇺🇸' },
    { code: 'vi', name: 'Tiếng Việt', flag: '🇻🇳' },
  ];

  const activeLang = languages.find((l) => l.code === locale) || languages[0];

  return (
    <div className="min-h-screen flex flex-col bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-50 font-sans transition-colors duration-200 relative overflow-hidden">
      {/* Background Decorative Glowing Blobs */}
      <div className="absolute top-1/4 left-1/4 h-96 w-96 rounded-full bg-brand/10 blur-3xl transition-colors duration-500 pointer-events-none" />
      <div className="absolute bottom-1/4 right-1/4 h-96 w-96 rounded-full bg-brand/10 blur-3xl transition-colors duration-500 pointer-events-none" />

      {/* Header */}
      <header className="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-zinc-200/80 bg-white/70 px-6 backdrop-blur-md dark:border-zinc-800/80 dark:bg-zinc-955/70 select-none">
        <div className="flex items-center gap-2">
          {/* Logo & title */}
          <Link href={loginIndex.url()} className="flex items-center gap-2 group">
            <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-tr from-brand to-amber-500 shadow-md transition-all group-hover:scale-105 duration-300">
              <svg className="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <polyline points="10 17 15 12 10 7" />
                <line x1="15" x2="3" y1="12" y2="12" />
              </svg>
            </div>
            <span className="text-lg font-black tracking-tight bg-gradient-to-r from-brand to-amber-500 bg-clip-text text-transparent group-hover:opacity-85 transition-opacity">
              Admin
            </span>
          </Link>
        </div>

        <div className="flex items-center gap-4">
          {/* Language Switch */}
          <div className="relative">
            <button
              onClick={() => setIsLangOpen(!isLangOpen)}
              className="flex cursor-pointer items-center gap-1.5 rounded-md p-2 text-sm font-medium text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
              title="Language"
            >
              <span className="text-base leading-none">{activeLang.flag}</span>
              <svg
                className="h-3 w-3 text-zinc-400 transition-transform duration-200"
                viewBox="0 0 20 20"
                fill="currentColor"
                style={{ transform: isLangOpen ? 'rotate(180deg)' : 'rotate(0)' }}
              >
                <path
                  fillRule="evenodd"
                  d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                  clipRule="evenodd"
                />
              </svg>
            </button>

            {isLangOpen && (
              <>
                <div
                  onClick={() => setIsLangOpen(false)}
                  className="fixed inset-0 z-45"
                />
                <div className="absolute right-0 z-50 mt-2 w-32 origin-top-right rounded-lg border border-zinc-200 bg-white p-1 shadow-lg ring-1 ring-black/5 dark:border-zinc-800 dark:bg-zinc-900">
                  {languages.map((lang) => (
                    <button
                      key={lang.code}
                      onClick={() => {
                        setLocale(lang.code as any);
                        setIsLangOpen(false);
                        location.reload();
                      }}
                      className={`flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-left text-xs ${
                        locale === lang.code
                          ? 'bg-brand/10 font-bold text-brand'
                          : 'text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800'
                      }`}
                    >
                      <span className="text-base leading-none">{lang.flag}</span>
                      <span className="font-semibold">{lang.name}</span>
                    </button>
                  ))}
                </div>
              </>
            )}
          </div>

          {/* Theme Switch */}
          <button
            onClick={toggleTheme}
            className="cursor-pointer rounded-md p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
          >
            {theme === 'dark' ? (
              <svg
                className="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
              >
                <circle cx="12" cy="12" r="5" />
                <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
              </svg>
            ) : (
              <svg
                className="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
              >
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
              </svg>
            )}
          </button>

          {/* Theme Color Settings Selector */}
          <div className="relative">
            <button
              onClick={() => setIsThemeCustomizerOpen(!isThemeCustomizerOpen)}
              className="cursor-pointer rounded-md p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
              title={t('common.themeSettings')}
            >
              <svg
                className="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C4.85857 19 6.5 17.5 7.5 17.5C8.5 17.5 9 18.5 9 19.5C9 20.5 8 22 8 22H12Z" />
                <circle cx="7.5" cy="10.5" r="1.5" fill="currentColor" />
                <circle cx="11.5" cy="7.5" r="1.5" fill="currentColor" />
                <circle cx="16.5" cy="9.5" r="1.5" fill="currentColor" />
                <circle cx="15.5" cy="14.5" r="1.5" fill="currentColor" />
              </svg>
            </button>

            {isThemeCustomizerOpen && (
              <>
                <div
                  onClick={() => setIsThemeCustomizerOpen(false)}
                  className="fixed inset-0 z-45"
                />
                <div className="absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-lg border border-zinc-200 bg-white p-4 shadow-lg ring-1 ring-black/5 dark:border-zinc-800 dark:bg-zinc-900">
                  <h4 className="mb-3 text-xs font-bold text-zinc-800 dark:text-zinc-200">
                    {t('common.themeSettings')}
                  </h4>
                  <div className="mb-4 grid grid-cols-5 gap-2">
                    {presets.map((preset) => (
                      <button
                        key={preset.name}
                        onClick={() => applyThemeColor(preset.value)}
                        style={{
                          backgroundColor: preset.value,
                        }}
                        className={`h-7 w-7 cursor-pointer rounded-md ring-offset-2 transition-all dark:ring-offset-zinc-900 ${
                          brandColor === preset.value
                            ? 'scale-110 ring-2 ring-zinc-800 dark:ring-zinc-200'
                            : 'hover:scale-105'
                        }`}
                        title={preset.name}
                      />
                    ))}
                  </div>
                  <div className="border-t border-zinc-100 pt-3 dark:border-zinc-800">
                    <label className="mb-1.5 block text-[10px] font-semibold text-zinc-500 dark:text-zinc-400">
                      {t('common.customColor')}
                    </label>
                    <div className="flex items-center gap-2">
                      <input
                        type="color"
                        value={brandColor}
                        onChange={(e) => applyThemeColor(e.target.value)}
                        className="h-8 w-8 cursor-pointer rounded border border-zinc-200 bg-transparent p-0 dark:border-zinc-800"
                      />
                      <input
                        type="text"
                        value={brandColor.toUpperCase()}
                        onChange={(e) => {
                          const val = e.target.value;

                          if (val.length === 7 && val.startsWith('#')) {
                            applyThemeColor(val);
                          }
                        }}
                        className="h-8 w-full rounded border border-zinc-200 bg-transparent px-2 text-xs text-zinc-800 dark:border-zinc-800 dark:text-zinc-200"
                      />
                    </div>
                  </div>
                </div>
              </>
            )}
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="flex-1 flex items-center justify-center p-4 sm:p-5 relative z-10">
        {children}
      </main>

      {/* Toast Notification */}
      <Toast
        message={toastMessage}
        visible={isToastVisible}
        type={toastType}
        onClose={() => setIsToastVisible(false)}
      />

      {/* Page Loading Transition Overlay */}
      {isProcessing && (
        <div className="fixed inset-0 z-55 flex items-center justify-center bg-zinc-950/20 backdrop-blur-sm transition-all duration-300">
          <div className="flex flex-col items-center gap-3 rounded-lg bg-white/80 p-6 shadow-xl dark:bg-zinc-900/80">
            <div className="h-10 w-10 animate-spin rounded-full border-4 border-zinc-200/85 border-t-brand" />
            <span className="text-xs font-semibold text-zinc-650 dark:text-zinc-400">
              {t('common.loading')}
            </span>
          </div>
        </div>
      )}
    </div>
  );
}
