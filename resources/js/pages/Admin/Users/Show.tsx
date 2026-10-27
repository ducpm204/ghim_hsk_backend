import { Head, Link, useForm, usePage } from '@inertiajs/react';
import React, { useState } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';

interface User {
  id: number;
  user_name: string;
  host: boolean;
  first_name: string | null;
  middle_name: string | null;
  last_name: string | null;
  mobile: string | null;
  intro: string | null;
  profile: string | null;

  email: string;
  registered_at: string;
  last_login: string | null;
}

interface ShowProps {
  user: User;
}

export default function Show({ user }: ShowProps) {
  const { t } = useTranslation();
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const { delete: destroy, processing } = useForm();
  const { props } = usePage();
  const usersIndexUrl =
    (props.users_index_url as string) || usersRoutes.index.url();

  const handleDeleteSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    destroy(usersRoutes.destroy.url(user.id), {
      onSuccess: () => {
        setIsDeleteModalOpen(false);
      },
    });
  };

  return (
    <>
      <Head title={t('users.detailTitle')} />

      <div className="w-full space-y-4">
        {/* Header */}
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
              {t('users.detailTitle')}
            </h1>
          </div>

          <div className="flex gap-2">
            {/* Edit Button */}
            <Link
              href={usersRoutes.edit.url(user.id)}
              className="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-lg bg-brand px-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none"
            >
              <svg
                className="h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth="2.5"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                />
              </svg>
              {t('common.edit')}
            </Link>

            {/* Delete Button */}
            <button
              onClick={() => setIsDeleteModalOpen(true)}
              className="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-lg bg-red-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus:outline-none"
            >
              <svg
                className="h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth="2.5"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
              {t('common.delete')}
            </button>
          </div>
        </div>
        {/* Back button */}
        <div>
          <Link
            href={usersIndexUrl}
            className="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200"
          >
            <svg
              className="h-3.5 w-3.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              strokeWidth="2.5"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              />
            </svg>
            {t('common.backToList')}
          </Link>
        </div>

        {/* Detail Card */}
        <div className="rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <div className="space-y-6">
            {/* Row 1: Username */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('users.username')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {user.user_name}
              </span>
            </div>

            {/* Row 2: Email */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('users.email')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {user.email}
              </span>
            </div>

            <div className="flex flex-col gap-2 sm:flex-row">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3">{t('users.host')}</span>
              <span>{user.host ? t('users.quizHost') : t('users.learner')}</span>
            </div>
            {(['first_name', 'middle_name', 'last_name', 'mobile', 'intro', 'profile'] as const).map((field) => (
              <div key={field} className="flex flex-col gap-2 sm:flex-row">
                <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3">{t(`users.${field}`)}</span>
                <span className="whitespace-pre-wrap break-words sm:w-2/3">{user[field] || '—'}</span>
              </div>
            ))}

            {/* Row 5: Registration Date */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('common.createdAt')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {new Date(user.registered_at).toLocaleString('ja-JP', {
                  year: 'numeric',
                  month: '2-digit',
                  day: '2-digit',
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit',
                  hour12: false,
                })}
              </span>
            </div>

            {/* Row 6: Update Date */}
            <div className="flex flex-col sm:flex-row">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('users.last_login')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {user.last_login ? new Date(user.last_login).toLocaleString('ja-JP', {
                  year: 'numeric',
                  month: '2-digit',
                  day: '2-digit',
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit',
                  hour12: false,
                }) : '—'}
              </span>
            </div>
          </div>
        </div>
      </div>

      <ConfirmModal
        isOpen={isDeleteModalOpen}
        onClose={() => setIsDeleteModalOpen(false)}
        onConfirm={handleDeleteSubmit}
        title={t('users.deleteTitle')}
        message={t('users.deleteConfirm', {
          name: user.user_name,
          email: user.email,
        })}
        processing={processing}
      />
    </>
  );
}

Show.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
