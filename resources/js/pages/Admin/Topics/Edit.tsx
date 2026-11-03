import { Head, useForm } from '@inertiajs/react';
import type { FormEvent, ReactNode } from 'react';
import TopicForm from '@/components/TopicForm';
import AdminLayout from '@/layouts/AdminLayout';
import topicsRoutes from '@/routes/admin/topics';
import type { TopicFormData } from '@/types/topic';
import type { Topic } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

export default function Edit({ topic }: { topic: Topic }) {
  const { t } = useTranslation();
  const { data, setData, put, errors, processing } = useForm<TopicFormData>({
    name: topic.name,
    slug: topic.slug,
    description: topic.description ?? '',
    active: topic.active,
    sort_order: topic.sort_order,
  });
  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    put(topicsRoutes.update.url(topic.id));
  };

  return (
    <div className="space-y-4">
      <Head title={t('topics.editTitle')} />
      <h1 className="text-2xl font-bold">{t('topics.editTitle')}</h1>
      <TopicForm
        data={data}
        setData={setData}
        errors={errors}
        processing={processing}
        onSubmit={handleSubmit}
        cancelUrl={topicsRoutes.show.url(topic.id)}
      />
    </div>
  );
}

Edit.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
