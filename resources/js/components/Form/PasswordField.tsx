import React, { useState } from 'react';
import FormRow from './FormRow';

interface PasswordFieldProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label: string | React.ReactNode;
  required?: boolean;
  error?: string;
  rules?: string;
  layout?: 'horizontal' | 'vertical';
}

export default function PasswordField({
  label,
  required = false,
  error,
  // eslint-disable-next-line @typescript-eslint/no-unused-vars
  rules,
  layout = 'horizontal',
  ...props
}: PasswordFieldProps) {
  const [showPassword, setShowPassword] = useState(false);

  return (
    <FormRow label={label} required={required} error={error} layout={layout}>
      <div className="relative">
        <input
          type={showPassword ? 'text' : 'password'}
          {...props}
          className="dark:bg-zinc-955 h-10 sm:h-9 w-full rounded-md border border-zinc-200 bg-white pr-10 pl-3 text-sm outline-none placeholder:text-zinc-400 focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:text-zinc-200"
        />
        <button
          type="button"
          onClick={() => setShowPassword(!showPassword)}
          className="absolute top-1/2 right-1.5 -translate-y-1/2 cursor-pointer rounded p-1.5 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
        >
          {showPassword ? (
            <svg
              className="h-5 w-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              strokeWidth="2"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M13.875 18.825A10.05 10.05 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 1.563-3.029m5.858.908a3 3 0 1 1 4.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 0 1-4.132 5.411m0 0L21 21"
              />
            </svg>
          ) : (
            <svg
              className="h-5 w-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              strokeWidth="2"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
              />
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
              />
            </svg>
          )}
        </button>
      </div>
    </FormRow>
  );
}
