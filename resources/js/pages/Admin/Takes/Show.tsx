import { Head, Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import type { AdminTake } from '@/types/admin';
import { formatDateTime } from '@/utils/date';
import { useTranslation } from '@/utils/i18n';

export default function Show({
  take,
  indexUrl,
}: {
  take: AdminTake;
  indexUrl: string;
}) {
  const { t } = useTranslation();
  const questions = (take.quiz.questions ?? []).filter(
    (question) => question.active,
  );
  const selected = new Map(
    (take.answers ?? [])
      .filter((answer) => answer.active)
      .map((answer) => [answer.question_id, answer.answer_id]),
  );

  return (
    <div className="space-y-4">
      <Head title={t('takes.detailTitle')} />
      <h1 className="text-2xl font-bold">
        {t('takes.detailTitle')} #{take.id}
      </h1>
      <Link
        href={indexUrl}
        className="inline-block text-sm text-brand hover:underline"
      >
        {t('takes.backToList')}
      </Link>
      <dl className="grid gap-4 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 sm:grid-cols-2 dark:border-zinc-800 dark:bg-zinc-900">
        {[
          [t('takes.learner'), `${take.user.user_name} (${take.user.email})`],
          [
            t('takes.quiz'),
            <Link
              key="quiz"
              className="text-brand hover:underline"
              href={quizzesRoutes.show.url(take.quiz_id)}
            >
              {take.quiz.title}
            </Link>,
          ],
          [t('common.status'), t(`takes.${take.status}`)],
          [
            t('takes.score'),
            `${take.score} / ${questions.reduce((total, question) => total + question.score, 0)}`,
          ],
          ...(['started_at', 'finished_at'] as const).map((field) => [
            t(`takes.${field}`),
            take[field] ? formatDateTime(take[field]) : '—',
          ]),
        ].map(([label, value], index) => (
          <div key={index}>
            <dt className="text-sm text-zinc-500">{label}</dt>
            <dd className="mt-1 break-words font-semibold">{value}</dd>
          </div>
        ))}
      </dl>
      {questions.map((question, index) => (
        <section
          key={question.id}
          className="space-y-3 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900"
        >
          <h2 className="whitespace-pre-wrap break-words font-semibold">
            {index + 1}. {question.content}
          </h2>
          {!selected.has(question.id) && (
            <p className="text-sm text-zinc-500">{t('takes.unanswered')}</p>
          )}
          <ul className="space-y-2 text-sm">
            {question.answers
              .filter((answer) => answer.active)
              .map((answer) => (
                <li key={answer.id} className="whitespace-pre-wrap break-words">
                  {answer.content}{' '}
                  {selected.get(question.id) === answer.id && (
                    <strong className="text-brand">
                      ({t('takes.selected')})
                    </strong>
                  )}{' '}
                  {answer.correct && (
                    <strong className="text-emerald-600 dark:text-emerald-400">
                      ({t('quizzes.correct')})
                    </strong>
                  )}
                </li>
              ))}
          </ul>
        </section>
      ))}
    </div>
  );
}

Show.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
