import { t } from '@/utils/i18n';

interface SearchInputProps {
  value: string;
  onChange: (value: string) => void;
  onSubmit: (e: React.FormEvent) => void;
  placeholder?: string;
  buttonText?: string;
  children?: React.ReactNode;
}

export default function SearchInput({
  value,
  onChange,
  onSubmit,
  placeholder,
  buttonText,
  children,
}: SearchInputProps) {
  const displayPlaceholder = placeholder ?? t('common.search');
  const displayButtonText = buttonText ?? t('common.search');

  return (
    <form
      onSubmit={onSubmit}
      className="flex max-w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center"
    >
      <div className="relative">
        <input
          type="text"
          placeholder={displayPlaceholder}
          value={value}
          onChange={(e) => onChange(e.target.value)}
          className="h-10 sm:h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm transition-all outline-none placeholder:text-zinc-400 focus:border-brand focus:ring-1 focus:ring-brand sm:w-64 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
        />
      </div>

      <div className="flex flex-wrap gap-2">
        <button
          type="submit"
          className="inline-flex h-10 sm:h-9 cursor-pointer items-center gap-1.5 rounded-md bg-brand px-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none"
        >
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
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          {displayButtonText}
        </button>
        {children}
      </div>
    </form>
  );
}
