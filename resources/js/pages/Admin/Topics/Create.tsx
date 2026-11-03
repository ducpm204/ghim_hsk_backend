import { Head, useForm } from '@inertiajs/react';
import type { FormEvent, ReactNode } from 'react';
import TopicForm from '@/components/TopicForm';
import AdminLayout from '@/layouts/AdminLayout';
import topicsRoutes from '@/routes/admin/topics';
import type { TopicFormData } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

export default function Create({ indexUrl }: { indexUrl: string }) {
  const { t } = useTranslation();
  const { data, setData, post, errors, processing } = useForm<TopicFormData>({
    name: '',
    slug: '',
    description: '',
    active: true,
    sort_order: 0,
  });
  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    post(topicsRoutes.store.url());
  };

  return (
    <div className="space-y-4">
      <Head title={t('topics.createTitle')} />
      <h1 className="text-2xl font-bold">{t('topics.createTitle')}</h1>
      <TopicForm
        data={data}
        setData={setData}
        errors={errors}
        processing={processing}
        onSubmit={handleSubmit}
        cancelUrl={indexUrl}
      />
    </div>
  );
}

Create.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
