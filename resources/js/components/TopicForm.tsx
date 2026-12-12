import type { InertiaFormProps } from '@inertiajs/react';
import { useEffect, useRef } from 'react';
import type { FormEvent } from 'react';
import FormActions from '@/components/Form/FormActions';
import FormRow from '@/components/Form/FormRow';
import InputField from '@/components/Form/InputField';
import SelectField from '@/components/Form/SelectField';
import type { TopicFormData } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';
import { focusAndScrollToFirstError } from '@/utils/validation';

export default function TopicForm({
  data,
  setData,
  errors,
  processing,
  onSubmit,
  cancelUrl,
}: Pick<
  InertiaFormProps<TopicFormData>,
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
      className="space-y-5 rounded-lg border border-zinc-200 bg-white p-4 sm:p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
      ref={formRef}
      onSubmit={onSubmit}
    >
      {(['name', 'slug'] as const).map((field) => (
        <InputField
          key={field}
          name={field}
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
          name="description"
          aria-label={t('topics.description')}
          rows={4}
          maxLength={4000}
          value={data.description}
          onChange={(event) => setData('description', event.target.value)}
          className="w-full rounded-md border border-zinc-200 bg-white p-3 text-sm outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
        />
      </FormRow>
      <SelectField
        name="active"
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
        name="sort_order"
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
      <FormActions cancelUrl={cancelUrl} processing={processing} />
    </form>
  );
}
