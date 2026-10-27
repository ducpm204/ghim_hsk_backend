import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import AdminLayout from '@/layouts/AdminLayout';
import takesRoutes from '@/routes/admin/takes';
import type { AdminTake, Paginated } from '@/types/admin';
import { useTranslation } from '@/utils/i18n';

interface Props {
  takes: Paginated<AdminTake>;
  filters: {
    search: string;
    quiz_id: number | null;
    status: string;
    per_page: number;
  };
  quizzes: { id: number; title: string }[];
  statuses: string[];
}

export default function Index({ takes, filters, quizzes, statuses }: Props) {
  const { t, locale } = useTranslation();
  const [search, setSearch] = useState(filters.search);
  const visit = (changes: Record<string, string | number | null>) =>
    router.get(
      takesRoutes.index.url(),
      { ...filters, search, page: 1, ...changes },
      { preserveState: true, preserveScroll: true },
    );

  return (
    <div className="space-y-4">
      <Head title={t('takes.title')} />
      <h1 className="text-2xl font-bold">{t('takes.title')}</h1>
      <div className="flex flex-wrap items-center justify-between gap-3">
        <PerPageSelector
          value={Number(filters.per_page)}
          onChange={(per_page) => visit({ per_page })}
        />
        <select
          aria-label={t('quizzes.title')}
          value={filters.quiz_id ?? ''}
          onChange={(event) => visit({ quiz_id: event.target.value })}
          className="h-10 max-w-xs rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
        >
          <option value="">{t('takes.allQuizzes')}</option>
          {quizzes.map((quiz) => (
            <option key={quiz.id} value={quiz.id}>
              {quiz.title}
            </option>
          ))}
        </select>
        <select
          aria-label={t('common.status')}
          value={filters.status}
          onChange={(event) => visit({ status: event.target.value })}
          className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
        >
          <option value="">{t('quizzes.allStatuses')}</option>
          {statuses.map((status) => (
            <option key={status} value={status}>
              {t(`takes.${status}`)}
            </option>
          ))}
        </select>
        <SearchInput
          value={search}
          onChange={setSearch}
          onSubmit={(event) => {
            event.preventDefault();
            visit({});
          }}
        />
      </div>
      <div className="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table className="w-full text-left text-sm">
          <thead>
            <tr>
              {[
                'learner',
                'quiz',
                'status',
                'score',
                'started_at',
                'finished_at',
              ].map((key) => (
                <th key={key} className="px-4 py-3">
                  {t(`takes.${key}`)}
                </th>
              ))}
              <th className="px-4 py-3">{t('common.actions')}</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
            {takes.data.length === 0 && (
              <tr>
                <td colSpan={7} className="p-6 text-center text-zinc-500">
                  {t('common.noData')}
                </td>
              </tr>
            )}
            {takes.data.map((take) => (
              <tr key={take.id}>
                <td className="px-4 py-3">
                  {take.user.user_name}
                  <p className="text-xs text-zinc-500">{take.user.email}</p>
                </td>
                <td className="px-4 py-3">
                  {take.quiz.title}
                  {take.quiz.archived_at && (
                    <p className="text-xs text-zinc-500">
                      {t('quizzes.archived')}
                    </p>
                  )}
                </td>
                <td className="px-4 py-3">{t(`takes.${take.status}`)}</td>
                <td className="px-4 py-3">{take.score}</td>
                <td className="whitespace-nowrap px-4 py-3">
                  {take.started_at
                    ? new Date(take.started_at).toLocaleString(locale)
                    : '—'}
                </td>
                <td className="whitespace-nowrap px-4 py-3">
                  {take.finished_at
                    ? new Date(take.finished_at).toLocaleString(locale)
                    : '—'}
                </td>
                <td className="px-4 py-3">
                  <Link
                    href={takesRoutes.show.url(take.id)}
                    className="text-brand hover:underline"
                  >
                    {t('common.detail')}
                  </Link>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="flex flex-wrap items-center justify-between gap-3 text-sm">
        <span>
          {takes.from ?? 0} – {takes.to ?? 0} / {takes.total}
        </span>
        <Pagination
          currentPage={takes.current_page}
          lastPage={takes.last_page}
          onPageChange={(page) => visit({ page })}
        />
      </div>
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
