import { Head, useForm } from '@inertiajs/react';
import type { FormEvent, ReactNode } from 'react';
import QuizForm from '@/components/QuizForm';
import AdminLayout from '@/layouts/AdminLayout';
import quizzesRoutes from '@/routes/admin/quizzes';
import type { QuizFormProps, QuizFormData } from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';

export default function Create(props: QuizFormProps) {
  const { t } = useTranslation();
  const { data, setData, post, errors, processing } = useForm<QuizFormData>({
    host_id: '',
    topic_id: '',
    title: '',
    meta_title: '',
    slug: '',
    summary: '',
    type: 1,
    published: false,
    starts_at: '',
    ends_at: '',
    content: '',
    level: '',
    hsk_version: '2.0',
    questions: [],
  });
  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    post(quizzesRoutes.store.url());
  };

  return (
    <div className="space-y-4">
      <Head title={t('quizzes.createTitle')} />
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('quizzes.createTitle')}
      </h1>
      <QuizForm
        {...props}
        data={data}
        setData={setData}
        errors={errors}
        processing={processing}
        onSubmit={handleSubmit}
        cancelUrl={props.indexUrl}
      />
    </div>
  );
}

Create.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
