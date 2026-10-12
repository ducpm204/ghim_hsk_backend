import { Head, useForm } from '@inertiajs/react';
import React, { useState, useRef, useEffect } from 'react';
import InputField from '@/components/Form/InputField';
import PasswordField from '@/components/Form/PasswordField';
import AdminLayout from '@/layouts/AdminLayout';
import admin from '@/routes/admin';
import { useTranslation } from '@/utils/i18n';
import { validate as valEngine, focusAndScrollToFirstError } from '@/utils/validation';

interface UserProfile {
  id: number;
  name: string;
  email: string;
  avatar: string | null;
}

interface SettingsProps {
  user: UserProfile;
}

export default function Settings({ user }: SettingsProps) {
  const { t } = useTranslation();
  const [clientErrors, setClientErrors] = useState<Record<string, string>>({});
  const [touchedFields, setTouchedFields] = useState<Record<string, boolean>>({});
  const [avatarPreview, setAvatarPreview] = useState<string | null>(user.avatar);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const formRef = useRef<HTMLFormElement>(null);

  const { data, setData, post, errors, processing, reset } = useForm<{
    name: string;
    email: string;
    avatar: File | null;
    old_password?: string;
    password?: string;
    password_confirmation?: string;
  }>({
    name: user.name,
    email: user.email,
    avatar: null,
    old_password: '',
    password: '',
    password_confirmation: '',
  });

  const prevProcessing = useRef(processing);
  useEffect(() => {
    if (prevProcessing.current && !processing && Object.keys(errors).length > 0) {
      if (formRef.current) {
        focusAndScrollToFirstError(formRef.current, errors);
      }
    }

    prevProcessing.current = processing;
  }, [processing, errors]);

  const handleFieldChange = (
    field: 'name' | 'email' | 'avatar' | 'old_password' | 'password' | 'password_confirmation',
    value: any,
  ) => {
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

  const handleAvatarChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];

    if (file) {
      setData('avatar', file);
      setAvatarPreview(URL.createObjectURL(file));
      setTouchedFields((prev) => ({ ...prev, avatar: true }));
      
      if (clientErrors.avatar) {
        setClientErrors((prev) => {
          const copy = { ...prev };
          delete copy.avatar;

          return copy;
        });
      }
    }
  };

  const handleRemoveAvatar = () => {
    setData('avatar', null);
    setAvatarPreview(user.avatar);

    if (fileInputRef.current) {
      fileInputRef.current.value = '';
    }
  };

  const checkEmailUnique = async (email: string) => {
    if (!email || email === user.email) {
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
          id: user.id,
        }),
      });

      if (response.ok) {
        const result = await response.json();

        if (result.exists) {
          setClientErrors((prev) => ({
            ...prev,
            email: t('validation.user.email.unique_custom') || t('validation.fields.email.unique_custom'),
          }));
        } else {
          setClientErrors((prev) => {
            const key = t('validation.user.email.unique_custom') || t('validation.fields.email.unique_custom');

            if (prev.email === key) {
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

    if (data.old_password || data.password || data.password_confirmation) {
      rules.old_password = 'required';
      rules.password = 'required|min:8|max:16|password_rule|confirmed';
    }

    const errorsList = valEngine(data, rules);
    
    // Custom file size validation for avatar
    if (data.avatar && data.avatar.size > 2048 * 1024) {
      errorsList.avatar = t('profile.avatar_help');
    }

    setClientErrors(errorsList);

    if (Object.keys(errorsList).length === 0) {
      post(admin.profile.update.url(), {
        forceFormData: true,
        onSuccess: () => {
          reset('old_password', 'password', 'password_confirmation', 'avatar');
        },
      });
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

  const getAvatarError = () => {
    return clientErrors.avatar || (!touchedFields.avatar && errors.avatar) || '';
  };

  const getOldPasswordError = () => {
    return clientErrors.old_password || (!touchedFields.old_password && errors.old_password) || '';
  };

  const getPasswordError = () => {
    return clientErrors.password || (!touchedFields.password && errors.password) || '';
  };

  return (
    <>
      <Head title={t('profile.title')} />

      <div className="space-y-6 max-w-4xl mx-auto">
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('profile.title')}
          </h1>
        </div>

        <div className="w-full rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <form ref={formRef} onSubmit={handleSubmit} className="space-y-8">
            {/* Avatar Upload Section */}
            <div className="flex flex-col items-center sm:flex-row sm:items-start gap-6 border-b border-zinc-150 pb-6 dark:border-zinc-800">
              <div className="relative group cursor-pointer" onClick={() => fileInputRef.current?.click()}>
                <img
                  src={avatarPreview || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256'}
                  alt={data.name}
                  className="h-28 w-28 rounded-full object-cover border-4 border-zinc-100 dark:border-zinc-800 shadow-md ring-2 ring-brand/10 transition-transform duration-300 group-hover:scale-105"
                />
                <div className="absolute inset-0 bg-zinc-950/40 rounded-full opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                  <svg className="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
              </div>
              
              <div className="flex-1 flex flex-col justify-center items-center sm:items-start text-center sm:text-left space-y-3">
                <h3 className="text-sm font-semibold text-zinc-900 dark:text-white">
                  {t('profile.avatar')}
                </h3>
                <p className="text-xs text-zinc-500 dark:text-zinc-400">
                  {t('profile.avatar_help')}
                </p>
                <div className="flex gap-2">
                  <button
                    type="button"
                    onClick={() => fileInputRef.current?.click()}
                    className="px-3 py-1.5 text-xs font-semibold rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-700 dark:bg-zinc-800 dark:hover:bg-zinc-700 dark:text-zinc-300 transition-colors"
                  >
                    {t('common.edit')}
                  </button>
                  {data.avatar && (
                    <button
                      type="button"
                      onClick={handleRemoveAvatar}
                      className="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-950/20 dark:hover:bg-red-950/30 dark:text-red-400 transition-colors"
                    >
                      {t('common.cancel')}
                    </button>
                  )}
                </div>
                <input
                  ref={fileInputRef}
                  type="file"
                  accept="image/*"
                  onChange={handleAvatarChange}
                  className="hidden"
                />
                {getAvatarError() && (
                  <p className="text-xs text-red-500 font-semibold mt-1">
                    {getAvatarError()}
                  </p>
                )}
              </div>
            </div>

            {/* Profile Info Form Section */}
            <div className="space-y-6">
              {/* Name */}
              <InputField
                id="name"
                name="name"
                label={t('profile.name')}
                required
                value={data.name}
                onChange={(e) => handleFieldChange('name', e.target.value)}
                error={getNameError()}
              />

              {/* Email */}
              <InputField
                type="email"
                id="email"
                name="email"
                label={t('profile.email')}
                required
                value={data.email}
                onChange={(e) => handleFieldChange('email', e.target.value)}
                onBlur={(e) => checkEmailUnique(e.target.value)}
                error={getEmailError()}
              />

              {/* Old Password */}
              <PasswordField
                id="old_password"
                name="old_password"
                label={t('profile.old_password')}
                value={data.old_password || ''}
                onChange={(e) => handleFieldChange('old_password', e.target.value)}
                placeholder={t('profile.old_password')}
                error={getOldPasswordError()}
              />

              {/* New Password */}
              <PasswordField
                id="password"
                name="password"
                label={
                  <span>
                    {t('profile.password')}
                    <span className="ml-1 text-[10px] text-zinc-400 block sm:inline">
                      {t('profile.password_help')}
                    </span>
                  </span>
                }
                value={data.password || ''}
                onChange={(e) => handleFieldChange('password', e.target.value)}
                placeholder={t('profile.password')}
                error={getPasswordError()}
              />

              {/* Confirm New Password */}
              <PasswordField
                id="password_confirmation"
                name="password_confirmation"
                label={t('profile.password_confirmation')}
                value={data.password_confirmation || ''}
                onChange={(e) => handleFieldChange('password_confirmation', e.target.value)}
                placeholder={t('profile.password_confirmation')}
                error={clientErrors.password_confirmation || errors.password_confirmation || ''}
              />
            </div>

            {/* Form Actions */}
            <div className="flex justify-end gap-3 border-t border-zinc-150 pt-6 dark:border-zinc-800">
              <button
                type="submit"
                disabled={processing}
                className="cursor-pointer rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 transition-colors"
              >
                {processing ? t('common.processing') : t('common.save')}
              </button>
            </div>
          </form>
        </div>
      </div>
    </>
  );
}

Settings.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
