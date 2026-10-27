import { Link } from '@inertiajs/react';
import React from 'react';
import admin from '@/routes/admin';

interface NavigationItem {
  name: string;
  href: string;
  icon: (active: boolean) => React.ReactNode;
}

interface MobileMenuProps {
  isMobileMenuOpen: boolean;
  setIsMobileMenuOpen: (open: boolean) => void;
  currentPath: string;
  navigation: NavigationItem[];
}

export default function MobileMenu({
  isMobileMenuOpen,
  setIsMobileMenuOpen,
  currentPath,
  navigation,
}: MobileMenuProps) {
  if (!isMobileMenuOpen) {
    return null;
  }

  return (
    <div className="fixed inset-0 z-50 flex md:hidden">
      <div
        onClick={() => setIsMobileMenuOpen(false)}
        className="fixed inset-0 bg-zinc-900/60 backdrop-blur-sm"
      />
      <aside className="relative flex w-64 flex-col border-r border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
        <div className="flex h-12 items-center justify-between border-b border-zinc-200 pb-2 dark:border-zinc-800">
          <Link
            href={admin.dashboard.index.url()}
            onClick={() => setIsMobileMenuOpen(false)}
            className="flex items-center gap-2"
          >
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              aria-label="Admin"
              role="img"
              className="h-7 w-7 text-brand"
            >
              <rect x="5" y="3" width="14" height="18" rx="2" />
              <path d="M9 8h6M9 12h6M9 16h4" />
            </svg>
            <span className="bg-gradient-to-r from-rose-500 via-orange-500 to-amber-500 bg-clip-text text-lg font-black tracking-wide text-transparent drop-shadow-[0_2px_8px_rgba(249,115,22,0.35)] dark:drop-shadow-[0_2px_12px_rgba(249,115,22,0.5)]">
              Laravel 13
            </span>
          </Link>
          <button
            onClick={() => setIsMobileMenuOpen(false)}
            className="cursor-pointer rounded-lg p-1 text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800"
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
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
        <nav className="mt-4 space-y-1">
          {navigation.map((item) => {
            const active =
              currentPath === item.href ||
              (item.href !== admin.dashboard.index.url() &&
                currentPath.startsWith(item.href));

            return (
              <Link
                key={item.name}
                href={item.href}
                onClick={() => setIsMobileMenuOpen(false)}
                className={`flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors ${
                  active
                    ? 'bg-brand-light text-brand dark:bg-brand-light dark:text-brand'
                    : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800'
                }`}
              >
                {item.icon(active)}
                <span>{item.name}</span>
              </Link>
            );
          })}
        </nav>
      </aside>
    </div>
  );
}
