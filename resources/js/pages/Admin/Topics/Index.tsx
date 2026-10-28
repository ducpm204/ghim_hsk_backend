import { Head, Link, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import AdminLayout from '@/layouts/AdminLayout';
import topicsRoutes from '@/routes/admin/topics';
import type { Paginated } from '@/types/admin';
import type { Topic } from '@/types/topic';
import { useTranslation } from '@/utils/i18n';

interface Props {
  topics: Paginated<Topic>;
  filters: { search: string; active: string; per_page: number };
}

export default function Index({ topics, filters }: Props) {
  const { t } = useTranslation();
  const [search, setSearch] = useState(filters.search);
  const [selectedTopic, setSelectedTopic] = useState<Topic | null>(null);
  const { delete: destroy, processing } = useForm();
  const visit = (changes: Record<string, string | number>) =>
    router.get(
      topicsRoutes.index.url(),
      { ...filters, search, page: 1, ...changes },
      { preserveState: true, preserveScroll: true },
    );

  return (
    <div className="space-y-4">
      <Head title={t('topics.title')} />
      <h1 className="text-2xl font-bold">{t('topics.title')}</h1>
      <div className="flex flex-wrap items-center justify-between gap-3">
        <PerPageSelector
          value={Number(filters.per_page)}
          onChange={(per_page) => visit({ per_page })}
        />
        <select
          aria-label={t('common.status')}
          value={filters.active}
          onChange={(event) => visit({ active: event.target.value })}
          className="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm dark:border-zinc-800 dark:bg-zinc-900"
        >
          <option value="">{t('quizzes.allStatuses')}</option>
          <option value="1">{t('topics.active')}</option>
          <option value="0">{t('topics.inactive')}</option>
        </select>
        <SearchInput
          value={search}
          onChange={setSearch}
          onSubmit={(event) => {
            event.preventDefault();
            visit({});
          }}
        >
          <Link
            href={topicsRoutes.create.url()}
            className="inline-flex h-10 items-center rounded-lg bg-brand px-4 text-sm font-semibold text-white hover:bg-brand-hover"
          >
            {t('topics.createTitle')}
          </Link>
        </SearchInput>
      </div>
      <div className="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table className="w-full text-left text-sm">
          <thead>
            <tr>
              {['name', 'sortOrder', 'quizCount'].map((field) => (
                <th key={field} className="px-4 py-3">
                  {t(`topics.${field}`)}
                </th>
              ))}
              <th className="px-4 py-3">{t('common.status')}</th>
              <th className="px-4 py-3">{t('common.actions')}</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
            {topics.data.length === 0 && (
              <tr>
                <td colSpan={5} className="p-6 text-center text-zinc-500">
                  {t('common.noData')}
                </td>
              </tr>
            )}
            {topics.data.map((topic) => (
              <tr key={topic.id}>
                <td className="px-4 py-3">
                  <Link
                    href={topicsRoutes.show.url(topic.id)}
                    className="font-semibold text-brand hover:underline"
                  >
                    {topic.name}
                  </Link>
                  <p className="text-xs text-zinc-500">{topic.slug}</p>
                </td>
                <td className="px-4 py-3">{topic.sort_order}</td>
                <td className="px-4 py-3">{topic.quizzes_count}</td>
                <td className="px-4 py-3">
                  {t(topic.active ? 'topics.active' : 'topics.inactive')}
                </td>
                <td className="px-4 py-3">
                  <div className="flex gap-3 whitespace-nowrap">
                    <Link
                      href={topicsRoutes.show.url(topic.id)}
                      className="text-brand hover:underline"
                    >
                      {t('common.detail')}
                    </Link>
                    <Link
                      href={topicsRoutes.edit.url(topic.id)}
                      className="text-brand hover:underline"
                    >
                      {t('common.edit')}
                    </Link>
                    <button
                      disabled={processing}
                      onClick={() => setSelectedTopic(topic)}
                      className="text-red-600 hover:underline disabled:opacity-40 dark:text-red-400"
                    >
                      {t('common.delete')}
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="flex flex-wrap items-center justify-between gap-3 text-sm">
        <span>
          {topics.from ?? 0} – {topics.to ?? 0} / {topics.total}
        </span>
        <Pagination
          currentPage={topics.current_page}
          lastPage={topics.last_page}
          onPageChange={(page) => visit({ page })}
        />
      </div>
      <ConfirmModal
        isOpen={!!selectedTopic}
        onClose={() => setSelectedTopic(null)}
        title={t('topics.deleteTitle')}
        message={t('topics.deleteConfirm', { name: selectedTopic?.name ?? '' })}
        confirmLabel={t('common.delete')}
        processing={processing}
        onConfirm={(event) => {
          event.preventDefault();

          if (selectedTopic) {
            destroy(topicsRoutes.destroy.url(selectedTopic.id), {
              onSuccess: () => setSelectedTopic(null),
            });
          }
        }}
      />
    </div>
  );
}

Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
