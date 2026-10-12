import React from 'react';
import SortableHeader from './SortableHeader';

interface Column {
  label: string;
  field: string;
}

interface SortableHeadersProps {
  columns: Column[];
  currentSort: string | null;
  currentDirection: string | null;
  onSort: (field: string) => void;
}

export default function SortableHeaders({
  columns,
  currentSort,
  currentDirection,
  onSort,
}: SortableHeadersProps) {
  return (
    <>
      {columns.map((col) => (
        <SortableHeader
          key={col.field}
          label={col.label}
          field={col.field}
          currentSort={currentSort}
          currentDirection={currentDirection}
          onSort={onSort}
        />
      ))}
    </>
  );
}
