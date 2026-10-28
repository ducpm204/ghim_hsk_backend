import { useForm } from '@inertiajs/react';
import FormActions from '@/components/Form/FormActions';
import FormRow from '@/components/Form/FormRow';
import InputField from '@/components/Form/InputField';
import SelectField from '@/components/Form/SelectField';
import topicsRoutes from '@/routes/admin/topics';
import type { Topic } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

export default function TopicForm({
  topic,
  indexUrl,
}: {
  topic?: Topic;
  indexUrl?: string;
}) {
  const { t } = useTranslation();
  const { data, setData, post, put, errors, processing } = useForm({
    name: topic?.name ?? '',
    slug: topic?.slug ?? '',
    description: topic?.description ?? '',
    active: topic?.active ?? true,
    sort_order: topic?.sort_order ?? 0,
  });

  return (
    <form
      className="space-y-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
      onSubmit={(event) => {
        event.preventDefault();

        if (topic) {
          put(topicsRoutes.update.url(topic.id));
        } else {
          post(topicsRoutes.store.url());
        }
      }}
    >
      {(['name', 'slug'] as const).map((field) => (
        <InputField
          key={field}
          label={t(`topics.${field}`)}
          aria-label={t(`topics.${field}`)}
          required
          maxLength={100}
          value={data[field]}
          error={errors[field]}
          onChange={(event) => setData(field, event.target.value)}
        />
      ))}
      <FormRow label={t('topics.description')} error={errors.description}>
        <textarea
          aria-label={t('topics.description')}
          rows={4}
          maxLength={4000}
          value={data.description}
          onChange={(event) => setData('description', event.target.value)}
          className="w-full rounded-lg border border-zinc-200 bg-white p-3 text-sm outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
        />
      </FormRow>
      <SelectField
        label={t('common.status')}
        aria-label={t('common.status')}
        value={data.active ? '1' : '0'}
        error={errors.active}
        onChange={(event) => setData('active', event.target.value === '1')}
        options={[
          { value: '1', label: t('topics.active') },
          { value: '0', label: t('topics.inactive') },
        ]}
      />
      <InputField
        label={t('topics.sortOrder')}
        aria-label={t('topics.sortOrder')}
        type="number"
        min={0}
        max={65535}
        required
        value={data.sort_order}
        error={errors.sort_order}
        onChange={(event) => setData('sort_order', Number(event.target.value))}
      />
      <p className="text-sm text-zinc-500 dark:text-zinc-400">
        {t('topics.inactiveHint')}
      </p>
      <FormActions
        cancelUrl={
          topic
            ? topicsRoutes.show.url(topic.id)
            : (indexUrl ?? topicsRoutes.index.url())
        }
        processing={processing}
      />
    </form>
  );
}
