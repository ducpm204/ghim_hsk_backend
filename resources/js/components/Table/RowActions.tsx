import { useId, useRef } from 'react';
import type { MouseEvent, ReactNode } from 'react';
import { useTranslation } from '@/utils/i18n';

export default function RowActions({ children }: { children: ReactNode }) {
  const { t } = useTranslation();
  const id = useId();
  const menu = useRef<HTMLDivElement>(null);

  function positionMenu(event: MouseEvent<HTMLButtonElement>) {
    const bounds = event.currentTarget.getBoundingClientRect();
    if (!menu.current) {
      return;
    }

    const opensUp = bounds.bottom > window.innerHeight / 2;
    menu.current.style.right =
      Math.max(8, window.innerWidth - bounds.right) + 'px';
    menu.current.style.top = opensUp ? 'auto' : bounds.bottom + 4 + 'px';
    menu.current.style.bottom = opensUp
      ? window.innerHeight - bounds.top + 4 + 'px'
      : 'auto';
  }

  return (
    <>
      {/* Action Selector */}
      <button
        type="button"
        popoverTarget={id}
        onClick={positionMenu}
        className="inline-flex h-10 sm:h-9 cursor-pointer items-center gap-1.5 rounded-md bg-brand px-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-hover"
      >
        {t('common.actions')}
        <svg
          aria-hidden="true"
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
      <div
        ref={menu}
        id={id}
        popover="auto"
        className="fixed inset-auto m-0 w-max min-w-28 max-w-[calc(100vw-1rem)] rounded-lg border border-zinc-200 bg-white p-1 text-left shadow-lg dark:border-zinc-800 dark:bg-zinc-900 [&>*]:flex [&>*]:items-center [&>*]:gap-2 [&>*]:rounded-md [&>*]:px-3 [&>*]:py-2 [&>*]:text-xs [&>button]:w-full [&>button]:text-left [&>*:hover]:bg-zinc-100 dark:[&>*:hover]:bg-zinc-800"
        onClick={(event) => {
          if ((event.target as HTMLElement).closest('a, button')) {
            menu.current?.hidePopover();
          }
        }}
      >
        {children}
      </div>
    </>
  );
}
