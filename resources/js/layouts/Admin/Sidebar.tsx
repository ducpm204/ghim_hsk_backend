import { Link } from '@inertiajs/react';
import React from 'react';
import admin from '@/routes/admin';

interface NavigationItem {
  name: string;
  href: string;
  icon: (active: boolean) => React.ReactNode;
}

interface UserInfo {
  name: string;
  email: string;
  avatarUrl: string;
}

interface SidebarProps {
  isSidebarOpen: boolean;
  setIsSidebarOpen: (open: boolean) => void;
  currentPath: string;
  navigation: NavigationItem[];
  user: UserInfo;
}

export default function Sidebar({
  isSidebarOpen,
  setIsSidebarOpen,
  currentPath,
  navigation,
  user,
}: SidebarProps) {
  return (
    <aside
      className={`fixed top-0 bottom-0 left-0 z-40 hidden border-r border-zinc-200/80 bg-white/70 backdrop-blur-md transition-all duration-300 md:block dark:border-zinc-800/80 dark:bg-zinc-900/70 ${isSidebarOpen ? 'w-64' : 'w-20'}`}
    >
      <div className="flex h-16 items-center justify-between border-b border-zinc-200/80 px-4 dark:border-zinc-800/80">
        <Link
          href={admin.dashboard.index.url()}
          className="flex cursor-pointer items-center gap-3 overflow-hidden"
        >
          <div className="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl shadow-lg shadow-brand/10">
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
          </div>
          {isSidebarOpen && (
            <span className="bg-gradient-to-r from-rose-500 via-orange-500 to-amber-500 bg-clip-text text-lg font-black tracking-wide text-transparent drop-shadow-[0_2px_8px_rgba(249,115,22,0.35)] dark:drop-shadow-[0_2px_12px_rgba(249,115,22,0.5)]">
              Laravel 13
            </span>
          )}
        </Link>
        {isSidebarOpen && (
          <button
            onClick={() => setIsSidebarOpen(false)}
            className="cursor-pointer rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white"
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
                d="M11 19l-7-7 7-7m8 14l-7-7 7-7"
              />
            </svg>
          </button>
        )}
      </div>

      <div className="flex h-[calc(100vh-4rem)] flex-col justify-between p-4">
        <nav className="space-y-1">
          {navigation.map((item) => {
            const active =
              currentPath === item.href ||
              (item.href !== admin.dashboard.index.url() &&
                currentPath.startsWith(item.href));

            return (
              <Link
                key={item.name}
                href={item.href}
                className={`group flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all ${
                  active
                    ? 'bg-brand-light font-semibold text-brand shadow-[inset_3px_0_0_0_var(--brand-color)] dark:bg-brand-light dark:text-brand'
                    : 'text-zinc-600 hover:bg-zinc-100/50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800/40 dark:hover:text-white'
                }`}
              >
                {item.icon(active)}
                {isSidebarOpen && <span>{item.name}</span>}
              </Link>
            );
          })}
        </nav>

        <div className="border-t border-zinc-200/80 pt-4 dark:border-zinc-800/80">
          <div className="flex items-center gap-3">
            <img
              className="h-9 w-9 rounded-full object-cover ring-2 ring-brand/20"
              src={user.avatarUrl}
              alt={user.name}
            />
            {isSidebarOpen && (
              <div className="min-w-0 flex-1">
                <p className="truncate text-xs font-semibold dark:text-white">
                  {user.name}
                </p>
                <p className="truncate text-[10px] text-zinc-500 dark:text-zinc-400">
                  {user.email}
                </p>
              </div>
            )}
          </div>
        </div>
      </div>
    </aside>
  );
}
