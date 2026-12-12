import React from 'react';

interface ToastProps {
  message: string;
  visible: boolean;
  onClose: () => void;
  type?: 'success' | 'error';
}

export default function Toast({ message, visible, onClose, type = 'success' }: ToastProps) {
  if (!visible) {
    return null;
  }

  const isSuccess = type === 'success';

  return (
    <div
      className={`animate-in fade-in slide-in-from-top-4 fixed top-20 right-6 z-55 flex w-80 max-w-[calc(100vw-3rem)] items-center justify-between gap-3 rounded-lg border-l-4 p-4 shadow-lg duration-300 ${
        isSuccess
          ? 'border-brand bg-emerald-50 dark:bg-emerald-950/20'
          : 'border-red-500 bg-red-50 dark:bg-red-955/20'
      }`}
    >
      <div className="flex items-center gap-2">
        {isSuccess ? (
          <svg
            className="h-5 w-5 shrink-0 text-brand"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            strokeWidth="3"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              d="M5 13l4 4L19 7"
            />
          </svg>
        ) : (
          <svg
            className="h-5 w-5 shrink-0 text-red-500"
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
        )}
        <span
          className={`text-xs font-semibold ${
            isSuccess ? 'text-emerald-800 dark:text-emerald-200' : 'text-red-800 dark:text-red-200'
          }`}
        >
          {message}
        </span>
      </div>
      <button
        onClick={onClose}
        className={`cursor-pointer rounded p-2 ${
          isSuccess
            ? 'text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-white'
            : 'text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-white'
        }`}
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
            d="M6 18L18 6M6 6l12 12"
          />
        </svg>
      </button>
    </div>
  );
}
