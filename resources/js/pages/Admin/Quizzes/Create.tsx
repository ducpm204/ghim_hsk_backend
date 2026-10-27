import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import QuizForm from '@/components/QuizForm';
import AdminLayout from '@/layouts/AdminLayout';
import type { QuizFormProps } from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';

export default function Create(props: QuizFormProps) {
  const { t } = useTranslation();

  return (
    <div className="space-y-4">
      <Head title={t('quizzes.createTitle')} />
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('quizzes.createTitle')}
      </h1>
      <QuizForm {...props} />
    </div>
  );
}

Create.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
