import { Head, Link, useForm, router } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import SortableHeaders from '@/components/Table/SortableHeaders';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';

interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'editor' | 'user';
  status: 'active' | 'suspended' | 'pending';
  created_at: string;
  updated_at: string;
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
  role: string | null;
  status: string | null;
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

  // Active dropdown row ID for "操作選択"
  const [activeDropdownId, setActiveDropdownId] = useState<number | null>(null);

  // Modals visibility state
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [selectedUser, setSelectedUser] = useState<User | null>(null);

  const getPreservedUrl = (baseUrl: string) => {
    const params = new URLSearchParams();

    if (filters.search) {
      params.set('search', filters.search);
    }

    if (filters.role) {
      params.set('role', filters.role);
    }

    if (filters.status) {
      params.set('status', filters.status);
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
    setActiveDropdownId(null);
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

  // Close active dropdowns on window click
  useEffect(() => {
    const handleOutsideClick = () => {
      setActiveDropdownId(null);
    };
    window.addEventListener('click', handleOutsideClick);

    return () => window.removeEventListener('click', handleOutsideClick);
  }, []);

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
        <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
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
              className="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-lg bg-brand px-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none"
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

        {/* Pagination Stats & Controls top right */}
        <div className="flex items-center justify-end text-sm text-zinc-600 dark:text-zinc-400">
          <div className="flex items-center gap-6">
            {users.total > 0 && (
              <span>
                {users.from} - {users.to} /{' '}
                {t('users.totalCount', { total: users.total })}
              </span>
            )}

            {/* Top Pagination box */}
            <Pagination
              currentPage={users.current_page}
              lastPage={users.last_page}
              onPageChange={handlePageChange}
            />
          </div>
        </div>

        {/* Table */}
        <div className="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <div className="min-h-[200px] overflow-x-auto">
            <table className="w-full border-collapse text-left text-sm">
              <thead>
                <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-semibold text-zinc-800 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-300">
                  <SortableHeaders
                    columns={[
                      { label: t('users.username'), field: 'name' },
                      { label: t('users.email'), field: 'email' },
                      { label: t('common.role'), field: 'role' },
                      { label: t('common.status'), field: 'status' },
                      { label: t('common.createdAt'), field: 'created_at' },
                      { label: t('common.updatedAt'), field: 'updated_at' },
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
                  users.data.map((user, index) => {
                    const isLastRow = index === users.data.length - 1;

                    return (
                      <tr
                        key={user.id}
                        className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30"
                      >
                        <td className="px-3 font-semibold text-zinc-900 dark:text-zinc-200">
                          {user.name}
                        </td>
                        <td className="px-3 text-zinc-600 dark:text-zinc-400">
                          {user.email}
                        </td>
                        <td className="px-3">
                          <span
                            className={`inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold ${
                              user.role === 'admin'
                                ? 'bg-indigo-500/10 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400'
                                : user.role === 'editor'
                                  ? 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                                  : 'bg-zinc-500/10 text-zinc-700 dark:bg-zinc-500/10 dark:text-zinc-400'
                            }`}
                          >
                            {user.role === 'admin'
                              ? t('common.roleAdmin')
                              : user.role === 'editor'
                                ? t('common.roleEditor')
                                : t('common.roleUser')}
                          </span>
                        </td>
                        <td className="px-3">
                          <span
                            className={`inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ${
                              user.status === 'active'
                                ? 'bg-emerald-500/15 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                                : user.status === 'suspended'
                                  ? 'bg-red-500/15 text-red-700 dark:bg-red-500/15 dark:text-red-400'
                                  : 'bg-amber-500/15 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400'
                            }`}
                          >
                            <span
                              className={`mr-1.5 h-1.5 w-1.5 rounded-full ${
                                user.status === 'active'
                                  ? 'bg-emerald-500'
                                  : user.status === 'suspended'
                                    ? 'bg-red-500'
                                    : 'bg-amber-500'
                              }`}
                            />
                            {user.status === 'active'
                              ? t('common.active')
                              : user.status === 'suspended'
                                ? t('common.suspended')
                                : t('common.pending')}
                          </span>
                        </td>
                        <td className="px-3 text-zinc-500 dark:text-zinc-500">
                          {new Date(user.created_at).toLocaleString('ja-JP', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: false,
                          })}
                        </td>
                        <td className="px-3 text-zinc-500 dark:text-zinc-500">
                          {new Date(user.updated_at).toLocaleString('ja-JP', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: false,
                          })}
                        </td>
                        <td className="relative px-3 py-1 text-right">
                          {/* Action Selector */}
                          <button
                            onClick={(e) => {
                              e.stopPropagation();
                              setActiveDropdownId(
                                activeDropdownId === user.id ? null : user.id,
                              );
                            }}
                            className="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-lg bg-brand px-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none"
                          >
                            {t('common.actions')}
                            <svg
                              className="h-3.5 w-3.5"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              strokeWidth="2.5"
                            >
                              <circle cx="12" cy="12" r="3" />
                              <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                          </button>

                          {/* Dropdown Options */}
                          {activeDropdownId === user.id && (
                            <div
                              className={`absolute right-6 z-20 w-28 rounded-lg border border-zinc-200 bg-white p-1 text-left shadow-lg dark:border-zinc-800 dark:bg-zinc-900 ${
                                isLastRow && users.data.length > 1
                                  ? 'bottom-full mb-1 origin-bottom-right'
                                  : 'top-full mt-1 origin-top-right'
                              }`}
                            >
                              <Link
                                href={getPreservedUrl(
                                  usersRoutes.show.url(user.id),
                                )}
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
                                href={getPreservedUrl(
                                  usersRoutes.edit.url(user.id),
                                )}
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
                            </div>
                          )}
                        </td>
                      </tr>
                    );
                  })
                )}
              </tbody>
            </table>
          </div>

          {/* Bottom Pagination */}
          {users.links.length > 3 && (
            <div className="flex items-center justify-between border-t border-zinc-200 px-6 py-4 dark:border-zinc-800">
              <span className="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                {users.from} - {users.to} /{' '}
                {t('users.totalCount', { total: users.total })}
              </span>
              <Pagination
                currentPage={users.current_page}
                lastPage={users.last_page}
                onPageChange={handlePageChange}
              />
            </div>
          )}
        </div>
      </div>

      <ConfirmModal
        isOpen={isDeleteModalOpen}
        onClose={() => setIsDeleteModalOpen(false)}
        onConfirm={handleDeleteSubmit}
        title={t('users.deleteTitle')}
        message={t('users.deleteConfirm', {
          name: selectedUser?.name || '',
          email: selectedUser?.email || '',
        })}
        processing={processing}
      />
    </>
  );
}

Index.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
