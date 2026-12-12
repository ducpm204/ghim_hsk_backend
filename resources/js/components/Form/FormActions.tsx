import { Link } from '@inertiajs/react';
import React from 'react';
import { t } from '@/utils/i18n';

interface FormActionsProps {
  cancelUrl: string;
  processing: boolean;
  submitText?: string;
  cancelText?: string;
}

export default function FormActions({
  cancelUrl,
  processing,
  submitText,
  cancelText,
}: FormActionsProps) {
  const displaySubmitText = submitText ?? t('common.save');
  const displayCancelText = cancelText ?? t('common.cancel');

  return (
    <div className="flex justify-center gap-3 border-t border-zinc-100 pt-5 dark:border-zinc-800">
      <Link
        href={cancelUrl}
        className="inline-flex h-10 sm:h-9 cursor-pointer items-center justify-center gap-1 rounded-md bg-brand px-5 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none"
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
            d="M10 19l-7-7m0 0l7-7m-7 7h18"
          />
        </svg>
        {displayCancelText}
      </Link>

      <button
        type="submit"
        disabled={processing}
        className="inline-flex h-10 sm:h-9 cursor-pointer items-center justify-center gap-1.5 rounded-md bg-brand px-5 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover focus:outline-none disabled:opacity-50"
      >
        <svg
          className="h-4.5 w-4.5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          strokeWidth="2.5"
        >
          <path
            strokeLinecap="round"
            strokeLinejoin="round"
            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"
          />
        </svg>
        {displaySubmitText}
      </button>
    </div>
  );
}
