import { useForm } from '@inertiajs/react';
import FormActions from '@/components/Form/FormActions';
import FormRow from '@/components/Form/FormRow';
import InputField from '@/components/Form/InputField';
import SelectField from '@/components/Form/SelectField';
import QuizQuestionsEditor from '@/components/QuizQuestionsEditor';
import quizzesRoutes from '@/routes/admin/quizzes';
import type { QuizFormProps, QuizQuestionForm } from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';

export default function QuizForm({
  quiz,
  hosts,
  topics,
  timezone,
  indexUrl,
  questionsLocked = false,
}: QuizFormProps) {
  const { t } = useTranslation();
  const { data, setData, post, put, errors, processing } = useForm({
    host_id: quiz?.host_id != null ? String(quiz.host_id) : '',
    topic_id: quiz?.topic_id ? String(quiz.topic_id) : '',
    title: quiz?.title ?? '',
    meta_title: quiz?.meta_title ?? '',
    slug: quiz?.slug ?? '',
    summary: quiz?.summary ?? '',
    type: quiz?.type ?? 1,
    published: quiz?.published ?? false,
    starts_at: quiz?.starts_at ?? '',
    ends_at: quiz?.ends_at ?? '',
    content: quiz?.content ?? '',
    level: quiz?.metas?.find((meta) => meta.key === 'level')?.content ?? '',
    hsk_version:
      quiz?.metas?.find((meta) => meta.key === 'hsk_version')?.content ?? '2.0',
    questions: questionsLocked
      ? undefined
      : (quiz?.questions ?? []).map((question): QuizQuestionForm => ({
          id: question.id,
          content: question.content ?? '',
          active: question.active,
          score: question.score,
          answers: question.answers
            .filter((answer) => answer.active)
            .map((answer) => ({
              id: answer.id,
              content: answer.content ?? '',
              correct: answer.correct,
            })),
        })),
  });

  return (
    <form
      onSubmit={(event) => {
        event.preventDefault();

        if (quiz) {
          put(quizzesRoutes.update.url(quiz.id));
        } else {
          post(quizzesRoutes.store.url());
        }
      }}
      className="space-y-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
    >
      {Object.keys(errors).length > 0 && (
        <ul
          role="alert"
          className="list-inside list-disc rounded-lg bg-red-50 p-4 text-sm text-red-700 dark:bg-red-950/30 dark:text-red-300"
        >
          {[...new Set(Object.values(errors))].map((error) => (
            <li key={error}>{error}</li>
          ))}
        </ul>
      )}
      <SelectField
        label={t('quizzes.host')}
        aria-label={t('quizzes.host')}
        value={data.host_id}
        onChange={(event) => setData('host_id', event.target.value)}
        error={errors.host_id}
        options={[
          { value: '', label: t('quizzes.commonQuiz') },
          ...hosts.map((host) => ({
            value: String(host.id),
            label: host.user_name,
          })),
        ]}
      />
      {(['title', 'meta_title', 'slug'] as const).map((field) => (
        <InputField
          key={field}
          label={t(
            field === 'title' ? 'quizzes.titleLabel' : `quizzes.${field}`,
          )}
          aria-label={t(
            field === 'title' ? 'quizzes.titleLabel' : `quizzes.${field}`,
          )}
          required={field !== 'meta_title'}
          maxLength={field === 'title' ? 75 : 100}
          value={data[field]}
          onChange={(event) => setData(field, event.target.value)}
          error={errors[field]}
        />
      ))}
      <SelectField
        label={t('topics.singular')}
        aria-label={t('topics.singular')}
        value={data.topic_id}
        onChange={(event) => setData('topic_id', event.target.value)}
        error={errors.topic_id}
        options={[
          { value: '', label: t('topics.unassigned') },
          ...topics.map((topic) => ({
            value: String(topic.id),
            label: topic.active
              ? topic.name
              : `${topic.name} (${t('topics.inactive')})`,
          })),
        ]}
      />
      <SelectField
        label={t('quizzes.level')}
        aria-label={t('quizzes.level')}
        value={data.level}
        onChange={(event) => setData('level', event.target.value)}
        error={errors.level}
        options={[
          { value: '', label: t('quizzes.noLevel') },
          ...['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6', 'HSK7-9'].map(
            (level) => ({ value: level, label: level }),
          ),
        ]}
      />
      <SelectField
        label={t('quizzes.hsk_version')}
        aria-label={t('quizzes.hsk_version')}
        value={data.hsk_version}
        onChange={(event) => setData('hsk_version', event.target.value)}
        error={errors.hsk_version}
        options={['2.0', '2026'].map((version) => ({
          value: version,
          label: version,
        }))}
      />
      <SelectField
        label={t('common.status')}
        aria-label={t('common.status')}
        value={data.published ? '1' : '0'}
        onChange={(event) => setData('published', event.target.value === '1')}
        error={errors.published}
        options={[
          { value: '0', label: t('quizzes.draft') },
          { value: '1', label: t('quizzes.published') },
        ]}
      />
      <p className="text-sm text-zinc-500 dark:text-zinc-400">
        {t('quizzes.scheduleTimezone', { timezone })}
      </p>
      {(['starts_at', 'ends_at'] as const).map((field) => (
        <InputField
          key={field}
          type="datetime-local"
          step={1}
          label={t(`quizzes.${field}`)}
          aria-label={t(`quizzes.${field}`)}
          value={data[field]}
          onChange={(event) => setData(field, event.target.value)}
          error={errors[field]}
        />
      ))}
      {(['summary', 'content'] as const).map((field) => (
        <FormRow
          key={field}
          label={t(`quizzes.${field}`)}
          error={errors[field]}
        >
          <textarea
            aria-label={t(`quizzes.${field}`)}
            value={data[field]}
            maxLength={field === 'summary' ? 255 : 16000}
            rows={field === 'summary' ? 3 : 6}
            onChange={(event) => setData(field, event.target.value)}
            className="w-full rounded-lg border border-zinc-200 bg-white p-3 text-sm outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
          />
        </FormRow>
      ))}
      {questionsLocked ? (
        <p className="rounded-lg bg-amber-50 p-4 text-sm text-amber-900 dark:bg-amber-950/30 dark:text-amber-200">
          {t('quizzes.questionsLocked')}
        </p>
      ) : (
        <QuizQuestionsEditor
          questions={data.questions ?? []}
          onChange={(questions) => setData('questions', questions)}
          errors={errors}
        />
      )}
      <p className="text-sm font-semibold">
        {t('quizzes.score')}:{' '}
        {questionsLocked
          ? quiz?.score
          : (data.questions ?? [])
              .filter((question) => question.active)
              .reduce((total, question) => total + question.score, 0)}
      </p>
      <FormActions
        cancelUrl={quiz ? quizzesRoutes.show.url(quiz.id) : indexUrl}
        processing={processing}
      />
    </form>
  );
}
