import { Head, useForm } from '@inertiajs/react';
import type { FormEvent, ReactNode } from 'react';
import QuizForm from '@/components/QuizForm';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import type {
  QuizFormProps,
  QuizFormData,
  QuizQuestionForm,
  Quiz,
} from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';

export default function Edit(props: QuizFormProps & { quiz: Quiz }) {
  const { t } = useTranslation();
  const { quiz, questionsLocked = false } = props;
  const { data, setData, put, errors, processing } = useForm<QuizFormData>({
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
  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    put(quizzesRoutes.update.url(quiz.id));
  };

  return (
    <div className="space-y-4">
      <Head title={t('quizzes.editTitle')} />
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('quizzes.editTitle')}
      </h1>
      <QuizForm
        {...props}
        data={data}
        setData={setData}
        errors={errors}
        processing={processing}
        onSubmit={handleSubmit}
        cancelUrl={quizzesRoutes.show.url(quiz.id)}
      />
    </div>
  );
}

Edit.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
