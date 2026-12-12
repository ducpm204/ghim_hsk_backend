import { t } from '@/utils/i18n';

interface PerPageSelectorProps {
  value: number;
  onChange: (value: number) => void;
  options?: number[];
}

export default function PerPageSelector({
  value,
  onChange,
  options = [10, 20, 50, 100],
}: PerPageSelectorProps) {
  return (
    <div className="flex items-center gap-2">
      <span className="animate-fade-in text-sm text-zinc-600 dark:text-zinc-400">
        {t('common.perPageLabel')}
      </span>
      <div className="relative">
        <select
          value={value}
          onChange={(e) => onChange(Number(e.target.value))}
          className="h-10 sm:h-9 cursor-pointer appearance-none rounded-md border border-zinc-200 bg-white pr-10 pl-3 text-sm transition-all outline-none focus:border-brand focus:ring-1 focus:ring-brand dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
        >
          {options.map((opt) => (
            <option key={opt} value={opt}>
              {t('common.perPageUnit', { count: opt })}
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
    </div>
  );
}
