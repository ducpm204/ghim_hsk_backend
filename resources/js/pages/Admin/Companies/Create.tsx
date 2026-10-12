import { Head, useForm } from '@inertiajs/react';
import React from 'react';
import CompanyForm from '@/components/CompanyForm';
import AdminLayout from '@/layouts/AdminLayout';
import companiesRoutes from '@/routes/admin/companies/index';
import { useTranslation } from '@/utils/i18n';

export default function Create() {
  const { t } = useTranslation();
  const { data, setData, post, errors, processing } = useForm({
    name: '',
    code: '',
    address: '',
    phone: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(companiesRoutes.store.url());
  };

  return (
    <>
      <Head title={t('companies.createTitle')} />

      <div className="space-y-4">
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('companies.createTitle')}
          </h1>
        </div>

        <CompanyForm
          data={data}
          setData={setData}
          onSubmit={handleSubmit}
          errors={errors}
          processing={processing}
          isEdit={false}
          cancelUrl={companiesRoutes.index.url()}
        />
      </div>
    </>
  );
}

Create.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
