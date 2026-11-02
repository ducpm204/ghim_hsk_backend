import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import SortableHeaders from '@/components/Table/SortableHeaders';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import type { Quiz } from '@/types/quiz';
import type { TopicOption } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

interface Filters {
  search: string | null;
  published: string | null;
  per_page: number;
  sort: string;
  direction: string;
  archived: string;
  level?: string;
  hsk_version?: string;
  topic_id?: number | null;
}

interface Props {
  quizzes: {
    data: Quiz[];
    current_page: number;
    last_page: number;
    total: number;
    from: number | null;
    to: number | null;
  };
  filters: Filters;
  topics: TopicOption[];
}

export default function Index({ quizzes, filters, topics }: Props) {
  const { t, locale } = useTranslation();
  const [search, setSearch] = useState(filters.search ?? '');
  const [selectedQuiz, setSelectedQuiz] = useState<Quiz | null>(null);
  const { delete: destroy, patch, processing } = useForm();
  const visit = (changes: Record<string, string | number | null>) =>
    router.get(
      quizzesRoutes.index.url(),
      { ...filters, search, page: 1, ...changes },
      { preserveState: true, preserveScroll: true },
    );

  return (
    <div className="space-y-4">
      <Head title={t('quizzes.title')} />
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('quizzes.title')}
      </h1>
      <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div className="flex flex-wrap items-center gap-3">
          <PerPageSelector
            value={Number(filters.per_page)}
            onChange={(per_page) => visit({ per_page })}
          />
          <select
            aria-label={t('topics.singular')}
            value={filters.topic_id ?? ''}
            onChange={(event) => visit({ topic_id: event.target.value })}
            className="h-10 max-w-xs rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
          >
            <option value="">{t('topics.allTopics')}</option>
            {topics.map((topic) => (
              <option key={topic.id} value={topic.id}>
                {topic.name}
                {topic.active ? '' : ` (${t('topics.inactive')})`}
              </option>
            ))}
          </select>
          <select
            aria-label={t('common.status')}
            value={filters.published ?? ''}
            onChange={(event) => visit({ published: event.target.value })}
            className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
          >
            <option value="">{t('quizzes.allStatuses')}</option>
            <option value="0">{t('quizzes.draft')}</option>
            <option value="1">{t('quizzes.published')}</option>
          </select>
          <select
            aria-label={t('quizzes.archiveFilter')}
            value={filters.archived}
            onChange={(event) => visit({ archived: event.target.value })}
            className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
          >
            <option value="0">{t('quizzes.current')}</option>
            <option value="1">{t('quizzes.archived')}</option>
          </select>
          <select
            aria-label={t('quizzes.level')}
            value={filters.level ?? ''}
            onChange={(event) => visit({ level: event.target.value })}
            className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
          >
            <option value="">{t('quizzes.allLevels')}</option>
            {['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6', 'HSK7-9'].map(
              (level) => (
                <option key={level} value={level}>
                  {level}
                </option>
              ),
            )}
          </select>
          <select
            aria-label={t('quizzes.hsk_version')}
            value={filters.hsk_version ?? ''}
            onChange={(event) => visit({ hsk_version: event.target.value })}
            className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
          >
            <option value="">{t('quizzes.allVersions')}</option>
            {['2.0', '2026'].map((version) => (
              <option key={version} value={version}>
                {version}
              </option>
            ))}
          </select>
        </div>
        <SearchInput
          value={search}
          onChange={setSearch}
          placeholder={t('quizzes.searchPlaceholder')}
          onSubmit={(event) => {
            event.preventDefault();
            visit({});
          }}
        >
          <Link
            href={quizzesRoutes.create.url()}
            className="inline-flex h-10 items-center rounded-lg bg-brand px-4 text-sm font-semibold text-white hover:bg-brand-hover"
          >
            {t('quizzes.createTitle')}
          </Link>
        </SearchInput>
      </div>
      <div className="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900">
              <tr>
                <SortableHeaders
                  columns={[
                    {
                      field: 'title',
                      label: t('quizzes.titleLabel'),
                    },
                    {
                      field: 'score',
                      label: t('quizzes.score'),
                    },
                    {
                      field: 'published',
                      label: t('common.status'),
                    },
                    {
                      field: 'created_at',
                      label: t('common.createdAt'),
                    },
                  ]}
                  currentSort={filters.sort}
                  currentDirection={filters.direction}
                  onSort={(sort) =>
                    visit({
                      sort,
                      direction:
                        filters.sort === sort && filters.direction === 'asc'
                          ? 'desc'
                          : 'asc',
                    })
                  }
                />
                {['host', 'topic', 'questions', 'takes'].map((field) => (
                  <th key={field} className="px-6 py-4">
                    {t(
                      field === 'topic'
                        ? 'topics.singular'
                        : `quizzes.${field}`,
                    )}
                  </th>
                ))}
                <th className="px-6 py-4">{t('common.actions')}</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
              {quizzes.data.length === 0 && (
                <tr>
                  <td
                    colSpan={9}
                    className="px-6 py-10 text-center text-zinc-500"
                  >
                    {t('common.noData')}
                  </td>
                </tr>
              )}
              {quizzes.data.map((quiz) => (
                <tr
                  key={quiz.id}
                  className="hover:bg-zinc-50 dark:hover:bg-zinc-800/50"
                >
                  <td className="max-w-xs px-6 py-4">
                    <Link
                      className="break-words font-semibold text-brand hover:underline"
                      href={quizzesRoutes.show.url(quiz.id)}
                    >
                      {quiz.title}
                    </Link>
                    <p className="break-all text-xs text-zinc-500">
                      {quiz.slug}
                    </p>
                  </td>
                  <td className="px-6 py-4">{quiz.score}</td>
                  <td className="px-6 py-4">
                    <span
                      className={
                        quiz.published
                          ? 'text-emerald-600 dark:text-emerald-400'
                          : 'text-zinc-500'
                      }
                    >
                      {t(
                        quiz.published ? 'quizzes.published' : 'quizzes.draft',
                      )}
                    </span>
                  </td>
                  <td className="whitespace-nowrap px-6 py-4">
                    {new Date(quiz.created_at).toLocaleString(locale)}
                  </td>
                  <td className="px-6 py-4">
                    {quiz.host?.user_name ?? t('quizzes.commonQuiz')}
                  </td>
                  <td className="px-6 py-4">
                    {quiz.topic?.name ?? t('topics.unassigned')}
                  </td>
                  <td className="px-6 py-4">{quiz.questions_count}</td>
                  <td className="px-6 py-4">{quiz.takes_count}</td>
                  <td className="px-6 py-4">
                    <div className="flex gap-3 whitespace-nowrap">
                      <Link
                        className="text-brand hover:underline"
                        href={quizzesRoutes.show.url(quiz.id)}
                      >
                        {t('common.detail')}
                      </Link>
                      <Link
                        className="text-brand hover:underline"
                        href={quizzesRoutes.edit.url(quiz.id)}
                      >
                        {t('common.edit')}
                      </Link>
                      <button
                        disabled={processing}
                        className="text-brand disabled:opacity-40"
                        onClick={() =>
                          patch(
                            quiz.archived_at
                              ? quizzesRoutes.restore.url(quiz.id)
                              : quizzesRoutes.archive.url(quiz.id),
                          )
                        }
                      >
                        {t(
                          quiz.archived_at
                            ? 'quizzes.restore'
                            : 'quizzes.archive',
                        )}
                      </button>
                      <button
                        className="cursor-pointer text-red-600 hover:underline dark:text-red-400"
                        onClick={() => setSelectedQuiz(quiz)}
                      >
                        {t('common.delete')}
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <div className="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-200 px-6 py-4 dark:border-zinc-800">
          <span className="text-sm text-zinc-500">
            {quizzes.from ?? 0} - {quizzes.to ?? 0} /{' '}
            {t('quizzes.totalCount', { total: quizzes.total })}
          </span>
          <Pagination
            currentPage={quizzes.current_page}
            lastPage={quizzes.last_page}
            onPageChange={(page) => visit({ page })}
          />
        </div>
      </div>
      <ConfirmModal
        isOpen={!!selectedQuiz}
        onClose={() => setSelectedQuiz(null)}
        title={t(
          selectedQuiz?.takes_count ? 'quizzes.archive' : 'quizzes.deleteTitle',
        )}
        message={t(
          selectedQuiz?.takes_count
            ? 'quizzes.archiveInstead'
            : 'quizzes.deleteConfirm',
          {
            title: selectedQuiz?.title ?? '',
          },
        )}
        confirmLabel={t('common.delete')}
        processing={processing}
        onConfirm={(event) => {
          event.preventDefault();

          if (selectedQuiz) {
            destroy(quizzesRoutes.destroy.url(selectedQuiz.id), {
              onSuccess: () => setSelectedQuiz(null),
            });
          }
        }}
      />
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
