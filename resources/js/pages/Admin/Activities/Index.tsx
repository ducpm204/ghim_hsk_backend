import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import AdminTable from '@/components/Table/AdminTable';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import AdminLayout from '@/layouts/AdminLayout';
import activitiesRoutes from '@/routes/admin/activities';
import type { Paginated } from '@/types/admin';
import { formatDateTime } from '@/utils/date';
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
  const { t } = useTranslation();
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
      <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
        {t('activity.title')}
      </h1>
      <div className="flex flex-wrap items-center justify-between gap-3">
        <PerPageSelector
          value={Number(filters.per_page ?? 20)}
          onChange={(per_page) => visit({ per_page })}
        />
        <select
          aria-label={t('activity.action')}
          value={filters.action ?? ''}
          onChange={(event) => visit({ action: event.target.value })}
          className="h-10 sm:h-9 rounded-md border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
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
      <AdminTable page={activities} onPageChange={(page) => visit({ page })}>
        <thead>
          <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-semibold text-zinc-800 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-300">
            {['actor', 'action', 'subject', 'time'].map((field) => (
              <th key={field} className="px-3 py-2">
                {t(`activity.${field}`)}
              </th>
            ))}
          </tr>
        </thead>
        <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
          {activities.data.length === 0 && (
            <tr>
              <td colSpan={4} className="px-3 py-12 text-center text-zinc-400">
                {t('common.noData')}
              </td>
            </tr>
          )}
          {activities.data.map((activity) => (
            <tr
              key={activity.id}
              className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30"
            >
              <td className="px-3 py-2">
                {activity.admin?.name ?? '—'}
                <p className="text-xs text-zinc-500">{activity.admin?.email}</p>
              </td>
              <td className="px-3 py-2">{t(`activity.${activity.action}`)}</td>
              <td className="px-3 py-2">
                {t(`activity.${activity.subject_type}`)} #{activity.subject_id}
                <p className="break-words text-xs text-zinc-500">
                  {activity.description}
                </p>
              </td>
              <td className="whitespace-nowrap px-3 py-2">
                {formatDateTime(activity.created_at)}
              </td>
            </tr>
          ))}
        </tbody>
      </AdminTable>
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
