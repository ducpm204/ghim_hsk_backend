import React from 'react';

interface FormRowProps {
  label: string | React.ReactNode;
  required?: boolean;
  error?: string;
  layout?: 'horizontal' | 'vertical';
  children: React.ReactNode;
}

export default function FormRow({
  label,
  required = false,
  error,
  layout = 'horizontal',
  children,
}: FormRowProps) {
  if (layout === 'vertical') {
    return (
      <div className="flex flex-col space-y-1.5">
        <label className="block text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
          {label}
          {required && <span className="ml-1 font-bold text-red-500">*</span>}
        </label>
        <div>
          {children}
          {error && <p className="mt-1.5 text-xs font-semibold text-red-400">{error}</p>}
        </div>
      </div>
    );
  }

  return (
    <div className="flex flex-col sm:flex-row sm:items-start">
      <label className="text-zinc-850 flex w-full pr-6 text-sm font-bold sm:h-10 sm:w-1/4 sm:items-center sm:justify-end dark:text-zinc-200">
        {label}
        {required && <span className="ml-1 font-bold text-red-500">*</span>}
      </label>
      <div className="w-full sm:w-3/4">
        {children}
        {error && <p className="mt-1 text-xs text-red-500">{error}</p>}
      </div>
    </div>
  );
}
