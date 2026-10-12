import { Head, useForm } from '@inertiajs/react';
import React from 'react';
import CompanyForm from '@/components/CompanyForm';
import AdminLayout from '@/layouts/AdminLayout';
import companiesRoutes from '@/routes/admin/companies/index';
import { useTranslation } from '@/utils/i18n';

interface Company {
  id: number;
  name: string;
  code: string;
  address: string;
  phone: string;
}

interface EditProps {
  company: Company;
}

export default function Edit({ company }: EditProps) {
  const { t } = useTranslation();
  const { data, setData, put, errors, processing } = useForm({
    name: company.name || '',
    code: company.code || '',
    address: company.address || '',
    phone: company.phone || '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    put(companiesRoutes.update.url(company.id));
  };

  return (
    <>
      <Head title={t('companies.editTitle')} />

      <div className="space-y-4">
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('companies.editTitle')}
          </h1>
        </div>

        <CompanyForm
          data={data}
          setData={setData}
          onSubmit={handleSubmit}
          errors={errors}
          processing={processing}
          isEdit={true}
          cancelUrl={companiesRoutes.index.url()}
        />
      </div>
    </>
  );
}

Edit.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
