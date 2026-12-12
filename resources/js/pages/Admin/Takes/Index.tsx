import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import AdminTable from '@/components/Table/AdminTable';
import PerPageSelector from '@/components/Table/PerPageSelector';
import RowActions from '@/components/Table/RowActions';
import SearchInput from '@/components/Table/SearchInput';
import AdminLayout from '@/layouts/AdminLayout';
import takesRoutes from '@/routes/admin/takes';
import type { AdminTake, Paginated } from '@/types/admin';
import { formatDateTime } from '@/utils/date';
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
  const { t } = useTranslation();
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
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('takes.title')}
      </h1>
      <div className="flex flex-wrap items-center justify-between gap-3">
        <PerPageSelector
          value={Number(filters.per_page)}
          onChange={(per_page) => visit({ per_page })}
        />
        <select
          aria-label={t('quizzes.title')}
          value={filters.quiz_id ?? ''}
          onChange={(event) => visit({ quiz_id: event.target.value })}
          className="h-10 sm:h-9 max-w-xs rounded-md border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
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
          className="h-10 sm:h-9 rounded-md border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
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
      <AdminTable page={takes} onPageChange={(page) => visit({ page })}>
        <thead>
          <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-semibold text-zinc-800 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-300">
            {[
              'learner',
              'quiz',
              'status',
              'score',
              'started_at',
              'finished_at',
            ].map((key) => (
              <th key={key} className="px-3 py-2">
                {t(`takes.${key}`)}
              </th>
            ))}
            <th className="px-4 py-4 text-right">
              <span className="sr-only">{t('common.actions')}</span>
            </th>
          </tr>
        </thead>
        <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
          {takes.data.length === 0 && (
            <tr>
              <td colSpan={7} className="px-3 py-12 text-center text-zinc-400">
                {t('common.noData')}
              </td>
            </tr>
          )}
          {takes.data.map((take) => (
            <tr
              key={take.id}
              className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30"
            >
              <td className="px-3 py-2">
                {take.user.user_name}
                <p className="text-xs text-zinc-500">{take.user.email}</p>
              </td>
              <td className="px-3 py-2">
                {take.quiz.title}
                {take.quiz.archived_at && (
                  <p className="text-xs text-zinc-500">
                    {t('quizzes.archived')}
                  </p>
                )}
              </td>
              <td className="px-3 py-2">{t(`takes.${take.status}`)}</td>
              <td className="px-3 py-2">{take.score}</td>
              <td className="whitespace-nowrap px-3 py-2">
                {take.started_at
                  ? formatDateTime(take.started_at)
                  : '—'}
              </td>
              <td className="whitespace-nowrap px-3 py-2">
                {take.finished_at
                  ? formatDateTime(take.finished_at)
                  : '—'}
              </td>
              <td className="px-3 py-1 text-right">
                <RowActions>
                  <Link
                    href={takesRoutes.show.url(take.id)}
                    className="text-brand hover:underline"
                  >
                    {t('common.detail')}
                  </Link>
                </RowActions>
              </td>
            </tr>
          ))}
        </tbody>
      </AdminTable>
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
