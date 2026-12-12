import { useForm, Head } from '@inertiajs/react';
import React, { useState, useRef, useEffect } from 'react';
import InputField from '@/components/Form/InputField';
import PasswordField from '@/components/Form/PasswordField';
import AuthLayout from '@/layouts/AuthLayout';
import { update as passwordUpdate } from '@/routes/admin/password';
import { useTranslation } from '@/utils/i18n';
import {
  validate as valEngine,
  focusAndScrollToFirstError,
} from '@/utils/validation';

interface ResetPasswordProps {
  token: string;
  email: string;
}

export default function ResetPassword({ token, email }: ResetPasswordProps) {
  const { t } = useTranslation();
  const { data, setData, post, processing, errors } = useForm({
    token: token,
    email: email,
    password: '',
    password_confirmation: '',
  });

  const [clientErrors, setClientErrors] = useState<Record<string, string>>({});
  const [touchedFields, setTouchedFields] = useState<Record<string, boolean>>(
    {},
  );
  const formRef = useRef<HTMLFormElement>(null);
  const prevProcessing = useRef(processing);

  useEffect(() => {
    if (
      prevProcessing.current &&
      !processing &&
      Object.keys(errors).length > 0
    ) {
      if (formRef.current) {
        focusAndScrollToFirstError(formRef.current, errors);
      }
    }

    prevProcessing.current = processing;
  }, [processing, errors]);

  const handleFieldChange = (field: keyof typeof data, value: any) => {
    setData(field, value);
    setTouchedFields((prev) => ({ ...prev, [field]: true }));

    if (clientErrors[field]) {
      setClientErrors((prev) => {
        const copy = { ...prev };
        delete copy[field];

        return copy;
      });
    }

    // Clear confirmation error if password itself changes
    if (field === 'password' && clientErrors.password_confirmation) {
      setClientErrors((prev) => {
        const copy = { ...prev };
        delete copy.password_confirmation;

        return copy;
      });
    }
  };

  const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    setTouchedFields({});

    const rules = {
      password: 'required|password_rule|confirmed',
      password_confirmation: 'required|password_rule',
    };

    const errorsList = valEngine(data, rules);
    setClientErrors(errorsList);

    if (Object.keys(errorsList).length === 0) {
      post(passwordUpdate.url());
    } else {
      focusAndScrollToFirstError(e.currentTarget, errorsList);
    }
  };

  const getEmailError = () => {
    return clientErrors.email || (!touchedFields.email && errors.email) || '';
  };

  const getPasswordError = () => {
    return (
      clientErrors.password ||
      (!touchedFields.password && errors.password) ||
      ''
    );
  };

  const getPasswordConfirmationError = () => {
    return (
      clientErrors.password_confirmation ||
      (!touchedFields.password_confirmation && errors.password_confirmation) ||
      ''
    );
  };

  return (
    <div className="w-full max-w-md transition-all duration-500">
      <Head title={t('auth.resetPasswordTitle')} />

      {/* Brand Header */}
      <div className="mb-8 text-center flex flex-col items-center">
        <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-lg bg-gradient-to-tr from-brand to-amber-500 shadow-lg relative group">
          <span className="absolute -inset-1 rounded-lg bg-gradient-to-tr from-brand to-amber-500 opacity-20 blur-md animate-pulse" />
          <svg
            className="h-9 w-9 text-white relative z-10"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2.5"
          >
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
          </svg>
        </div>
        <h2 className="text-3xl font-black tracking-tight bg-gradient-to-r from-brand to-amber-500 bg-clip-text text-transparent drop-shadow-sm select-none">
          Admin
        </h2>
        <p className="mt-1 text-sm text-zinc-550 dark:text-zinc-400 font-medium">
          {t('auth.brandDescription')}
        </p>
      </div>

      {/* Card */}
      <div className="rounded-lg border border-zinc-200/80 dark:border-zinc-800/80 bg-white/50 dark:bg-zinc-900/50 p-5 sm:p-6 shadow-2xl backdrop-blur-xl">
        <h3 className="text-xl font-bold text-zinc-900 dark:text-zinc-100 mb-2">
          {t('auth.resetPasswordTitle')}
        </h3>
        <p className="text-sm text-zinc-500 dark:text-zinc-400 mb-6 leading-relaxed">
          {t('auth.resetPasswordInstructions')}
        </p>

        <form ref={formRef} onSubmit={handleSubmit} className="space-y-5">
          {/* Email Field (Readonly for reference) */}
          <InputField
            type="email"
            id="email"
            name="email"
            label={t('users.email')}
            disabled
            value={data.email}
            error={getEmailError()}
            layout="vertical"
          />

          {/* Password Field */}
          <PasswordField
            id="password"
            name="password"
            label={t('auth.passwordLabel')}
            required
            rules="required|password_rule|confirmed"
            value={data.password}
            onChange={(e) => handleFieldChange('password', e.target.value)}
            placeholder={t('auth.passwordPlaceholder')}
            error={getPasswordError()}
            layout="vertical"
          />

          {/* Password Confirmation Field */}
          <PasswordField
            id="password_confirmation"
            name="password_confirmation"
            label={t('auth.passwordConfirmationLabel')}
            required
            rules="required|password_rule"
            value={data.password_confirmation}
            onChange={(e) =>
              handleFieldChange('password_confirmation', e.target.value)
            }
            placeholder={t('auth.confirmPasswordPlaceholder')}
            error={getPasswordConfirmationError()}
            layout="vertical"
          />

          {/* Submit Button */}
          <button
            type="submit"
            disabled={processing}
            className="w-full rounded-md bg-brand hover:bg-brand-hover py-2.5 sm:py-2 text-sm font-bold text-white shadow-md shadow-brand/20 transition-all hover:scale-[1.01] active:scale-95 disabled:scale-100 disabled:opacity-40 cursor-pointer"
          >
            {processing ? t('auth.resetting') : t('auth.resetPasswordButton')}
          </button>
        </form>
      </div>
    </div>
  );
}

ResetPassword.layout = (page: React.ReactNode) => (
  <AuthLayout>{page}</AuthLayout>
);
