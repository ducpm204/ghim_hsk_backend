import { Head, useForm } from '@inertiajs/react';
import React from 'react';
import UserForm from '@/components/UserForm';
import AdminLayout from '@/layouts/AdminLayout';
import usersRoutes from '@/routes/admin/users/index';
import { useTranslation } from '@/utils/i18n';

interface User {
  id: number;
  user_name: string;
  email: string;
  first_name: string | null;
  middle_name: string | null;
  last_name: string | null;
  mobile: string | null;
  intro: string | null;
  profile: string | null;
  host: boolean;
}

interface EditProps {
  user: User;
}

export default function Edit({ user }: EditProps) {
  const { t } = useTranslation();
  const { data, setData, put, errors, processing } = useForm({
    user_name: user.user_name,
    email: user.email,
    password: '',
    first_name: user.first_name || '',
    middle_name: user.middle_name || '',
    last_name: user.last_name || '',
    mobile: user.mobile || '',
    intro: user.intro || '',
    profile: user.profile || '',
    host: user.host,
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    put(usersRoutes.update.url(user.id));
  };

  return (
    <>
      <Head title={t('users.editTitle')} />

      <div className="space-y-4">
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            {t('users.editTitle')}
          </h1>
        </div>

        <UserForm
          data={data}
          setData={setData}
          onSubmit={handleSubmit}
          errors={errors}
          processing={processing}
          isEdit={true}
          cancelUrl={usersRoutes.show.url(user.id)}
          userId={user.id}
        />
      </div>
    </>
  );
}

Edit.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
