import { Head, Link, useForm } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import takesRoutes from '@/routes/admin/takes';
import type { Quiz } from '@/types/quiz';
import { formatDateTime } from '@/utils/date';
import { useTranslation } from '@/utils/i18n';

export default function Show({
  quiz,
  indexUrl,
}: {
  quiz: Quiz;
  indexUrl: string;
}) {
  const { t } = useTranslation();
  const [confirmDelete, setConfirmDelete] = useState(false);
  const { delete: destroy, patch, processing } = useForm();

  return (
    <div className="space-y-4">
      <Head title={t('quizzes.detailTitle')} />
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
          {t('quizzes.detailTitle')}
        </h1>
        <div className="flex flex-wrap gap-3">
          <Link
            className="rounded-md border border-brand px-4 py-[9px] sm:py-[7px] text-sm font-semibold text-brand"
            href={takesRoutes.index.url({ query: { quiz_id: quiz.id } })}
          >
            {t('quizzes.takes')}
          </Link>
          <button
            disabled={processing}
            onClick={() =>
              patch(
                quiz.archived_at
                  ? quizzesRoutes.restore.url(quiz.id)
                  : quizzesRoutes.archive.url(quiz.id),
              )
            }
            className="rounded-md border border-brand px-4 py-[9px] sm:py-[7px] text-sm font-semibold text-brand disabled:opacity-40"
          >
            {t(quiz.archived_at ? 'quizzes.restore' : 'quizzes.archive')}
          </button>
          <Link
            href={quizzesRoutes.edit.url(quiz.id)}
            className="rounded-md bg-brand px-4 py-2.5 sm:py-2 text-sm font-semibold text-white hover:bg-brand-hover"
          >
            {t('common.edit')}
          </Link>
          <button
            onClick={() => setConfirmDelete(true)}
            className="cursor-pointer rounded-md bg-red-600 px-4 py-2.5 sm:py-2 text-sm font-semibold text-white hover:bg-red-500"
          >
            {t('common.delete')}
          </button>
        </div>
      </div>
      <Link
        href={indexUrl}
        className="inline-block text-sm text-brand hover:underline"
      >
        {t('quizzes.backToList')}
      </Link>
      <dl className="space-y-4 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
        {[
          [t('quizzes.host'), quiz.host?.user_name ?? t('quizzes.commonQuiz')],
          [t('topics.singular'), quiz.topic?.name ?? t('topics.unassigned')],
          ...(
            [
              'title',
              'meta_title',
              'slug',
              'summary',
              'score',
              'content',
            ] as const
          ).map((field) => [
            t(field === 'title' ? 'quizzes.titleLabel' : `quizzes.${field}`),
            quiz[field],
          ]),
          [
            t('common.status'),
            t(
              quiz.archived_at
                ? 'quizzes.archived'
                : quiz.published
                  ? 'quizzes.published'
                  : 'quizzes.draft',
            ),
          ],
          [t('quizzes.takes'), quiz.takes_count],
          ...(
            ['created_at', 'published_at', 'starts_at', 'ends_at'] as const
          ).map((field) => [
            field === 'created_at'
              ? t('common.createdAt')
              : t(`quizzes.${field}`),
            quiz[field] ? formatDateTime(quiz[field]) : null,
          ]),
          ...(quiz.metas ?? []).map((meta) => [
            ['level', 'hsk_version'].includes(meta.key)
              ? t(`quizzes.${meta.key}`)
              : meta.key,
            meta.content,
          ]),
        ].map(([label, value], index) => (
          <div key={index} className="flex flex-col gap-2 sm:flex-row">
            <dt className="text-sm font-bold text-zinc-500 sm:w-1/4 dark:text-zinc-400">
              {label}
            </dt>
            <dd className="min-w-0 whitespace-pre-wrap break-words text-sm sm:w-3/4">
              {value ?? '—'}
            </dd>
          </div>
        ))}
      </dl>
      <h2 className="text-lg font-semibold">{t('quizzes.questions')}</h2>
      {!quiz.questions?.length && (
        <p className="text-sm text-zinc-500">{t('common.noData')}</p>
      )}
      {quiz.questions?.map((question, index) => (
        <section
          key={question.id}
          className="space-y-3 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900"
        >
          <h3 className="whitespace-pre-wrap break-words font-semibold">
            {index + 1}. {question.content}
          </h3>
          <p className="text-sm text-zinc-500">
            {t('quizzes.score')}: {question.score} ·{' '}
            {t(question.active ? 'common.active' : 'quizzes.inactive')}
          </p>
          <ul className="list-inside list-disc space-y-2 text-sm">
            {question.answers.map((answer) => (
              <li key={answer.id} className="whitespace-pre-wrap break-words">
                {answer.content}{' '}
                {answer.correct && (
                  <strong className="text-emerald-600 dark:text-emerald-400">
                    ({t('quizzes.correct')})
                  </strong>
                )}{' '}
                {!answer.active && <span>({t('quizzes.inactive')})</span>}
              </li>
            ))}
          </ul>
        </section>
      ))}
      <ConfirmModal
        isOpen={confirmDelete}
        onClose={() => setConfirmDelete(false)}
        title={t(quiz.takes_count ? 'quizzes.archive' : 'quizzes.deleteTitle')}
        message={t(
          quiz.takes_count ? 'quizzes.archiveInstead' : 'quizzes.deleteConfirm',
          { title: quiz.title },
        )}
        confirmLabel={t('common.delete')}
        processing={processing}
        onConfirm={(event) => {
          event.preventDefault();
          destroy(quizzesRoutes.destroy.url(quiz.id), {
            onSuccess: () => setConfirmDelete(false),
          });
        }}
      />
    </div>
  );
}

Show.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
