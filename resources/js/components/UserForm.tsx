import React, { useState, useRef, useEffect } from 'react';
import FormActions from '@/components/Form/FormActions';
import InputField from '@/components/Form/InputField';
import PasswordField from '@/components/Form/PasswordField';
import SelectField from '@/components/Form/SelectField';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';

interface UserFormProps {
  data: {
    name: string;
    email: string;
    password?: string;
    role: 'admin' | 'editor' | 'user';
    status: 'active' | 'suspended' | 'pending';
  };
  setData: (key: any, value: any) => void;
  onSubmit: (e: React.FormEvent) => void;
  errors: Record<string, string>;
  processing: boolean;
  isEdit: boolean;
  cancelUrl: string;
  userId?: number;
}

export default function UserForm({
  data,
  setData,
  onSubmit,
  errors,
  processing,
  isEdit,
  cancelUrl,
  userId,
}: UserFormProps) {
  const { t } = useTranslation();
  const [clientErrors, setClientErrors] = useState<Record<string, string>>({});
  const [touchedFields, setTouchedFields] = useState<Record<string, boolean>>(
    {},
  );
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

  const roleOptions = [
    { label: t('users.roleUserForm'), value: 'user' },
    { label: t('users.roleEditorForm'), value: 'editor' },
    { label: t('users.roleAdminForm'), value: 'admin' },
  ];

  const statusOptions = [
    { label: t('users.statusActiveForm'), value: 'active' },
    { label: t('users.statusSuspendedForm'), value: 'suspended' },
    { label: t('users.statusPendingForm'), value: 'pending' },
  ];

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



  const checkEmailUnique = async (email: string) => {
    if (!email) {
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(email)) {
      return;
    }

    try {
      const xsrfCookie = document.cookie
        .split('; ')
        .find((row) => row.startsWith('XSRF-TOKEN='))
        ?.split('=')[1];
      const csrfToken = xsrfCookie ? decodeURIComponent(xsrfCookie) : '';

      const response = await fetch('/admin/users/check-email', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-XSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
          email,
          id: userId || null,
        }),
      });

      if (response.ok) {
        const result = await response.json();

        if (result.exists) {
          setClientErrors((prev) => ({
            ...prev,
            email: t('validation.fields.email.unique_custom'),
          }));
        } else {
          setClientErrors((prev) => {
            if (prev.email === t('validation.fields.email.unique_custom')) {
              const copy = { ...prev };
              delete copy.email;

              return copy;
            }

            return prev;
          });
        }
      }
    } catch (error) {
      console.error('Failed to check email uniqueness:', error);
    }
  };

  const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    setTouchedFields({});

    const rules: Record<string, string> = {
      name: 'required|max:255',
      email: 'required|email|max:255',
    };

    if (!isEdit) {
      rules.password = 'required|min:8|max:16|password_rule';
    } else if (data.password) {
      rules.password = 'min:8|max:16|password_rule';
    }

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

  const getEmailError = () => {
    return clientErrors.email || (!touchedFields.email && errors.email) || '';
  };

  const getPasswordError = () => {
    return clientErrors.password || (!touchedFields.password && errors.password) || '';
  };

  return (
    <div className="w-full rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
      <h2 className="mb-6 border-b border-zinc-100 pb-3 text-lg font-bold text-zinc-900 dark:border-zinc-800 dark:text-white">
        {isEdit ? t('users.editTitle') : t('users.createTitle')}
      </h2>

      <form ref={formRef} onSubmit={handleSubmit} className="space-y-6">
        <div className="space-y-4">
          {/* Username */}
          <InputField
            id="name"
            name="name"
            label={t('users.username')}
            required
            rules="required|max:255"
            value={data.name}
            onChange={(e) => handleFieldChange('name', e.target.value)}
            error={getNameError()}
          />

          {/* Email */}
          <InputField
            type="email"
            id="email"
            name="email"
            label={t('users.email')}
            required
            rules="required|email|max:255"
            value={data.email}
            onChange={(e) => handleFieldChange('email', e.target.value)}
            onBlur={(e) => checkEmailUnique(e.target.value)}
            error={getEmailError()}
          />

          {/* Password */}
          <PasswordField
            id="password"
            name="password"
            label={
              <span>
                {t('users.password')}
                {isEdit && (
                  <span className="ml-1 block text-[10px] text-zinc-400 sm:inline">
                    {t('users.passwordChangeOnly')}
                  </span>
                )}
              </span>
            }
            required={!isEdit}
            rules={
              !isEdit
                ? 'required|min:8|max:16|password_rule'
                : data.password
                  ? 'min:8|max:16|password_rule'
                  : undefined
            }
            value={data.password || ''}
            onChange={(e) => handleFieldChange('password', e.target.value)}
            placeholder={t('users.password')}
            error={getPasswordError()}
          />

          {/* Role */}
          <SelectField
            id="role"
            name="role"
            label={t('users.roleLabel')}
            required
            rules="required"
            value={data.role}
            onChange={(e) => setData('role', e.target.value)}
            options={roleOptions}
            error={errors.role}
          />

          {/* Status */}
          <SelectField
            id="status"
            name="status"
            label={t('users.statusLabel')}
            required
            rules="required"
            value={data.status}
            onChange={(e) => setData('status', e.target.value)}
            options={statusOptions}
            error={errors.status}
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
