import { Head, useForm, router, Link } from '@inertiajs/react';
import React, { useState, useRef } from 'react';
import ConfirmModal from '@/components/ConfirmModal';
import AdminLayout from '@/layouts/AdminLayout';
import companiesRoutes from '@/routes/admin/companies/index';
import companyFilesRoutes from '@/routes/admin/companies/files/index';
import { useTranslation } from '@/utils/i18n';

interface Company {
  id: number;
  name: string;
  code: string;
}

interface CompanyFile {
  id: number;
  name: string;
  path: string;
  mime_type: string;
  size: number;
  created_at: string;
}

interface FilesProps {
  company: Company;
  files: CompanyFile[];
}

export default function Files({ company, files }: FilesProps) {
  const { t } = useTranslation();
  const fileInputRef = useRef<HTMLInputElement>(null);
  const [selectedFile, setSelectedFile] = useState<File | null>(null);
  const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
  const [selectedFileRecord, setSelectedFileRecord] = useState<CompanyFile | null>(null);

  const { data, setData, post, errors, processing } = useForm({
    file: null as File | null,
  });

  const formatBytes = (bytes: number, decimals = 2) => {
    if (!+bytes) return '0 Bytes';
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    if (e.target.files && e.target.files[0]) {
      const file = e.target.files[0];
      setSelectedFile(file);
      setData('file', file);
    }
  };

  const handleUploadSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!data.file) return;

    post(companyFilesRoutes.store.url(company.id), {
      onSuccess: () => {
        setSelectedFile(null);
        if (fileInputRef.current) fileInputRef.current.value = '';
      },
    });
  };

  const openDeleteModal = (fileRecord: CompanyFile) => {
    setSelectedFileRecord(fileRecord);
    setIsDeleteModalOpen(true);
  };

  const handleDeleteSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (selectedFileRecord) {
      router.delete(companyFilesRoutes.destroy.url([company.id, selectedFileRecord.id]), {
        onSuccess: () => {
          setIsDeleteModalOpen(false);
          setSelectedFileRecord(null);
        },
      });
    }
  };

  return (
    <>
      <Head title={t('companyFiles.title', { name: company.name })} />

      <div className="space-y-6">
        {/* Header Breadcrumb back link */}
        <div className="flex items-center justify-between">
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('companyFiles.title', { name: company.name })}
          </h1>
          <Link
            href={companiesRoutes.index.url()}
            className="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3 text-xs font-semibold text-zinc-700 shadow-sm hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 focus:outline-none"
          >
            {t('common.back')}
          </Link>
        </div>

        {/* Upload Card */}
        <div className="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <h2 className="mb-4 text-base font-bold text-zinc-900 dark:text-white">
            {t('companyFiles.uploadTitle')}
          </h2>

          <form onSubmit={handleUploadSubmit} className="space-y-4">
            <div className="flex flex-col gap-4 sm:flex-row sm:items-center">
              <div className="relative flex-1">
                <input
                  type="file"
                  ref={fileInputRef}
                  onChange={handleFileChange}
                  className="hidden"
                  accept="image/*,application/pdf,text/plain,.doc,.docx,.xls,.xlsx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                />
                <button
                  type="button"
                  onClick={() => fileInputRef.current?.click()}
                  className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-dashed border-zinc-300 bg-zinc-50 px-4 py-3 text-sm text-zinc-600 hover:bg-zinc-100/50 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-400 dark:hover:bg-zinc-900/50"
                >
                  <svg
                    className="h-5 w-5 text-zinc-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    strokeWidth="2"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                    />
                  </svg>
                  {selectedFile ? selectedFile.name : t('companyFiles.placeholder')}
                </button>
              </div>

              <button
                type="submit"
                disabled={processing || !selectedFile}
                className="inline-flex h-11 items-center justify-center gap-1.5 rounded-lg bg-brand px-6 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {t('companyFiles.uploadButton')}
              </button>
            </div>

            {errors.file && (
              <p className="text-xs font-semibold text-red-600 dark:text-red-400">
                {errors.file}
              </p>
            )}
          </form>
        </div>

        {/* Files Table List */}
        <div className="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <div className="overflow-x-auto">
            <table className="w-full border-collapse text-left text-sm">
              <thead>
                <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-semibold text-zinc-800 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-300">
                  <th className="px-4 py-4">{t('companyFiles.fileName')}</th>
                  <th className="px-4 py-4">{t('companyFiles.fileSize')}</th>
                  <th className="px-4 py-4">{t('companyFiles.uploadDate')}</th>
                  <th className="px-4 py-4 text-right"></th>
                </tr>
              </thead>
              <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
                {files.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="px-4 py-12 text-center text-zinc-400 dark:text-zinc-500">
                      {t('companyFiles.noData')}
                    </td>
                  </tr>
                ) : (
                  files.map((file) => (
                    <tr key={file.id} className="hover:bg-zinc-50/40 dark:hover:bg-zinc-800/30">
                      <td className="px-4 py-3.5 font-semibold text-zinc-900 dark:text-zinc-200">
                        <div className="flex items-center gap-2">
                          <svg
                            className="h-4.5 w-4.5 text-zinc-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                            />
                          </svg>
                          {file.name}
                        </div>
                      </td>
                      <td className="px-4 py-3.5 text-zinc-500 dark:text-zinc-450 font-mono">
                        {formatBytes(file.size)}
                      </td>
                      <td className="px-4 py-3.5 text-zinc-500 dark:text-zinc-450">
                        {new Date(file.created_at).toLocaleString()}
                      </td>
                      <td className="px-4 py-3.5 text-right space-x-2">
                        <a
                          href={file.path}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3 text-xs font-semibold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-850 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800"
                        >
                          <svg
                            className="h-3.5 w-3.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                            />
                          </svg>
                          {t('companyChatbot.download')}
                        </a>

                        <button
                          onClick={() => openDeleteModal(file)}
                          className="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-red-50 px-3 text-xs font-semibold text-red-600 hover:bg-red-100 dark:bg-red-950/20 dark:text-red-400 dark:hover:bg-red-950/40"
                        >
                          <svg
                            className="h-3.5 w-3.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            strokeWidth="2"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            />
                          </svg>
                          {t('common.delete')}
                        </button>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <ConfirmModal
        isOpen={isDeleteModalOpen}
        onClose={() => setIsDeleteModalOpen(false)}
        onConfirm={handleDeleteSubmit}
        title={t('common.delete')}
        message={t('companyFiles.deleteConfirm', {
          name: selectedFileRecord?.name || '',
        })}
        processing={processing}
      />
    </>
  );
}

Files.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
