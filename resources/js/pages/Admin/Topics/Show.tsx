import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import Pagination from '@/components/Table/Pagination';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import topicsRoutes from '@/routes/admin/topics';
import type { Paginated } from '@/types/admin';
import type { Quiz } from '@/types/quiz';
import type { Topic } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

interface Props {
  topic: Topic;
  quizzes: Paginated<Pick<Quiz, 'id' | 'title' | 'published' | 'archived_at'>>;
  indexUrl: string;
}

export default function Show({ topic, quizzes, indexUrl }: Props) {
  const { t } = useTranslation();
  const [confirmDelete, setConfirmDelete] = useState(false);
  const { delete: destroy, processing } = useForm();

  return (
    <div className="space-y-4">
      <Head title={topic.name} />
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h1 className="break-words text-2xl font-bold">{topic.name}</h1>
        <div className="flex gap-3">
          <Link
            href={topicsRoutes.edit.url(topic.id)}
            className="rounded-md bg-brand px-4 py-2.5 sm:py-2 text-sm font-semibold text-white hover:bg-brand-hover"
          >
            {t('common.edit')}
          </Link>
          <button
            onClick={() => setConfirmDelete(true)}
            className="rounded-md bg-red-600 px-4 py-2.5 sm:py-2 text-sm font-semibold text-white hover:bg-red-500"
          >
            {t('common.delete')}
          </button>
        </div>
      </div>
      <Link
        href={indexUrl}
        className="inline-block text-sm text-brand hover:underline"
      >
        {t('topics.backToList')}
      </Link>
      <dl className="space-y-4 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
        {[
          [t('topics.slug'), topic.slug],
          [t('topics.description'), topic.description ?? '—'],
          [
            t('common.status'),
            t(topic.active ? 'topics.active' : 'topics.inactive'),
          ],
          [t('topics.sortOrder'), topic.sort_order],
          [t('topics.quizCount'), topic.quizzes_count],
        ].map(([label, value], index) => (
          <div key={index} className="flex flex-col gap-2 sm:flex-row">
            <dt className="text-sm font-bold text-zinc-500 sm:w-1/4 dark:text-zinc-400">
              {label}
            </dt>
            <dd className="min-w-0 whitespace-pre-wrap break-words text-sm sm:w-3/4">
              {value}
            </dd>
          </div>
        ))}
      </dl>
      <h2 className="text-lg font-semibold">{t('topics.quizCount')}</h2>
      <div className="divide-y divide-zinc-100 rounded-lg border border-zinc-200 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
        {quizzes.data.length === 0 && (
          <p className="p-6 text-center text-sm text-zinc-500">
            {t('common.noData')}
          </p>
        )}
        {quizzes.data.map((quiz) => (
          <div
            key={quiz.id}
            className="flex flex-wrap items-center justify-between gap-3 p-4 text-sm"
          >
            <Link
              href={quizzesRoutes.show.url(quiz.id)}
              className="text-brand hover:underline"
            >
              {quiz.title}
            </Link>
            <span>
              {t(
                quiz.archived_at
                  ? 'quizzes.archived'
                  : quiz.published
                    ? 'quizzes.published'
                    : 'quizzes.draft',
              )}
            </span>
          </div>
        ))}
      </div>
      <Pagination
        currentPage={quizzes.current_page}
        lastPage={quizzes.last_page}
        onPageChange={(page) =>
          router.get(
            topicsRoutes.show.url(topic.id),
            { page },
            { preserveState: true, preserveScroll: true },
          )
        }
      />
      <ConfirmModal
        isOpen={confirmDelete}
        onClose={() => setConfirmDelete(false)}
        title={t('topics.deleteTitle')}
        message={t('topics.deleteConfirm', { name: topic.name })}
        confirmLabel={t('common.delete')}
        processing={processing}
        onConfirm={(event) => {
          event.preventDefault();
          destroy(topicsRoutes.destroy.url(topic.id));
        }}
      />
    </div>
  );
}

Show.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
