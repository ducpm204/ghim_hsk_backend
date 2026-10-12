import React, { useState, useRef, useEffect } from 'react';
import FormActions from '@/components/Form/FormActions';
import InputField from '@/components/Form/InputField';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';

interface CompanyFormProps {
  data: {
    name: string;
    code: string;
    address: string;
    phone: string;
  };
  setData: (key: any, value: any) => void;
  onSubmit: (e: React.FormEvent) => void;
  errors: Record<string, string>;
  processing: boolean;
  isEdit: boolean;
  cancelUrl: string;
}

export default function CompanyForm({
  data,
  setData,
  onSubmit,
  errors,
  processing,
  isEdit,
  cancelUrl,
}: CompanyFormProps) {
  const { t } = useTranslation();
  const [clientErrors, setClientErrors] = useState<Record<string, string>>({});
  const [touchedFields, setTouchedFields] = useState<Record<string, boolean>>({});
  const formRef = useRef<HTMLFormElement>(null);
  const prevProcessing = useRef(processing);

  useEffect(() => {
    if (prevProcessing.current && !processing && Object.keys(errors).length > 0) {
      if (formRef.current) {
        focusAndScrollToFirstError(formRef.current, errors);
      }
    }
    prevProcessing.current = processing;
  }, [processing, errors]);

  const handleFieldChange = (field: string, value: any) => {
    setData(field, value);
    setTouchedFields((prev) => ({ ...prev, [field]: true }));

    if (clientErrors[field]) {
      setClientErrors((prev) => {
        const copy = { ...prev };
        delete copy[field];
        return copy;
      });
    }
  };

  const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    setTouchedFields({});

    const rules: Record<string, string> = {
      name: 'required|max:255',
      code: 'required|max:50',
    };

    const errorsList = valEngine(data, rules);
    setClientErrors(errorsList);

    if (Object.keys(errorsList).length === 0) {
      onSubmit(e);
    } else {
      focusAndScrollToFirstError(e.currentTarget, errorsList);
    }
  };

  const getNameError = () => {
    return clientErrors.name || (!touchedFields.name && errors.name) || '';
  };

  const getCodeError = () => {
    return clientErrors.code || (!touchedFields.code && errors.code) || '';
  };

  return (
    <div className="w-full rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
      <h2 className="mb-6 border-b border-zinc-100 pb-3 text-lg font-bold text-zinc-900 dark:border-zinc-800 dark:text-white">
        {isEdit ? t('companies.editTitle') : t('companies.createTitle')}
      </h2>

      <form ref={formRef} onSubmit={handleSubmit} className="space-y-6">
        <div className="space-y-4">
          {/* Company Name */}
          <InputField
            id="name"
            name="name"
            label={t('companies.name')}
            required
            rules="required|max:255"
            value={data.name}
            onChange={(e) => handleFieldChange('name', e.target.value)}
            error={getNameError()}
          />

          {/* Company Code */}
          <InputField
            id="code"
            name="code"
            label={t('companies.code')}
            required
            rules="required|max:50"
            value={data.code}
            onChange={(e) => handleFieldChange('code', e.target.value)}
            error={getCodeError()}
            disabled={isEdit} // Disable edit code to preserve integrity
          />

          {/* Address */}
          <InputField
            id="address"
            name="address"
            label={t('companies.address')}
            value={data.address}
            onChange={(e) => handleFieldChange('address', e.target.value)}
            error={errors.address}
          />

          {/* Phone */}
          <InputField
            id="phone"
            name="phone"
            label={t('companies.phone')}
            value={data.phone}
            onChange={(e) => handleFieldChange('phone', e.target.value)}
            error={errors.phone}
          />
        </div>

        {/* Action controls */}
        <FormActions
          cancelUrl={cancelUrl}
          processing={processing}
          submitText={t('common.save')}
        />
      </form>
    </div>
  );
}
