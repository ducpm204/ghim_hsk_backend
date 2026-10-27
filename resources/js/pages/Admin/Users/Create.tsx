import { Head, useForm, usePage } from '@inertiajs/react';
import React from 'react';
import UserForm from '@/components/UserForm';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';

export default function Create() {
  const { t } = useTranslation();
  const { data, setData, post, errors, processing } = useForm({
    user_name: '',
    email: '',
    password: '',
    first_name: '',
    middle_name: '',
    last_name: '',
    mobile: '',
    intro: '',
    profile: '',
    host: false,
  });

  const { props } = usePage();
  const usersIndexUrl =
    (props.users_index_url as string) || usersRoutes.index.url();

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(usersRoutes.store.url());
  };

  return (
    <>
      <Head title={t('users.createTitle')} />

      <div className="space-y-4">
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('users.createTitle')}
          </h1>
        </div>

        <UserForm
          data={data}
          setData={setData}
          onSubmit={handleSubmit}
          errors={errors}
          processing={processing}
          isEdit={false}
          cancelUrl={usersIndexUrl}
        />
      </div>
    </>
  );
}

Create.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
