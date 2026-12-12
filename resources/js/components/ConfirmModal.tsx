import React from 'react';
import { useTranslation } from '@/utils/i18n';

interface ConfirmModalProps {
  isOpen: boolean;
  onClose: () => void;
  onConfirm: (e: React.FormEvent) => void;
  title: string;
  message: React.ReactNode;
  confirmLabel?: string;
  cancelLabel?: string;
  processing?: boolean;
  type?: 'danger' | 'info' | 'warning';
}

export default function ConfirmModal({
  isOpen,
  onClose,
  onConfirm,
  title,
  message,
  confirmLabel,
  cancelLabel,
  processing = false,
  type = 'danger',
}: ConfirmModalProps) {
  const { t } = useTranslation();

  if (!isOpen) {
    return null;
  }

  const resolvedConfirmLabel =
    confirmLabel ||
    (type === 'danger' ? t('users.deleteButton') : t('common.confirm'));
  const resolvedCancelLabel = cancelLabel || t('common.cancel');
  const resolvedProcessingLabel =
    type === 'danger' ? t('common.deleting') : t('common.processing');

  const iconColor =
    type === 'danger'
      ? 'bg-red-100 text-red-600 dark:bg-red-950/30 dark:text-red-400'
      : type === 'warning'
        ? 'bg-amber-100 text-amber-600 dark:bg-amber-950/30 dark:text-amber-400'
        : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400';

  const confirmBtnColor =
    type === 'danger'
      ? 'bg-red-600 hover:bg-red-500 text-white'
      : type === 'warning'
        ? 'bg-amber-600 hover:bg-amber-500 text-white'
        : 'bg-brand hover:bg-brand-hover text-white';

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
      {/* Backdrop */}
      <div
        onClick={onClose}
        className="fixed inset-0 bg-zinc-950/60 backdrop-blur-sm"
      />
      {/* Content */}
      <div className="animate-in fade-in zoom-in-95 relative w-full max-w-md rounded-lg border border-zinc-200 bg-white p-6 shadow-xl duration-150 dark:border-zinc-800 dark:bg-zinc-900">
        <div className="flex items-center gap-3">
          <div
            className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-full ${iconColor}`}
          >
            {type === 'danger' || type === 'warning' ? (
              <svg
                className="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth="2.5"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                />
              </svg>
            ) : (
              <svg
                className="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth="2.5"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            )}
          </div>
          <h3 className="text-base font-bold text-zinc-900 dark:text-white">
            {title}
          </h3>
        </div>
        <div className="mt-3 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400">
          {message}
        </div>

        <form
          onSubmit={(e) => {
            e.preventDefault();
            onConfirm(e);
          }}
          className="mt-6 flex justify-end gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-800"
        >
          <button
            type="button"
            onClick={onClose}
            className="inline-flex h-10 sm:h-9 cursor-pointer items-center justify-center rounded-md border border-zinc-200 bg-white px-4 text-xs font-semibold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800"
          >
            {resolvedCancelLabel}
          </button>
          <button
            type="submit"
            disabled={processing}
            className={`inline-flex h-10 sm:h-9 cursor-pointer items-center justify-center rounded-md px-4 text-xs font-semibold disabled:opacity-50 ${confirmBtnColor}`}
          >
            {processing ? resolvedProcessingLabel : resolvedConfirmLabel}
          </button>
        </form>
      </div>
    </div>
  );
}
