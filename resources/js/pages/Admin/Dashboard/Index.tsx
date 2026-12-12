import { Head, Link } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import usersRoutes from '@/routes/admin/users';
import { formatDateTime } from '@/utils/date';
import { useTranslation } from '@/utils/i18n';

interface Counts {
  users: number;
  quizzes: number;
  takes: number;
  completedTakes: number;
}
interface Props {
  stats: Record<string, number | null>;
  dailyTrend: (Counts & { date: string })[];
  monthlyGrowth: (Counts & { month: string })[];
  recentUsers: {
    id: number;
    user_name: string;
    email: string;
    host: boolean;
    created_at: string | null;
  }[];
  missedQuestions: {
    id: number;
    quiz_id: number;
    content: string;
    quiz_title: string;
    attempts: number;
    misses: number;
    missRate: number;
  }[];
}

export default function Index({
  stats,
  dailyTrend,
  monthlyGrowth,
  recentUsers,
  missedQuestions,
}: Props) {
  const { t, locale } = useTranslation();
  const [period, setPeriod] = useState<'daily' | 'monthly'>('daily');
  const trend =
    period === 'daily'
      ? dailyTrend.map((row) => ({ ...row, period: row.date }))
      : monthlyGrowth.map((row) => ({ ...row, period: row.month }));

  return (
    <div className="space-y-5">
      <Head title={t('dashboard.title')} />
      <h1 className="text-2xl font-bold">{t('dashboard.title')}</h1>
      <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        {Object.entries(stats).map(([key, value]) => (
          <div
            key={key}
            className="rounded-lg border border-zinc-200 bg-white px-4 py-3 dark:border-zinc-800 dark:bg-zinc-900"
          >
            <p className="text-sm text-zinc-500 dark:text-zinc-400">
              {t(`dashboard.${key}`)}
            </p>
            <p className="mt-1 text-2xl font-bold">
              {value?.toLocaleString(locale) ?? '—'}
            </p>
          </div>
        ))}
      </div>
      <section className="space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <h2 className="text-lg font-semibold">{t('dashboard.trend')}</h2>
          <div className="flex gap-2">
            {(['daily', 'monthly'] as const).map((value) => (
              <button
                key={value}
                type="button"
                onClick={() => setPeriod(value)}
                aria-pressed={period === value}
                className={`rounded-md border px-3 py-[9px] sm:py-[7px] text-sm ${period === value ? 'border-brand text-brand' : 'border-zinc-200 dark:border-zinc-800'}`}
              >
                {t(`dashboard.${value}`)}
              </button>
            ))}
          </div>
        </div>
        <div className="overflow-x-auto rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
          <table className="w-full text-left text-sm">
            <thead>
              <tr>
                <th className="px-4 py-2.5">{t('dashboard.period')}</th>
                {['users', 'quizzes', 'takes', 'completedTakes'].map((key) => (
                  <th key={key} className="px-4 py-2.5">
                    {t(`dashboard.${key}`)}
                  </th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
              {trend.map((row) => (
                <tr key={row.period}>
                  <td className="px-4 py-2.5">{row.period}</td>
                  {(
                    ['users', 'quizzes', 'takes', 'completedTakes'] as const
                  ).map((key) => (
                    <td key={key} className="px-4 py-2.5">
                      {row[key]}
                    </td>
                  ))}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
      <section className="space-y-3">
        <h2 className="text-lg font-semibold">
          {t('dashboard.missedQuestions')}
        </h2>
        <p className="text-sm text-zinc-500">{t('dashboard.missedHint')}</p>
        <div className="overflow-x-auto rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
          <table className="w-full text-left text-sm">
            <thead>
              <tr>
                {['question', 'attempts', 'misses', 'missRate'].map((key) => (
                  <th key={key} className="px-4 py-2.5">
                    {t(`dashboard.${key}`)}
                  </th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
              {missedQuestions.length === 0 && (
                <tr>
                  <td colSpan={4} className="p-6 text-center text-zinc-500">
                    {t('common.noData')}
                  </td>
                </tr>
              )}
              {missedQuestions.map((question) => (
                <tr key={question.id}>
                  <td className="max-w-lg px-4 py-2.5">
                    <Link
                      className="text-brand hover:underline"
                      href={quizzesRoutes.show.url(question.quiz_id)}
                    >
                      {question.quiz_title}
                    </Link>
                    <p className="break-words">{question.content}</p>
                  </td>
                  <td className="px-4 py-2.5">{question.attempts}</td>
                  <td className="px-4 py-2.5">{question.misses}</td>
                  <td className="px-4 py-2.5">{question.missRate}%</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
      <section className="space-y-3">
        <h2 className="text-lg font-semibold">{t('dashboard.recentUsers')}</h2>
        <div className="divide-y divide-zinc-100 rounded-lg border border-zinc-200 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
          {recentUsers.length === 0 && (
            <p className="p-4 text-sm text-zinc-500">{t('common.noData')}</p>
          )}
          {recentUsers.map((user) => (
            <div
              key={user.id}
              className="flex flex-wrap items-center justify-between gap-2 p-4 text-sm"
            >
              <Link
                href={usersRoutes.show.url(user.id)}
                className="text-brand hover:underline"
              >
                {user.user_name}
              </Link>
              <span>{user.email}</span>
              <span>{t(user.host ? 'users.quizHost' : 'users.learner')}</span>
              <time>{formatDateTime(user.created_at)}</time>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
