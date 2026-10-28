import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import TopicForm from '@/components/TopicForm';
import AdminLayout from '@/layouts/AdminLayout';
import { useTranslation } from '@/utils/i18n';

export default function Create({ indexUrl }: { indexUrl: string }) {
  const { t } = useTranslation();

  return (
    <div className="space-y-4">
      <Head title={t('topics.createTitle')} />
      <h1 className="text-2xl font-bold">{t('topics.createTitle')}</h1>
      <TopicForm indexUrl={indexUrl} />
    </div>
  );
}

Create.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
