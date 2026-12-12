import { useForm, Link, Head } from '@inertiajs/react';
import React, { useState, useRef, useEffect } from 'react';
import InputField from '@/components/Form/InputField';
import PasswordField from '@/components/Form/PasswordField';
import AuthLayout from '@/layouts/AuthLayout';
import { store as loginStore } from '@/routes/admin/login';
import { request as passwordRequest } from '@/routes/admin/password';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';


export default function Login() {
  const { t } = useTranslation();
  const { data, setData, post, processing, errors, clearErrors } = useForm({
    email: '',
    password: '',
    remember: false,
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
    clearErrors();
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
      email: 'required|email|max:255',
      password: 'required|max:255',
    };

    const errorsList = valEngine(data, rules);
    setClientErrors(errorsList);

    if (Object.keys(errorsList).length === 0) {
      post(loginStore.url());
    } else {
      focusAndScrollToFirstError(e.currentTarget, errorsList);
    }
  };

  const getEmailError = () => {
    return clientErrors.email || (!touchedFields.email && errors.email) || '';
  };

  const getPasswordError = () => {
    return clientErrors.password || (!touchedFields.password && errors.password) || '';
  };

  return (
    <div className="w-full max-w-md transition-all duration-500">
      <Head title={t('auth.loginTitle')} />

      {/* Brand Header */}
      <div className="mb-8 text-center flex flex-col items-center">
        <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-lg bg-gradient-to-tr from-brand to-amber-500 shadow-lg relative group">
          <span className="absolute -inset-1 rounded-lg bg-gradient-to-tr from-brand to-amber-500 opacity-20 blur-md animate-pulse" />
          <svg className="h-9 w-9 text-white relative z-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            <polyline points="10 17 15 12 10 7" />
            <line x1="15" x2="3" y1="12" y2="12" />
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
        <form ref={formRef} onSubmit={handleSubmit} noValidate className="space-y-6">
          {(errors.email || errors.password) && (
            <div role="alert" className="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-950 dark:text-red-200">
              {errors.email || errors.password}
            </div>
          )}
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

          {/* Password Field */}
          <PasswordField
            id="password"
            name="password"
            label={
              <div className="flex w-full items-center justify-between">
                <span>
                  {t('users.password')}
                  <span className="ml-1 font-bold text-red-500">*</span>
                </span>
                <Link
                  href={passwordRequest.url()}
                  className="text-xs font-semibold text-brand hover:underline transition-colors normal-case tracking-normal"
                >
                  {t('auth.forgotPasswordLink')}
                </Link>
              </div>
            }
            rules="required"
            value={data.password}
            onChange={(e) => handleFieldChange('password', e.target.value)}
            placeholder={t('auth.passwordPlaceholder')}
            error={getPasswordError()}
            layout="vertical"
          />

          {/* Remember Me */}
          <div className="flex items-center">
            <input
              id="remember"
              type="checkbox"
              checked={data.remember}
              onChange={(e) => setData('remember', e.target.checked)}
              className="h-4 w-4 rounded border-zinc-300 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-brand accent-brand focus:ring-0 focus:ring-offset-0 cursor-pointer"
            />
            <label htmlFor="remember" className="ml-2 text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wide cursor-pointer select-none">
              {t('auth.rememberMe')}
            </label>
          </div>

          {/* Submit Button */}
          <button
            type="submit"
            disabled={processing}
            className="w-full rounded-md bg-brand hover:bg-brand-hover py-2.5 sm:py-2 text-sm font-bold text-white shadow-md shadow-brand/20 transition-all hover:scale-[1.01] active:scale-95 disabled:scale-100 disabled:opacity-40 cursor-pointer"
          >
            {processing ? t('auth.authenticating') : t('auth.loginTitle')}
          </button>
        </form>
      </div>
    </div>
  );
}

Login.layout = (page: React.ReactNode) => <AuthLayout>{page}</AuthLayout>;
