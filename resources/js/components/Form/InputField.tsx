import React from 'react';
import FormRow from './FormRow';

interface InputFieldProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label: string;
  required?: boolean;
  error?: string;
  rules?: string;
  layout?: 'horizontal' | 'vertical';
}

export default function InputField({
  label,
  required = false,
  error,
  // eslint-disable-next-line @typescript-eslint/no-unused-vars
  rules,
  layout = 'horizontal',
  ...props
}: InputFieldProps) {
  return (
    <FormRow label={label} required={required} error={error} layout={layout}>
      <input
        {...props}
        className="dark:bg-zinc-955 h-10 sm:h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm outline-none placeholder:text-zinc-400 focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:text-zinc-200"
      />
    </FormRow>
  );
}
