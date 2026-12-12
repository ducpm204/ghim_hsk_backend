import React from 'react';
import FormRow from './FormRow';

interface SelectOption {
  label: string;
  value: string;
}

interface SelectFieldProps extends React.SelectHTMLAttributes<HTMLSelectElement> {
  label: string;
  required?: boolean;
  error?: string;
  rules?: string;
  options: SelectOption[];
}

export default function SelectField({
  label,
  required = false,
  error,
  // eslint-disable-next-line @typescript-eslint/no-unused-vars
  rules,
  options,
  ...props
}: SelectFieldProps) {
  return (
    <FormRow label={label} required={required} error={error}>
      <div className="relative">
        <select
          {...props}
          className="dark:bg-zinc-955 h-10 sm:h-9 w-full cursor-pointer appearance-none rounded-md border border-zinc-200 bg-white pr-10 pl-3 text-sm outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:text-zinc-200"
        >
          {options.map((opt) => (
            <option key={opt.value} value={opt.value}>
              {opt.label}
            </option>
          ))}
        </select>
        <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
          <svg
            className="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            strokeWidth="2.5"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              d="M19.5 8.25l-7.5 7.5-7.5-7.5"
            />
          </svg>
        </div>
      </div>
    </FormRow>
  );
}
