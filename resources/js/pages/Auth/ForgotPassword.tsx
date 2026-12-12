import { useForm, Link, Head, usePage } from '@inertiajs/react';
import React, { useState, useRef, useEffect } from 'react';
import InputField from '@/components/Form/InputField';
import AuthLayout from '@/layouts/AuthLayout';
import { index as loginIndex } from '@/routes/admin/login';
import { email as passwordEmail } from '@/routes/admin/password';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';

export default function ForgotPassword() {
  const { t } = useTranslation();
  const { props } = usePage();
  const flash = props.flash as { success?: string; error?: string } | undefined;

  const { data, setData, post, processing, errors } = useForm({
    email: '',
  });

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
  };

  const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    setTouchedFields({});

    const rules = {
      email: 'required|email',
    };

    const errorsList = valEngine(data, rules);
    setClientErrors(errorsList);

    if (Object.keys(errorsList).length === 0) {
      post(passwordEmail.url());
    } else {
      focusAndScrollToFirstError(e.currentTarget, errorsList);
    }
  };

  const getEmailError = () => {
    return clientErrors.email || (!touchedFields.email && errors.email) || '';
  };

  return (
    <div className="w-full max-w-md transition-all duration-500">
      <Head title={t('auth.forgotPasswordTitle')} />

      {/* Brand Header */}
      <div className="mb-8 text-center flex flex-col items-center">
        <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-lg bg-gradient-to-tr from-brand to-amber-500 shadow-lg relative group">
          <span className="absolute -inset-1 rounded-lg bg-gradient-to-tr from-brand to-amber-500 opacity-20 blur-md animate-pulse" />
          <svg className="h-9 w-9 text-white relative z-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
            <path d="M7 11V7a5 5 0 0 1 9.9-1" />
          </svg>
        </div>
        <h2 className="text-3xl font-black tracking-tight bg-gradient-to-r from-brand to-amber-500 bg-clip-text text-transparent drop-shadow-sm select-none">
          Admin
        </h2>
        <p className="mt-1 text-sm text-zinc-555 dark:text-zinc-400 font-medium">
          {t('auth.brandDescription')}
        </p>
      </div>

      {/* Card */}
      <div className="rounded-lg border border-zinc-200/80 dark:border-zinc-800/80 bg-white/50 dark:bg-zinc-900/50 p-5 sm:p-6 shadow-2xl backdrop-blur-xl">
        <h3 className="text-xl font-bold text-zinc-900 dark:text-zinc-100 mb-2">
          {t('auth.forgotPasswordTitle')}
        </h3>
        <p className="text-sm text-zinc-500 dark:text-zinc-400 mb-6 leading-relaxed">
          {t('auth.forgotPasswordInstructions')}
        </p>

        {/* Flash Messages */}
        {flash?.success && (
          <div className="mb-6 p-4 rounded-lg border border-emerald-500/20 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-sm font-medium animate-fadeIn">
            {flash.success}
          </div>
        )}

        {flash?.error && (
          <div className="mb-6 p-4 rounded-lg border border-red-500/20 bg-red-500/10 text-red-650 dark:text-red-400 text-sm font-medium animate-fadeIn">
            {flash.error}
          </div>
        )}

        <form ref={formRef} onSubmit={handleSubmit} className="space-y-6">
          {/* Email Field */}
          <InputField
            type="email"
            id="email"
            name="email"
            label={t('users.email')}
            required
            rules="required|email"
            value={data.email}
            onChange={(e) => handleFieldChange('email', e.target.value)}
            placeholder={t('auth.emailPlaceholder')}
            error={getEmailError()}
            layout="vertical"
          />

          {/* Submit Button */}
          <button
            type="submit"
            disabled={processing}
            className="w-full rounded-md bg-brand hover:bg-brand-hover py-2.5 sm:py-2 text-sm font-bold text-white shadow-md shadow-brand/20 transition-all hover:scale-[1.01] active:scale-95 disabled:scale-100 disabled:opacity-40 cursor-pointer"
          >
            {processing ? t('auth.sending') : t('auth.sendResetLinkButton')}
          </button>

          {/* Back to Login Link */}
          <div className="text-center pt-2">
            <Link
              href={loginIndex.url()}
              className="text-sm font-semibold text-zinc-500 dark:text-zinc-400 hover:text-brand dark:hover:text-brand transition-colors inline-flex items-center gap-1.5"
            >
              <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                <line x1="19" x2="5" y1="12" y2="12" />
                <polyline points="12 19 5 12 12 5" />
              </svg>
              {t('auth.backToLogin')}
            </Link>
          </div>
        </form>
      </div>
    </div>
  );
}

ForgotPassword.layout = (page: React.ReactNode) => <AuthLayout>{page}</AuthLayout>;
