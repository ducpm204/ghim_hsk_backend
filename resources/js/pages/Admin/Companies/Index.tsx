import { Head, Link, useForm, router } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import Pagination from '@/components/Table/Pagination';
import PerPageSelector from '@/components/Table/PerPageSelector';
import SearchInput from '@/components/Table/SearchInput';
import SortableHeaders from '@/components/Table/SortableHeaders';
import AdminLayout from '@/layouts/AdminLayout';
import companiesRoutes from '@/routes/admin/companies/index';
import companyFilesRoutes from '@/routes/admin/companies/files/index';
import { useTranslation } from '@/utils/i18n';

interface Company {
  id: number;
  name: string;
  code: string;
  address: string;
  phone: string;
  created_at: string;
  updated_at: string;
}

interface PaginationLink {
  url: string | null;
  label: string;
  active: boolean;
}

interface PaginatedCompanies {
  data: Company[];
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

interface CompaniesProps {
  companies: PaginatedCompanies;
  filters: Filters;
}

export default function Index({ companies, filters }: CompaniesProps) {
  const { t } = useTranslation();
  const [search, setSearch] = useState(filters.search || '');
  const [perPage, setPerPage] = useState(filters.per_page || 10);

  // Active dropdown row ID for Actions
  const [activeDropdownId, setActiveDropdownId] = useState<number | null>(null);

  // Modals visibility state
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [selectedCompany, setSelectedCompany] = useState<Company | null>(null);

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
    if (companies.current_page && companies.current_page > 1) {
      params.set('page', companies.current_page.toString());
    }

    const queryString = params.toString();
    return queryString ? `${baseUrl}?${queryString}` : baseUrl;
  };

  const { delete: destroy, processing } = useForm();

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    router.get(
      companiesRoutes.index.url({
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
      companiesRoutes.index.url({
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
      companiesRoutes.index.url({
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
      companiesRoutes.index.url({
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

  const openDeleteModal = (company: Company) => {
    setSelectedCompany(company);
    setActiveDropdownId(null);
    setIsDeleteModalOpen(true);
  };

  const handleDeleteSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    if (selectedCompany) {
      destroy(companiesRoutes.destroy.url(selectedCompany.id), {
        onSuccess: () => {
          setIsDeleteModalOpen(false);
          setSelectedCompany(null);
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
      <Head title={t('companies.title')} />

      <div className="space-y-4">
        {/* Title */}
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('companies.title')}
          </h1>
        </div>

        {/* Filters & Actions Header */}
        <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <PerPageSelector value={perPage} onChange={handlePerPageChange} />

          <SearchInput
            value={search}
            onChange={setSearch}
            onSubmit={handleSearch}
          >
            <Link
              href={getPreservedUrl(companiesRoutes.create.url())}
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
              {t('companies.newRegistration')}
            </Link>
          </SearchInput>
        </div>

        {/* Pagination Stats & Controls top right */}
        <div className="flex items-center justify-end text-sm text-zinc-600 dark:text-zinc-400">
          <div className="flex items-center gap-6">
            {companies.total > 0 && (
              <span>
                {companies.from} - {companies.to} /{' '}
                {t('companies.totalCount', { total: companies.total })}
              </span>
            )}

            <Pagination
              currentPage={companies.current_page}
              lastPage={companies.last_page}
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
                      { label: t('companies.name'), field: 'name' },
                      { label: t('companies.code'), field: 'code' },
                      { label: t('companies.address'), field: 'address' },
                      { label: t('companies.phone'), field: 'phone' },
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
                {companies.data.length === 0 ? (
                  <tr>
                    <td
                      colSpan={7}
                      className="px-3 py-12 text-center text-zinc-400"
                    >
                      {t('common.noData')}
                    </td>
                  </tr>
                ) : (
                  companies.data.map((company, index) => {
                    const isLastRow = index === companies.data.length - 1;

                    return (
                      <tr
                        key={company.id}
                        className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30"
                      >
                        <td className="px-3 font-semibold text-zinc-900 dark:text-zinc-200">
                          {company.name}
                        </td>
                        <td className="px-3 text-zinc-600 dark:text-zinc-400 font-mono">
                          {company.code}
                        </td>
                        <td className="px-3 text-zinc-600 dark:text-zinc-400">
                          {company.address || '-'}
                        </td>
                        <td className="px-3 text-zinc-600 dark:text-zinc-400">
                          {company.phone || '-'}
                        </td>
                        <td className="px-3 text-zinc-500 dark:text-zinc-500">
                          {new Date(company.created_at).toLocaleDateString()}
                        </td>
                        <td className="px-3 text-zinc-500 dark:text-zinc-500">
                          {new Date(company.updated_at).toLocaleDateString()}
                        </td>
                        <td className="relative px-3 py-1 text-right">
                          <button
                            onClick={(e) => {
                              e.stopPropagation();
                              setActiveDropdownId(
                                activeDropdownId === company.id ? null : company.id,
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

                          {activeDropdownId === company.id && (
                            <div
                              className={`absolute right-6 z-20 w-36 rounded-lg border border-zinc-200 bg-white p-1 text-left shadow-lg dark:border-zinc-800 dark:bg-zinc-900 ${
                                isLastRow && companies.data.length > 1
                                  ? 'bottom-full mb-1 origin-bottom-right'
                                  : 'top-full mt-1 origin-top-right'
                              }`}
                            >
                              <Link
                                href={companyFilesRoutes.index.url(company.id)}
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
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                  />
                                </svg>
                                {t('companies.manageFiles')}
                              </Link>
                              <Link
                                href={getPreservedUrl(
                                  companiesRoutes.edit.url(company.id),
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
                                onClick={() => openDeleteModal(company)}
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
          {companies.links.length > 3 && (
            <div className="flex items-center justify-between border-t border-zinc-200 px-6 py-4 dark:border-zinc-800">
              <span className="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                {companies.from} - {companies.to} /{' '}
                {t('companies.totalCount', { total: companies.total })}
              </span>
              <Pagination
                currentPage={companies.current_page}
                lastPage={companies.last_page}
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
        title={t('companies.deleteTitle')}
        message={t('companies.deleteConfirm', {
          name: selectedCompany?.name || '',
        })}
        processing={processing}
      />
    </>
  );
}

Index.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
