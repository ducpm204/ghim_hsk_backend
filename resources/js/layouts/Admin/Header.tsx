import { Link, router } from '@inertiajs/react';
import React, { useState } from 'react';
import admin from '@/routes/admin';
import { useTranslation } from '@/utils/i18n';

interface Crumb {
  label: string;
  href: string;
}

interface Preset {
  name: string;
  value: string;
}

interface UserInfo {
  name: string;
  email: string;
  avatarUrl: string;
}

interface HeaderProps {
  isSidebarOpen: boolean;
  setIsSidebarOpen: (open: boolean) => void;
  setIsMobileMenuOpen: (open: boolean) => void;
  crumbs: Crumb[];
  theme: 'light' | 'dark';
  toggleTheme: () => void;
  isThemeCustomizerOpen: boolean;
  setIsThemeCustomizerOpen: (open: boolean) => void;
  brandColor: string;
  applyThemeColor: (color: string) => void;
  presets: Preset[];
  isProfileOpen: boolean;
  setIsProfileOpen: (open: boolean) => void;
  user: UserInfo;
}

export default function Header({
  isSidebarOpen,
  setIsSidebarOpen,
  setIsMobileMenuOpen,
  crumbs,
  theme,
  toggleTheme,
  isThemeCustomizerOpen,
  setIsThemeCustomizerOpen,
  brandColor,
  applyThemeColor,
  presets,
  isProfileOpen,
  setIsProfileOpen,
  user,
}: HeaderProps) {
  const { t, locale, setLocale } = useTranslation();
  const [isLangOpen, setIsLangOpen] = useState(false);

  const languages = [
    { code: 'ja', name: '日本語', flag: '🇯🇵' },
    { code: 'en', name: 'English', flag: '🇺🇸' },
    { code: 'vi', name: 'Tiếng Việt', flag: '🇻🇳' },
  ];

  const activeLang = languages.find((l) => l.code === locale) || languages[0];

  return (
    <header className="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-zinc-200/80 bg-white/70 px-4 backdrop-blur-md dark:border-zinc-800/80 dark:bg-zinc-950/70">
      <div className="flex items-center gap-3">
        <button
          onClick={() => setIsMobileMenuOpen(true)}
          className="cursor-pointer rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-100 md:hidden dark:text-zinc-400 dark:hover:bg-zinc-800"
        >
          <svg
            className="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            strokeWidth="2"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              d="M4 6h16M4 12h16M4 18h16"
            />
          </svg>
        </button>
        {!isSidebarOpen && (
          <button
            onClick={() => setIsSidebarOpen(true)}
            className="hidden cursor-pointer rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-100 md:block dark:text-zinc-400 dark:hover:bg-zinc-800"
          >
            <svg
              className="h-5 w-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              strokeWidth="2"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M13 5l7 7-7 7M5 5l7 7-7 7"
              />
            </svg>
          </button>
        )}

        {/* Dynamic Breadcrumbs */}
        <div className="hidden items-center gap-1.5 text-xs font-medium text-zinc-500 sm:flex dark:text-zinc-400">
          {crumbs.map((crumb, idx) => (
            <React.Fragment key={idx}>
              {idx > 0 && (
                <svg
                  className="h-3 w-3 text-zinc-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="2.5"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M9 5l7 7-7 7"
                  />
                </svg>
              )}
              {idx === crumbs.length - 1 ? (
                <span className="text-zinc-850 font-semibold dark:text-zinc-200">
                  {crumb.label}
                </span>
              ) : (
                <Link
                  href={crumb.href}
                  className="cursor-pointer text-brand transition-colors hover:underline"
                >
                  {crumb.label}
                </Link>
              )}
            </React.Fragment>
          ))}
        </div>
      </div>

      <div className="flex items-center gap-4">
        {/* Language switch */}
        <div className="relative">
          <button
            onClick={() => setIsLangOpen(!isLangOpen)}
            className="flex cursor-pointer items-center gap-1.5 rounded-lg p-2 text-sm font-medium text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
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

        {/* Theme switch */}
        <button
          onClick={toggleTheme}
          className="cursor-pointer rounded-lg p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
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
            className="cursor-pointer rounded-lg p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-white"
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
                      className={`h-7 w-7 cursor-pointer rounded-full ring-offset-2 transition-all dark:ring-offset-zinc-900 ${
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

        {/* User Profile dropdown */}
        <div className="relative">
          <button
            onClick={() => setIsProfileOpen(!isProfileOpen)}
            className="flex cursor-pointer items-center gap-2 rounded-full focus:outline-none"
          >
            <img
              className="h-8 w-8 rounded-full object-cover ring-2 ring-brand/10"
              src={user.avatarUrl}
              alt={user.name}
            />
          </button>

          {isProfileOpen && (
            <>
              <div
                onClick={() => setIsProfileOpen(false)}
                className="fixed inset-0 z-40"
              />
              <div className="absolute right-0 z-50 mt-2 w-48 origin-top-right rounded-lg border border-zinc-200 bg-white p-1 shadow-lg ring-1 ring-black/5 dark:border-zinc-800 dark:bg-zinc-900">
                <div className="border-b border-zinc-100 px-3 py-2 dark:border-zinc-800">
                  <p className="text-xs font-semibold text-zinc-900 dark:text-white">
                    {user.name}
                  </p>
                  <p className="truncate text-[10px] text-zinc-500 dark:text-zinc-400">
                    {user.email}
                  </p>
                </div>
                <Link
                  href={admin.profile.edit.url()}
                  onClick={() => setIsProfileOpen(false)}
                  className="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-left text-xs text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800"
                >
                  <svg
                    className="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    strokeWidth="2"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                    />
                  </svg>
                  {t('common.profileSettings')}
                </Link>
                <button
                  onClick={() => router.post(admin.logout.url())}
                  className="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-left text-xs text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                >
                  <svg
                    className="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    strokeWidth="2"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                    />
                  </svg>
                  {t('common.logout')}
                </button>
              </div>
            </>
          )}
        </div>
      </div>
    </header>
  );
}
