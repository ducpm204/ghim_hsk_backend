import { Head, Link, useForm, usePage } from '@inertiajs/react';
import React, { useState } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';

interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'editor' | 'user';
  status: 'active' | 'suspended' | 'pending';
  created_at: string;
  updated_at: string;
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
                {user.name}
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

            {/* Row 3: Role */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('users.roleLabel')}
              </span>
              <span className="w-full text-sm sm:w-2/3">
                <span
                  className={`inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold ${
                    user.role === 'admin'
                      ? 'bg-indigo-500/10 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400'
                      : user.role === 'editor'
                        ? 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                        : 'bg-zinc-500/10 text-zinc-700 dark:bg-zinc-500/10 dark:text-zinc-400'
                  }`}
                >
                  {user.role === 'admin'
                    ? t('users.roleAdminFull')
                    : user.role === 'editor'
                      ? t('users.roleEditorFull')
                      : t('users.roleUserFull')}
                </span>
              </span>
            </div>

            {/* Row 4: Status */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('users.statusLabel')}
              </span>
              <span className="w-full text-sm sm:w-2/3">
                <span
                  className={`inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ${
                    user.status === 'active'
                      ? 'bg-emerald-500/15 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                      : user.status === 'suspended'
                        ? 'bg-red-500/15 text-red-700 dark:bg-red-500/15 dark:text-red-400'
                        : 'bg-amber-500/15 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400'
                  }`}
                >
                  <span
                    className={`mr-1.5 h-1.5 w-1.5 rounded-full ${
                      user.status === 'active'
                        ? 'bg-emerald-500'
                        : user.status === 'suspended'
                          ? 'bg-red-500'
                          : 'bg-amber-500'
                    }`}
                  />
                  {user.status === 'active'
                    ? t('users.statusActiveForm')
                    : user.status === 'suspended'
                      ? t('users.statusSuspendedForm')
                      : t('users.statusPendingForm')}
                </span>
              </span>
            </div>

            {/* Row 5: Registration Date */}
            <div className="flex flex-col border-b border-zinc-100 pb-4 sm:flex-row dark:border-zinc-800">
              <span className="w-full text-sm font-bold text-zinc-500 sm:w-1/3 dark:text-zinc-400">
                {t('common.createdAt')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {new Date(user.created_at).toLocaleString('ja-JP', {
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
                {t('common.updatedAt')}
              </span>
              <span className="w-full text-sm font-semibold text-zinc-900 sm:w-2/3 dark:text-white">
                {new Date(user.updated_at).toLocaleString('ja-JP', {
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
          </div>
        </div>
      </div>

      <ConfirmModal
        isOpen={isDeleteModalOpen}
        onClose={() => setIsDeleteModalOpen(false)}
        onConfirm={handleDeleteSubmit}
        title={t('users.deleteTitle')}
        message={t('users.deleteConfirm', {
          name: user.name,
          email: user.email,
        })}
        processing={processing}
      />
    </>
  );
}

Show.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
