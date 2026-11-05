import type { ReactNode } from 'react';
import Pagination from '@/components/Table/Pagination';
import type { Paginated } from '@/types/admin';

interface Props {
  page: Paginated<unknown>;
  onPageChange: (page: number) => void;
  totalLabel?: string;
  children: ReactNode;
}

export default function AdminTable({
  page,
  onPageChange,
  totalLabel,
  children,
}: Props) {
  return (
    <>
      {/* Pagination Stats & Controls top right */}
      <div className="flex flex-wrap items-center justify-end text-sm text-zinc-600 dark:text-zinc-400">
        <div className="flex flex-wrap items-center justify-end gap-3">
          {page.total > 0 && (
            <span>
              {page.from ?? 0} - {page.to ?? 0} / {totalLabel ?? page.total}
            </span>
          )}

          {/* Top Pagination box */}
          <Pagination
            currentPage={page.current_page}
            lastPage={page.last_page}
            onPageChange={onPageChange}
          />
        </div>
      </div>

      {/* Table */}
      <div className="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div className="min-h-[200px] overflow-x-auto">
          <table className="w-full border-collapse text-left text-sm">
            {children}
          </table>
        </div>

        {/* Bottom Pagination */}
        {page.last_page > 1 && (
          <div className="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-200 px-6 py-4 dark:border-zinc-800">
            <span className="text-sm font-medium text-zinc-700 dark:text-zinc-300">
              {page.from ?? 0} - {page.to ?? 0} / {totalLabel ?? page.total}
            </span>
            <Pagination
              currentPage={page.current_page}
              lastPage={page.last_page}
              onPageChange={onPageChange}
            />
          </div>
        )}
      </div>
    </>
  );
}
