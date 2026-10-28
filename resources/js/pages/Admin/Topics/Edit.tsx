import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import TopicForm from '@/components/TopicForm';
import AdminLayout from '@/layouts/AdminLayout';
import type { Topic } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

export default function Edit({ topic }: { topic: Topic }) {
  const { t } = useTranslation();

  return (
    <div className="space-y-4">
      <Head title={t('topics.editTitle')} />
      <h1 className="text-2xl font-bold">{t('topics.editTitle')}</h1>
      <TopicForm topic={topic} />
    </div>
  );
}

Edit.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
