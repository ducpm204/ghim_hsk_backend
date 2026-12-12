import { t } from '@/utils/i18n';

interface PaginationProps {
  currentPage: number;
  lastPage: number;
  onPageChange: (page: number) => void;
}

export default function Pagination({
  currentPage,
  lastPage,
  onPageChange,
}: PaginationProps) {
  if (lastPage <= 1) {
    return null;
  }

  // Calculate sliding window of 5 pages
  let start = Math.max(1, currentPage - 2);
  const end = Math.min(lastPage, start + 4);

  if (end - start < 4) {
    start = Math.max(1, end - 4);
  }

  const pages = [];

  for (let i = start; i <= end; i++) {
    pages.push(i);
  }

  return (
    <div className="inline-flex max-w-full items-center divide-x divide-zinc-200 overflow-hidden rounded-md border border-zinc-200 bg-white shadow-sm dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
      {/* First page << */}
      {currentPage > 1 && (
        <button
          onClick={() => onPageChange(1)}
          className="flex h-10 w-10 sm:size-9 rounded cursor-pointer items-center justify-center text-sm font-semibold text-zinc-700 transition-colors hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800"
          title={t('common.firstPage')}
        >
          &lt;&lt;
        </button>
      )}

      {/* Prev page < */}
      {currentPage > 1 && (
        <button
          onClick={() => onPageChange(currentPage - 1)}
          className="flex h-10 w-10 sm:size-9 rounded cursor-pointer items-center justify-center text-sm font-semibold text-zinc-700 transition-colors hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800"
          title={t('common.prevPage')}
        >
          &lt;
        </button>
      )}

      {/* Page numbers */}
      {pages.map((p) => {
        const isActive = p === currentPage;

        return (
          <button
            key={p}
            onClick={() => !isActive && onPageChange(p)}
            disabled={isActive}
            className={`flex h-10 w-10 sm:size-9 rounded items-center justify-center text-sm font-semibold transition-colors ${
              isActive
                ? 'pointer-events-none bg-brand text-white'
                : 'cursor-pointer bg-white text-zinc-700 hover:bg-zinc-50 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800'
            }`}
          >
            {p}
          </button>
        );
      })}

      {/* Next page > */}
      {currentPage < lastPage && (
        <button
          onClick={() => onPageChange(currentPage + 1)}
          className="flex h-10 w-10 sm:size-9 rounded cursor-pointer items-center justify-center text-sm font-semibold text-zinc-700 transition-colors hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800"
          title={t('common.nextPage')}
        >
          &gt;
        </button>
      )}

      {/* Last page >> */}
      {currentPage < lastPage && (
        <button
          onClick={() => onPageChange(lastPage)}
          className="flex h-10 w-10 sm:size-9 rounded cursor-pointer items-center justify-center text-sm font-semibold text-zinc-700 transition-colors hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800"
          title={t('common.lastPage')}
        >
          &gt;&gt;
        </button>
      )}
    </div>
  );
}
