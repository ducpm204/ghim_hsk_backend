import React, { useState, useRef, useEffect } from 'react';
import FormActions from '@/components/Form/FormActions';
import InputField from '@/components/Form/InputField';
import PasswordField from '@/components/Form/PasswordField';
import SelectField from '@/components/Form/SelectField';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';

interface UserFormProps {
  data: {
    user_name: string;
    first_name: string;
    middle_name: string;
    last_name: string;
    mobile: string;
    intro: string;
    profile: string;
    host: boolean;
    email: string;
    password?: string;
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
  const emailCheckId = useRef(0);

  useEffect(() => {
    if (prevProcessing.current && !processing && Object.keys(errors).length > 0) {
      if (formRef.current) {
        focusAndScrollToFirstError(formRef.current, errors);
      }
    }

    prevProcessing.current = processing;
  }, [processing, errors]);

  const handleFieldChange = (field: string, value: any) => {
    if (field === 'email') {
      emailCheckId.current++;
    }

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
    const checkId = ++emailCheckId.current;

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

        if (checkId !== emailCheckId.current) {
          return;
        }

        if (result.exists) {
          setClientErrors((prev) => ({
            ...prev,
            email: t('validation.user.email.unique_custom'),
          }));
        } else {
          setClientErrors((prev) => {
            if (prev.email === t('validation.user.email.unique_custom')) {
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
      user_name: 'required|min:3|max:255',
      email: 'required|email|max:50',
      first_name: 'max:50',
      middle_name: 'max:50',
      last_name: 'max:50',
      mobile: 'max:15',
      intro: 'max:255',
      profile: 'max:65535',
    };

    if (!isEdit) {
      rules.password = 'required|min:8|max:255';
    } else if (data.password) {
      rules.password = 'min:8|max:255';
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
    return clientErrors.user_name || (!touchedFields.user_name && errors.user_name) || '';
  };

  const getEmailError = () => {
    return clientErrors.email || (!touchedFields.email && errors.email) || '';
  };

  const getPasswordError = () => {
    return clientErrors.password || (!touchedFields.password && errors.password) || '';
  };

  return (
    <div className="w-full rounded-lg border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
      <h2 className="mb-6 border-b border-zinc-100 pb-3 text-lg font-bold text-zinc-900 dark:border-zinc-800 dark:text-white">
        {isEdit ? t('users.editTitle') : t('users.createTitle')}
      </h2>

      <form ref={formRef} onSubmit={handleSubmit} noValidate className="space-y-5">
        <div className="space-y-4">
          {/* Username */}
          <InputField
            id="user_name"
            name="user_name"
            label={t('users.username')}
            required
            rules="required|min:3|max:255"
            value={data.user_name}
            onChange={(e) => handleFieldChange('user_name', e.target.value)}
            error={getNameError()}
          />

          {/* Email */}
          <InputField
            type="email"
            id="email"
            name="email"
            label={t('users.email')}
            required
            rules="required|email|max:50"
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
                ? 'required|min:8|max:255'
                : data.password
                  ? 'min:8|max:255'
                  : undefined
            }
            value={data.password || ''}
            onChange={(e) => handleFieldChange('password', e.target.value)}
            placeholder={t('users.password')}
            error={getPasswordError()}
          />

          <SelectField
            id="host"
            name="host"
            label={t('users.host')}
            value={data.host ? '1' : '0'}
            onChange={(e) => handleFieldChange('host', e.target.value === '1')}
            options={[{ label: t('users.learner'), value: '0' }, { label: t('users.quizHost'), value: '1' }]}
            error={errors.host}
          />
          <InputField id="first_name" name="first_name" label={t('users.first_name')} maxLength={50}
            value={data.first_name} onChange={(e) => handleFieldChange('first_name', e.target.value)} error={clientErrors.first_name || (!touchedFields.first_name && errors.first_name) || undefined} />
          <InputField id="middle_name" name="middle_name" label={t('users.middle_name')} maxLength={50}
            value={data.middle_name} onChange={(e) => handleFieldChange('middle_name', e.target.value)} error={clientErrors.middle_name || (!touchedFields.middle_name && errors.middle_name) || undefined} />
          <InputField id="last_name" name="last_name" label={t('users.last_name')} maxLength={50}
            value={data.last_name} onChange={(e) => handleFieldChange('last_name', e.target.value)} error={clientErrors.last_name || (!touchedFields.last_name && errors.last_name) || undefined} />
          <InputField id="mobile" name="mobile" label={t('users.mobile')} maxLength={15}
            value={data.mobile} onChange={(e) => handleFieldChange('mobile', e.target.value)} error={clientErrors.mobile || (!touchedFields.mobile && errors.mobile) || undefined} />
          <InputField id="intro" name="intro" label={t('users.intro')} maxLength={255}
            value={data.intro} onChange={(e) => handleFieldChange('intro', e.target.value)} error={clientErrors.intro || (!touchedFields.intro && errors.intro) || undefined} />
          <div>
            <label htmlFor="profile" className="block text-sm font-medium">{t('users.profile')}</label>
            <textarea id="profile" name="profile" maxLength={65535} value={data.profile}
              onChange={(e) => handleFieldChange('profile', e.target.value)}
              className="mt-2 w-full rounded-md border border-zinc-300 p-3 dark:border-zinc-700 dark:bg-zinc-900" />
            {(clientErrors.profile || (!touchedFields.profile && errors.profile)) && <p className="text-sm text-red-600">{clientErrors.profile || errors.profile}</p>}
          </div>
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
