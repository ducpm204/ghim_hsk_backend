import { usePage, router } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import Chatbot from '@/components/Chatbot';
import admin from '@/routes/admin';
import usersRoutes from '@/routes/admin/users/index';
import companiesRoutes from '@/routes/admin/companies/index';
import companyChatbotRoutes from '@/routes/admin/company-chatbot/index';
import { useTranslation } from '@/utils/i18n';
import Header from './Admin/Header';
import MobileMenu from './Admin/MobileMenu';
import Sidebar from './Admin/Sidebar';
import Toast from './Admin/Toast';

interface AdminLayoutProps {
  children: React.ReactNode;
}

export default function AdminLayout({ children }: AdminLayoutProps) {
  const { url, props } = usePage();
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

  const currentPath = url;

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
    if (flash?.success) {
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
      name: t('common.home'),
      href: admin.dashboard.index.url(),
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
      name: t('companies.title'),
      href: companiesRoutes.index.url(),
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
          <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
          <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
        </svg>
      ),
    },
    {
      name: t('companyChatbot.title'),
      href: companyChatbotRoutes.index.url(),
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
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
          <path d="M12 7v6" />
          <path d="M9 10h6" />
        </svg>
      ),
    },
  ];

  const authUser = (props.auth as any)?.user;
  const user = {
    name: authUser?.name || 'Admin User',
    email: authUser?.email || 'admin@example.com',
    avatarUrl: authUser?.avatar
      ? authUser.avatar.startsWith('http') ? authUser.avatar : `/storage/${authUser.avatar}`
      : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256',
  };

  return (
    <div className="min-h-screen bg-zinc-50 font-sans text-zinc-900 transition-colors duration-200 dark:bg-zinc-950 dark:text-zinc-50">
      {/* Sidebar Desktop */}
      <Sidebar
        isSidebarOpen={isSidebarOpen}
        setIsSidebarOpen={setIsSidebarOpen}
        currentPath={currentPath}
        navigation={navigation}
        user={user}
      />

      {/* Mobile Drawer Overlay / Sidebar */}
      <MobileMenu
        isMobileMenuOpen={isMobileMenuOpen}
        setIsMobileMenuOpen={setIsMobileMenuOpen}
        currentPath={currentPath}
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
        <main className="p-6 transition-all duration-500">{children}</main>
      </div>

      {/* Success Toast Notification */}
      <Toast
        message={flash?.success || ''}
        visible={!!(flash?.success && isToastVisible)}
        onClose={() => setIsToastVisible(false)}
      />

      {/* Floating Chatbot Widget */}
      <Chatbot />

      {/* Page Loading Transition Overlay */}
      {isProcessing && (
        <div className="fixed inset-0 z-55 flex items-center justify-center bg-zinc-950/20 backdrop-blur-sm transition-all duration-300">
          <div className="flex flex-col items-center gap-3 rounded-2xl bg-white/80 p-6 shadow-xl dark:bg-zinc-900/80">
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
