import React from 'react';

interface SortableHeaderProps {
  label: string;
  field: string;
  currentSort: string | null;
  currentDirection: string | null;
  onSort: (field: string) => void;
}

const SortIcon = ({
  isActive,
  direction,
}: {
  isActive: boolean;
  direction: string | null;
}) => {
  const upColor =
    isActive && direction === 'asc'
      ? 'text-brand'
      : 'text-zinc-400 dark:text-zinc-600';
  const downColor =
    isActive && direction === 'desc'
      ? 'text-brand'
      : 'text-zinc-400 dark:text-zinc-600';

  return (
    <svg
      className="h-3.5 w-3.5 shrink-0"
      viewBox="0 0 20 20"
      fill="currentColor"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path
        fillRule="evenodd"
        d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3z"
        clipRule="evenodd"
        className={upColor}
      />
      <path
        fillRule="evenodd"
        d="M6.24 12.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z"
        clipRule="evenodd"
        className={downColor}
      />
    </svg>
  );
};

export default function SortableHeader({
  label,
  field,
  currentSort,
  currentDirection,
  onSort,
}: SortableHeaderProps) {
  const isActive = currentSort === field;

  return (
    <th className="px-3 py-3">
      <div
        onClick={() => onSort(field)}
        className="flex cursor-pointer items-center gap-1 rounded select-none"
      >
        {label}
        <SortIcon isActive={isActive} direction={currentDirection} />
      </div>
    </th>
  );
}
