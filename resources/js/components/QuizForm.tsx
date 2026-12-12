import type { InertiaFormProps } from '@inertiajs/react';
import { useEffect, useRef } from 'react';
import type { FormEvent } from 'react';
import FormActions from '@/components/Form/FormActions';
import FormRow from '@/components/Form/FormRow';
import InputField from '@/components/Form/InputField';
import SelectField from '@/components/Form/SelectField';
import QuizQuestionsEditor from '@/components/QuizQuestionsEditor';
import type { QuizFormProps, QuizFormData } from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';
import { focusAndScrollToFirstError } from '@/utils/validation';

export default function QuizForm({
  quiz,
  hosts,
  topics,
  timezone,
  data,
  setData,
  errors,
  processing,
  onSubmit,
  cancelUrl,
  questionsLocked = false,
}: QuizFormProps &
  Pick<
    InertiaFormProps<QuizFormData>,
    'data' | 'setData' | 'errors' | 'processing'
  > & {
    onSubmit: (event: FormEvent<HTMLFormElement>) => void;
    cancelUrl: string;
  }) {
  const { t } = useTranslation();
  const formRef = useRef<HTMLFormElement>(null);
  const prevProcessing = useRef(processing);
  useEffect(() => {
    if (prevProcessing.current && !processing && formRef.current) {
      focusAndScrollToFirstError(formRef.current, errors);
    }

    prevProcessing.current = processing;
  }, [processing, errors]);

  return (
    <form
      ref={formRef}
      onSubmit={onSubmit}
      className="space-y-5 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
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
        name="host_id"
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
          name={field}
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
        name="topic_id"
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
        name="level"
        label={t('quizzes.level')}
        aria-label={t('quizzes.level')}
        value={data.level}
        onChange={(event) => setData('level', event.target.value)}
        error={errors.level}
        options={[
          { value: '', label: t('quizzes.noLevel') },
          ...['HSK0', 'HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'].map(
            (level) => ({ value: level, label: level }),
          ),
        ]}
      />
      <SelectField
        name="hsk_version"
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
        name="published"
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
          name={field}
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
            name={field}
            aria-label={t(`quizzes.${field}`)}
            value={data[field]}
            maxLength={field === 'summary' ? 255 : 16000}
            rows={field === 'summary' ? 3 : 6}
            onChange={(event) => setData(field, event.target.value)}
            className="w-full rounded-md border border-zinc-200 bg-white p-3 text-sm outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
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
      <FormActions cancelUrl={cancelUrl} processing={processing} />
    </form>
  );
}
