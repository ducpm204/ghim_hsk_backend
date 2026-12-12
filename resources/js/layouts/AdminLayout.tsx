import { usePage, router } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import admin from '@/routes/admin';
import activitiesRoutes from '@/routes/admin/activities';
import dialoguesRoutes from '@/routes/admin/dialogues';
import quizzesRoutes from '@/routes/admin/quizzes';
import takesRoutes from '@/routes/admin/takes';
import topicsRoutes from '@/routes/admin/topics';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';
import Header from './Admin/Header';
import MobileMenu from './Admin/MobileMenu';
import Sidebar from './Admin/Sidebar';
import Toast from './Admin/Toast';

interface AdminLayoutProps {
  children: React.ReactNode;
}

export default function AdminLayout({ children }: AdminLayoutProps) {
  const { props } = usePage();
  const { t } = useTranslation();
  const flash = props.flash as { success?: string; error?: string } | undefined;
  const [isSidebarOpen, setIsSidebarOpen] = useState(true);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [theme, setTheme] = useState<'light' | 'dark'>('dark');
  const [isProfileOpen, setIsProfileOpen] = useState(false);
  const [isThemeCustomizerOpen, setIsThemeCustomizerOpen] = useState(false);
  const [brandColor, setBrandColor] = useState('#10b981');
  const [isToastVisible, setIsToastVisible] = useState(false);
  const [isProcessing, setIsProcessing] = useState(false);

  useEffect(() => {
    const startListener = router.on('start', () => setIsProcessing(true));
    const finishListener = router.on('finish', () => setIsProcessing(false));

    return () => {
      startListener();
      finishListener();
    };
  }, []);

  // Dark mode handler
  useEffect(() => {
    const savedTheme = localStorage.getItem('theme') as 'light' | 'dark' | null;
    const systemPrefersDark = window.matchMedia(
      '(prefers-color-scheme: dark)',
    ).matches;
    const initialTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');

    // eslint-disable-next-line react-hooks/set-state-in-effect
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
    // eslint-disable-next-line react-hooks/set-state-in-effect
    applyThemeColor(savedColor);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  useEffect(() => {
    if (flash?.success || flash?.error) {
      // eslint-disable-next-line react-hooks/set-state-in-effect
      setIsToastVisible(true);
      const timer = setTimeout(() => {
        setIsToastVisible(false);
      }, 4000);

      return () => clearTimeout(timer);
    }
  }, [flash]);

  const presets = [
    { name: 'Emerald', value: '#10b981' },
    { name: 'Indigo', value: '#6366f1' },
    { name: 'Violet', value: '#8b5cf6' },
    { name: 'Rose', value: '#f43f5e' },
    { name: 'Amber', value: '#f59e0b' },
  ];

  const crumbs = (
    props.breadcrumbs as Array<{ label: string; url: string }>
  )?.map((b) => ({
    label: b.label,
    href: b.url,
  })) || [{ label: t('common.home'), href: admin.dashboard.index.url() }];

  const navigation = [
    {
      name: t('dialogues.title'),
      href: dialoguesRoutes.index.url(),
      active: props.routeName === 'admin.dialogues.index',
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinejoin="round"
          strokeLinecap="round"
          aria-hidden="true"
        >
          <path d="M5 4h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H9l-6 4V6a2 2 0 0 1 2-2ZM7 9h10M7 13h6" />
        </svg>
      ),
    },
    {
      name: t('topics.title'),
      href: topicsRoutes.index.url(),
      active: props.menuTopicActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          aria-hidden="true"
        >
          <path d="M3 7h7l2 2h9v11H3zM3 7V4h7l2 3" />
        </svg>
      ),
    },
    {
      name: t('quizzes.title'),
      href: quizzesRoutes.index.url(),
      active: props.menuQuizActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          aria-hidden="true"
        >
          <rect x="5" y="3" width="14" height="18" rx="2" />
          <path d="M9 8h6M9 12h6M9 16h4" />
        </svg>
      ),
    },
    {
      name: t('common.home'),
      href: admin.dashboard.index.url(),
      active: props.menuDashboardActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400 group-hover:text-zinc-200'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <rect x="3" y="3" width="7" height="9" rx="1" />
          <rect x="14" y="3" width="7" height="5" rx="1" />
          <rect x="14" y="12" width="7" height="9" rx="1" />
          <rect x="3" y="16" width="7" height="5" rx="1" />
        </svg>
      ),
    },
    {
      name: t('users.title'),
      href: usersRoutes.index.url(),
      active: props.menuUserActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400 group-hover:text-zinc-200'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
          <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
      ),
    },
    {
      name: t('takes.title'),
      href: takesRoutes.index.url(),
      active: props.menuTakeActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          aria-hidden="true"
        >
          <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
        </svg>
      ),
    },
    {
      name: t('activity.title'),
      href: activitiesRoutes.index.url(),
      active: props.menuActivityActive === true,
      icon: (active: boolean) => (
        <svg
          className={`h-5 w-5 ${active ? 'text-brand' : 'text-zinc-400'}`}
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          aria-hidden="true"
        >
          <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
        </svg>
      ),
    },
  ];

  const authUser = (props.auth as any)?.user;
  const user = {
    name: authUser?.name || 'Admin User',
    email: authUser?.email || 'admin@example.com',
    avatarUrl: authUser?.avatar
      ? authUser.avatar.startsWith('http')
        ? authUser.avatar
        : `/storage/${authUser.avatar}`
      : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256',
  };

  return (
    <div className="min-h-screen bg-zinc-50 font-sans text-zinc-900 transition-colors duration-200 dark:bg-zinc-950 dark:text-zinc-50">
      {/* Sidebar Desktop */}
      <Sidebar
        isSidebarOpen={isSidebarOpen}
        setIsSidebarOpen={setIsSidebarOpen}
        navigation={navigation}
        user={user}
      />

      {/* Mobile Drawer Overlay / Sidebar */}
      <MobileMenu
        isMobileMenuOpen={isMobileMenuOpen}
        setIsMobileMenuOpen={setIsMobileMenuOpen}
        navigation={navigation}
      />

      {/* Main Wrapper */}
      <div
        className={`transition-all duration-300 md:pl-20 ${isSidebarOpen ? 'md:pl-64' : 'md:pl-20'}`}
      >
        {/* Header */}
        <Header
          isSidebarOpen={isSidebarOpen}
          setIsSidebarOpen={setIsSidebarOpen}
          setIsMobileMenuOpen={setIsMobileMenuOpen}
          crumbs={crumbs}
          theme={theme}
          toggleTheme={toggleTheme}
          isThemeCustomizerOpen={isThemeCustomizerOpen}
          setIsThemeCustomizerOpen={setIsThemeCustomizerOpen}
          brandColor={brandColor}
          applyThemeColor={applyThemeColor}
          presets={presets}
          isProfileOpen={isProfileOpen}
          setIsProfileOpen={setIsProfileOpen}
          user={user}
        />

        {/* Main Content Area */}
        <main className="p-4 sm:p-5 transition-all duration-500">{children}</main>
      </div>

      {/* Success Toast Notification */}
      <Toast
        message={t(flash?.success || flash?.error || '')}
        visible={!!((flash?.success || flash?.error) && isToastVisible)}
        type={flash?.error ? 'error' : 'success'}
        onClose={() => setIsToastVisible(false)}
      />

      {/* Page Loading Transition Overlay */}
      {isProcessing && (
        <div className="fixed inset-0 z-55 flex items-center justify-center bg-zinc-950/20 backdrop-blur-sm transition-all duration-300">
          <div className="flex flex-col items-center gap-3 rounded-lg bg-white/80 p-6 shadow-xl dark:bg-zinc-900/80">
            <div className="h-10 w-10 animate-spin rounded-full border-4 border-zinc-200 border-t-brand" />
            <span className="text-xs font-semibold text-zinc-600 dark:text-zinc-400">
              {t('common.loading')}
            </span>
          </div>
        </div>
      )}
    </div>
  );
}
