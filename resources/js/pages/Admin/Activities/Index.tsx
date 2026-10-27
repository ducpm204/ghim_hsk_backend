import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import AdminLayout from '@/layouts/AdminLayout';
import activitiesRoutes from '@/routes/admin/activities';
import type { Paginated } from '@/types/admin';
import { useTranslation } from '@/utils/i18n';

interface Activity {
  id: number;
  action: string;
  subject_type: string;
  subject_id: number;
  description: string;
  created_at: string;
  admin: { name: string; email: string } | null;
}

export default function Index({
  activities,
  filters,
}: {
  activities: Paginated<Activity>;
  filters: { search?: string; action?: string; per_page?: number };
}) {
  const { t, locale } = useTranslation();
  const [search, setSearch] = useState(filters.search ?? '');
  const visit = (changes: Record<string, string | number>) =>
    router.get(
      activitiesRoutes.index.url(),
      { ...filters, search, page: 1, ...changes },
      { preserveState: true },
    );

  return (
    <div className="space-y-4">
      <Head title={t('activity.title')} />
      <h1 className="text-2xl font-bold">{t('activity.title')}</h1>
      <div className="flex flex-wrap items-center justify-between gap-3">
        <PerPageSelector
          value={Number(filters.per_page ?? 20)}
          onChange={(per_page) => visit({ per_page })}
        />
        <select
          aria-label={t('activity.action')}
          value={filters.action ?? ''}
          onChange={(event) => visit({ action: event.target.value })}
          className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
        >
          <option value="">{t('activity.allActions')}</option>
          {[
            'created',
            'updated',
            'deleted',
            'published',
            'unpublished',
            'archived',
            'restored',
          ].map((action) => (
            <option key={action} value={action}>
              {t(`activity.${action}`)}
            </option>
          ))}
        </select>
        <SearchInput
          value={search}
          onChange={setSearch}
          onSubmit={(event) => {
            event.preventDefault();
            visit({});
          }}
        />
      </div>
      <div className="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table className="w-full text-left text-sm">
          <thead>
            <tr>
              {['actor', 'action', 'subject', 'time'].map((field) => (
                <th key={field} className="px-4 py-3">
                  {t(`activity.${field}`)}
                </th>
              ))}
            </tr>
          </thead>
          <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
            {activities.data.length === 0 && (
              <tr>
                <td colSpan={4} className="p-6 text-center text-zinc-500">
                  {t('common.noData')}
                </td>
              </tr>
            )}
            {activities.data.map((activity) => (
              <tr key={activity.id}>
                <td className="px-4 py-3">
                  {activity.admin?.name ?? '—'}
                  <p className="text-xs text-zinc-500">
                    {activity.admin?.email}
                  </p>
                </td>
                <td className="px-4 py-3">
                  {t(`activity.${activity.action}`)}
                </td>
                <td className="px-4 py-3">
                  {t(`activity.${activity.subject_type}`)} #
                  {activity.subject_id}
                  <p className="break-words text-xs text-zinc-500">
                    {activity.description}
                  </p>
                </td>
                <td className="whitespace-nowrap px-4 py-3">
                  {new Date(activity.created_at).toLocaleString(locale)}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="flex flex-wrap items-center justify-between gap-3 text-sm">
        <span>
          {activities.from ?? 0} – {activities.to ?? 0} / {activities.total}
        </span>
        <Pagination
          currentPage={activities.current_page}
          lastPage={activities.last_page}
          onPageChange={(page) => visit({ page })}
        />
      </div>
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
