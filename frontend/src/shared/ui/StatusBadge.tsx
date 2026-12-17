interface StatusBadgeProps {
  status: string;
}

const statusStyles: Record<string, string> = {
  available: 'bg-emerald-100 text-emerald-800',
  approved: 'bg-emerald-100 text-emerald-800',
  returned: 'bg-blue-100 text-blue-800',
  pending: 'bg-amber-100 text-amber-800',
  borrowed: 'bg-indigo-100 text-indigo-800',
  rejected: 'bg-red-100 text-red-800',
  disposed: 'bg-slate-200 text-slate-700',
};

export function StatusBadge({ status }: StatusBadgeProps) {
  const style = statusStyles[status] ?? 'bg-slate-100 text-slate-700';

  return (
    <span className={`inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize ${style}`}>
      {status}
    </span>
  );
}
