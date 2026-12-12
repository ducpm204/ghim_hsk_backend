import { Head, Link, useForm, router } from '@inertiajs/react';
import React, { useState } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import AdminTable from '@/components/Table/AdminTable';
import PerPageSelector from '@/components/Table/PerPageSelector';
import RowActions from '@/components/Table/RowActions';
import SearchInput from '@/components/Table/SearchInput';
import SortableHeaders from '@/components/Table/SortableHeaders';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { formatDateTime } from '@/utils/date';
import { useTranslation } from '@/utils/i18n';

interface User {
  id: number;
  user_name: string;
  mobile: string | null;
  host: boolean;
  email: string;
  created_at: string | null;
  last_login: string | null;
}

interface PaginationLink {
  url: string | null;
  label: string;
  active: boolean;
}

interface PaginatedUsers {
  data: User[];
  links: PaginationLink[];
  current_page: number;
  last_page: number;
  total: number;
  per_page: number;
  from: number;
  to: number;
}

interface Filters {
  search: string | null;
  per_page: number;
  sort: string | null;
  direction: string | null;
}

interface UsersProps {
  users: PaginatedUsers;
  filters: Filters;
}

export default function Index({ users, filters }: UsersProps) {
  const { t } = useTranslation();
  const [search, setSearch] = useState(filters.search || '');
  const [perPage, setPerPage] = useState(filters.per_page || 10);

  // Modals visibility state
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [selectedUser, setSelectedUser] = useState<User | null>(null);

  const getPreservedUrl = (baseUrl: string) => {
    const params = new URLSearchParams();

    if (filters.search) {
      params.set('search', filters.search);
    }

    if (filters.per_page) {
      params.set('per_page', filters.per_page.toString());
    }

    if (filters.sort) {
      params.set('sort', filters.sort);
    }

    if (filters.direction) {
      params.set('direction', filters.direction);
    }

    if (users.current_page && users.current_page > 1) {
      params.set('page', users.current_page.toString());
    }

    const queryString = params.toString();

    return queryString ? `${baseUrl}?${queryString}` : baseUrl;
  };

  const { delete: destroy, processing } = useForm();

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    router.get(
      usersRoutes.index.url({
        query: {
          search,
          per_page: perPage,
          sort: filters.sort,
          direction: filters.direction,
        },
      }),
      {},
      { preserveState: true },
    );
  };

  const handlePerPageChange = (newPerPage: number) => {
    setPerPage(newPerPage);
    router.get(
      usersRoutes.index.url({
        query: {
          search,
          per_page: newPerPage,
          sort: filters.sort,
          direction: filters.direction,
        },
      }),
      {},
      { preserveState: true },
    );
  };

  const handlePageChange = (p: number) => {
    router.get(
      usersRoutes.index.url({
        query: {
          search,
          per_page: perPage,
          sort: filters.sort,
          direction: filters.direction,
          page: p,
        },
      }),
      {},
      { preserveState: true },
    );
  };

  const handleSort = (field: string) => {
    let nextDir = 'asc';

    if (filters.sort === field) {
      nextDir = filters.direction === 'asc' ? 'desc' : 'asc';
    }

    router.get(
      usersRoutes.index.url({
        query: {
          search,
          per_page: perPage,
          sort: field,
          direction: nextDir,
        },
      }),
      {},
      { preserveState: true },
    );
  };

  const openDeleteModal = (user: User) => {
    setSelectedUser(user);

    setIsDeleteModalOpen(true);
  };

  const handleDeleteSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    if (selectedUser) {
      destroy(usersRoutes.destroy.url(selectedUser.id), {
        onSuccess: () => {
          setIsDeleteModalOpen(false);
          setSelectedUser(null);
        },
      });
    }
  };

  return (
    <>
      <Head title={t('users.title')} />

      <div className="space-y-4">
        {/* Title */}
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('users.title')}
          </h1>
        </div>

        {/* Filters & Actions Header */}
        <div className="flex flex-col gap-3 md:flex-row md:flex-wrap md:items-center md:justify-between">
          {/* Display Limit Left side */}
          <PerPageSelector value={perPage} onChange={handlePerPageChange} />

          {/* Search bar & Create Button on Right side */}
          <SearchInput
            value={search}
            onChange={setSearch}
            onSubmit={handleSearch}
          >
            {/* New Registration Button - Links to dedicated create page */}
            <Link
              href={getPreservedUrl(usersRoutes.create.url())}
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
                  d="M12 4v16m8-8H4"
                />
              </svg>
              {t('users.newRegistration')}
            </Link>
          </SearchInput>
        </div>

        <AdminTable
          page={users}
          onPageChange={handlePageChange}
          totalLabel={t('users.totalCount', { total: users.total })}
        >
          <thead>
            <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-semibold text-zinc-800 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-300">
              <SortableHeaders
                columns={[
                  {
                    label: t('users.username'),
                    field: 'user_name',
                  },
                  { label: t('users.email'), field: 'email' },
                  {
                    label: t('users.mobile'),
                    field: 'mobile',
                  },
                  { label: t('users.host'), field: 'host' },
                  {
                    label: t('common.createdAt'),
                    field: 'created_at',
                  },
                  {
                    label: t('users.last_login'),
                    field: 'last_login',
                  },
                ]}
                currentSort={filters.sort}
                currentDirection={filters.direction}
                onSort={handleSort}
              />
              <th className="px-4 py-4 text-right"></th>
            </tr>
          </thead>
          <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
            {users.data.length === 0 ? (
              <tr>
                <td
                  colSpan={7}
                  className="px-3 py-12 text-center text-zinc-400"
                >
                  {t('common.noData')}
                </td>
              </tr>
            ) : (
              users.data.map((user) => {
                return (
                  <tr
                    key={user.id}
                    className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30"
                  >
                    <td className="px-3 font-semibold text-zinc-900 dark:text-zinc-200">
                      {user.user_name}
                    </td>
                    <td className="px-3 text-zinc-600 dark:text-zinc-400">
                      {user.email}
                    </td>
                    <td className="px-3">{user.mobile || '—'}</td>
                    <td className="px-3">
                      {user.host ? t('users.quizHost') : t('users.learner')}
                    </td>
                    <td className="px-3 text-zinc-500 dark:text-zinc-500">
                      {formatDateTime(user.created_at)}
                    </td>
                    <td className="px-3 text-zinc-500 dark:text-zinc-500">
                      {user.last_login
                        ? formatDateTime(user.last_login)
                        : '—'}
                    </td>
                    <td className="relative px-3 py-1 text-right">
                      <RowActions>
                        <Link
                          href={getPreservedUrl(usersRoutes.show.url(user.id))}
                          className="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-xs text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800"
                        >
                          <svg
                            className="h-3.5 w-3.5 text-zinc-400 dark:text-zinc-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2.5"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                          </svg>
                          {t('common.detail')}
                        </Link>
                        <Link
                          href={getPreservedUrl(usersRoutes.edit.url(user.id))}
                          className="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-xs text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800"
                        >
                          <svg
                            className="h-3.5 w-3.5 text-zinc-400 dark:text-zinc-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2.5"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                            />
                          </svg>
                          {t('common.edit')}
                        </Link>
                        <button
                          onClick={() => openDeleteModal(user)}
                          className="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-xs text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                        >
                          <svg
                            className="h-3.5 w-3.5 text-red-500/80 dark:text-red-400/80"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2.5"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            />
                          </svg>
                          {t('common.delete')}
                        </button>
                      </RowActions>
                    </td>
                  </tr>
                );
              })
            )}
          </tbody>
        </AdminTable>
      </div>

      <ConfirmModal
        isOpen={isDeleteModalOpen}
        onClose={() => setIsDeleteModalOpen(false)}
        onConfirm={handleDeleteSubmit}
        title={t('users.deleteTitle')}
        message={t('users.deleteConfirm', {
          name: selectedUser?.user_name || '',
          email: selectedUser?.email || '',
        })}
        processing={processing}
      />
    </>
  );
}

Index.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
